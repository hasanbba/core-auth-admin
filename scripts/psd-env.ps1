[CmdletBinding()]
param(
    [switch]$StartChildShell
)

# A child scope keeps validation variables and error preferences out of the caller.
& {
    param([switch]$LaunchChild)
    Set-StrictMode -Version Latest
    $ErrorActionPreference = 'Stop'
    $PSNativeCommandUseErrorActionPreference = $false

    $targetPhpDirectory = 'C:\newserver\xampp2\php'
    $targetPhp = Join-Path $targetPhpDirectory 'php.exe'
    $expectedVersion = '8.4.27'
    if (-not (Test-Path -LiteralPath $targetPhpDirectory -PathType Container) -or
        -not (Test-Path -LiteralPath $targetPhp -PathType Leaf)) {
        throw "PSD activation requires PHP at '$targetPhp'. No PATH changes were made."
    }

    $runtime = @(& $targetPhp -r 'echo PHP_VERSION, PHP_EOL, PHP_BINARY;' 2>&1)
    $runtimeExitCode = $LASTEXITCODE
    if ($runtimeExitCode -ne 0 -or $runtime.Count -ne 2 -or
        $runtime[0] -ne $expectedVersion -or $runtime[1] -ine $targetPhp) {
        throw "PSD activation could not verify PHP $expectedVersion at '$targetPhp' (exit $runtimeExitCode). No PATH changes were made."
    }

    $originalPath = $env:Path
    $entries = foreach ($entry in ($originalPath -split ';')) {
        $candidate = $entry.Trim().Trim('"').Trim()
        # Empty PATH entries have no intended executable owner. Omit them rather than
        # introducing an implicit current-directory search.
        if (-not $candidate) { continue }
        if ($candidate -match '^[A-Za-z]:[\\/]') {
            try {
                $normalized = [IO.Path]::GetFullPath($candidate.Replace('/', '\')).TrimEnd('\')
                if ($normalized -ieq $targetPhpDirectory) { continue }
            } catch {
                # An unrecognized unrelated entry is retained verbatim.
            }
        }
        $entry
    }

    try {
        $env:Path = (@($targetPhpDirectory) + @($entries)) -join ';'
        $selected = Get-Command php -ErrorAction Stop
        if ($selected.CommandType -ne 'Application' -or $selected.Path -ine $targetPhp) {
            throw "PHP resolves to '$($selected.Name)' ($($selected.CommandType), $($selected.Source)) instead of '$targetPhp'. Remove the conflict from this shell or use scripts/php.ps1 explicitly."
        }
    } catch {
        $env:Path = $originalPath
        throw "PSD activation failed; process PATH restored. $($_.Exception.Message)"
    }

    Write-Host "PSD environment active in this PowerShell process: PHP $expectedVersion ($targetPhp)"
    Write-Host 'The PATH change is process-local and is inherited only by child processes.'

    if ($LaunchChild) {
        & (Get-Process -Id $PID).Path -NoLogo -NoExit
        exit $LASTEXITCODE
    }
} -LaunchChild:$StartChildShell
