[CmdletBinding()]
param(
    [Parameter(ValueFromRemainingArguments = $true)]
    [string[]]$ComposerArguments
)

Set-StrictMode -Version Latest
$ErrorActionPreference = 'Stop'
$targetPhp = 'C:\newserver\xampp2\php\php.exe'
$composerPhar = 'C:\ProgramData\ComposerSetup\bin\composer.phar'

if (-not (Test-Path -LiteralPath $targetPhp -PathType Leaf)) {
    Write-Error "Target PHP executable was not found: $targetPhp"
    exit 2
}
if (-not (Test-Path -LiteralPath $composerPhar -PathType Leaf)) {
    Write-Error "Composer PHAR was not found: $composerPhar"
    exit 2
}

# Composer scripts may launch PHP child processes; temporarily prefer XAMPP2.
$originalPath = $env:Path
$targetPhpDirectory = Split-Path -Parent $targetPhp
try {
    $pathEntries = @($originalPath -split ';' | Where-Object { $_ -ne '' })
    $otherEntries = @($pathEntries | Where-Object { $_.TrimEnd('\') -ine $targetPhpDirectory.TrimEnd('\') })
    $env:Path = (@($targetPhpDirectory) + $otherEntries) -join ';'
    & $targetPhp $composerPhar @ComposerArguments
    $composerExitCode = $LASTEXITCODE
}
finally {
    $env:Path = $originalPath
}

exit $composerExitCode
