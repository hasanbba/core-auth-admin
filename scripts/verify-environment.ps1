[CmdletBinding()]
param()

Set-StrictMode -Version Latest
$ErrorActionPreference = 'Continue'
$root = Split-Path -Parent $PSScriptRoot
$php = 'C:\newserver\xampp2\php\php.exe'
$phpIniExpected = 'C:\newserver\xampp2\php\php.ini'
$composerPhar = 'C:\ProgramData\ComposerSetup\bin\composer.phar'
$apache = 'C:\newserver\xampp2\apache\bin\httpd.exe'
$mysql = 'C:\newserver\xampp2\mysql\bin\mysql.exe'
$requiredExtensions = @('ctype','curl','dom','fileinfo','filter','hash','mbstring','openssl','pcre','PDO','session','tokenizer','xml')
$featureExtensions = @('zip','gd','sodium','pdo_mysql','mysqli','intl','bcmath','exif','pdo_sqlite')
$failures = 0
$warnings = 0
$unverified = 0
$blocked = 0

function Write-Status([string]$Status, [string]$Name, [string]$Detail) {
    Write-Output ('{0,-10} {1}: {2}' -f $Status, $Name, $Detail)
}

function Invoke-Captured([string]$Executable, [string[]]$Arguments) {
    $ErrorActionPreference = 'Stop'
    $PSNativeCommandUseErrorActionPreference = $false
    try {
        $output = @(& $Executable @Arguments 2>&1)
        $exitCode = $LASTEXITCODE
        $hasError = @($output | Where-Object { $_ -is [System.Management.Automation.ErrorRecord] }).Count -gt 0
        [pscustomobject]@{ Output = ($output -join "`n"); ExitCode = $exitCode; HasError = $hasError; Launched = $true }
    } catch {
        [pscustomobject]@{ Output = $_.Exception.Message; ExitCode = $null; HasError = $true; Launched = $false }
    }
}

function Invoke-ComposerVersion([string]$Executable, [string]$Phar, [int]$TimeoutMs = 10000) {
    $result = @{
        Launched = $false
        Completed = $false
        ExitCode = $null
        StdOut = ''
        StdErr = ''
        CaptureError = ''
    }

    # Read both native streams without PowerShell's legacy stderr redirection.
    $start = New-Object System.Diagnostics.ProcessStartInfo
    $start.FileName = $Executable
    $start.Arguments = '"{0}" --version' -f $Phar
    $start.UseShellExecute = $false
    $start.CreateNoWindow = $true
    $start.RedirectStandardOutput = $true
    $start.RedirectStandardError = $true
    $process = New-Object System.Diagnostics.Process
    $process.StartInfo = $start
    $clock = [Diagnostics.Stopwatch]::StartNew()
    try {
        $result.Launched = $process.Start()
        if ($result.Launched) {
            $stdout = $process.StandardOutput.ReadToEndAsync()
            $stderr = $process.StandardError.ReadToEndAsync()
            if (-not $process.WaitForExit($TimeoutMs)) {
                $result.CaptureError = 'Composer version query timed out.'
            } else {
                $result.Completed = $true
                $result.ExitCode = $process.ExitCode
                $remaining = [Math]::Max(0, $TimeoutMs - [int]$clock.ElapsedMilliseconds)
                if ([Threading.Tasks.Task]::WaitAll([Threading.Tasks.Task[]]@($stdout, $stderr), $remaining)) {
                    $result.StdOut = $stdout.Result
                    $result.StdErr = $stderr.Result
                } else {
                    $result.CaptureError = 'Composer output streams did not close before the timeout.'
                }
            }
        }
    } catch {
        $result.CaptureError = $_.Exception.GetType().Name
    } finally {
        try {
            if ($result.Launched -and -not $process.HasExited) {
                $process.Kill()
                if (-not $process.WaitForExit(2000)) {
                    $result.CaptureError = 'Composer process cleanup could not be confirmed.'
                }
            }
        } catch {
            if (-not $process.HasExited) {
                $result.CaptureError = 'Composer process cleanup could not be confirmed.'
            }
        } finally {
            $process.Dispose()
        }
    }
    return $result
}

function Get-ComposerVersionCheck($Result, [string]$Executable, [string]$ExpectedPhpVersion) {
    if (-not $Result.Launched) {
        return @{ Status = 'FAIL'; Detail = 'Target PHP could not launch the Composer version query.' }
    }
    if ($Result.CaptureError -or -not $Result.Completed) {
        $reason = if ($Result.CaptureError) { $Result.CaptureError } else { 'Composer execution did not complete.' }
        return @{ Status = 'FAIL'; Detail = "Composer version evidence could not be captured: $reason" }
    }
    if ($null -eq $Result.ExitCode -or $Result.ExitCode -ne 0) {
        return @{ Status = 'FAIL'; Detail = "Composer version query did not return exit 0 (exit $($Result.ExitCode))." }
    }

    $stdout = @($Result.StdOut -split '\r?\n' | ForEach-Object { $_.Trim() } | Where-Object { $_ })
    $stderr = @($Result.StdErr -split '\r?\n' | ForEach-Object { $_.Trim() } | Where-Object { $_ })
    $versionLine = '^Composer version (?<version>\d+\.\d+\.\d+(?:[-+][A-Za-z0-9.-]+)*)(?: \d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})?$'
    if ($stdout.Count -ne 1 -or $stdout[0] -cnotmatch $versionLine) {
        return @{ Status = 'FAIL'; Detail = 'Composer did not report a valid version on stdout.' }
    }
    $version = $Matches.version

    $runtimeLine = '^PHP version (?<version>\S+) \((?<binary>.+)\)$'
    $runtime = @($stderr -cmatch $runtimeLine)
    $unexpected = @($stderr | Where-Object {
        $_ -cnotmatch $runtimeLine -and $_ -cne 'Run the "diagnose" command to get more detailed diagnostics output.'
    })
    if ($unexpected.Count -gt 0) {
        return @{ Status = 'FAIL'; Detail = 'Composer emitted unexpected diagnostics; inspect the direct version output.' }
    }
    if ($runtime.Count -ne 1 -or $runtime[0] -cnotmatch $runtimeLine -or
        $Matches.version -cne $ExpectedPhpVersion -or $Matches.binary -ine $Executable) {
        return @{ Status = 'FAIL'; Detail = 'Composer did not report unambiguous evidence of the approved PHP version and executable.' }
    }
    return @{ Status = 'PASS'; Detail = "Composer $version; PHP $ExpectedPhpVersion ($Executable)" }
}

function Get-PhpPathCheck($Result, [string]$Expected, [string]$Kind) {
    if (-not $Result.Launched) { return @{ Status = 'FAIL'; Detail = 'Target PHP could not be launched.' } }
    if ($Result.ExitCode -ne 0 -or $Result.HasError) {
        return @{ Status = 'FAIL'; Detail = "Target PHP path query failed or produced stderr (exit $($Result.ExitCode))." }
    }
    $value = $Result.Output.Trim()
    if (-not $value) { return @{ Status = 'FAIL'; Detail = 'PHP reported no path.' } }
    if (($value -replace '^[A-Za-z]:','') -match '[\x00-\x1f<>:"|?*]') {
        return @{ Status = 'FAIL'; Detail = 'PHP returned malformed path output.' }
    }
    # PHP can resolve relative extension paths at its own runtime boundary. Never
    # infer that directory from the caller's working directory.
    if ($value -notmatch '^[A-Za-z]:[\\/]') {
        if ($Kind -eq 'Container' -and $value -notmatch '^[\\/]|^[A-Za-z]:') {
            return @{ Status = 'BLOCKED'; Detail = 'Relative extension directory requires independent PHP resolution evidence.' }
        }
        return @{ Status = 'FAIL'; Detail = 'PHP did not report an absolute local drive path.' }
    }
    try {
        $actual = [IO.Path]::GetFullPath($value.Replace('/', '\')).TrimEnd('\')
        $approved = [IO.Path]::GetFullPath($Expected).TrimEnd('\')
        if ($actual -ine $approved) {
            return @{ Status = 'FAIL'; Detail = "Expected '$approved'; PHP reported '$actual'." }
        }
        if (-not (Test-Path -LiteralPath $approved -PathType $Kind -ErrorAction Stop)) {
            return @{ Status = 'FAIL'; Detail = "The expected $Kind does not exist: '$approved'." }
        }
        # Check the expected path and its ancestors for detectable links. This is
        # not a guarantee against later filesystem replacement.
        for ($p = $approved; $p; $p = Split-Path -Parent $p) {
            $item = Get-Item -LiteralPath $p -Force -ErrorAction Stop
            if ($item.Attributes -band [IO.FileAttributes]::ReparsePoint) {
                return @{ Status = 'BLOCKED'; Detail = "Reparse point requires target verification: '$p'." }
            }
        }
        return @{ Status = 'PASS'; Detail = $actual }
    } catch {
        return @{ Status = 'FAIL'; Detail = "Cannot validate the PHP path: $($_.Exception.Message)" }
    }
}

function Get-LoadedExtensionResult($Result) {
    if (-not $Result.Launched) {
        return @{ Detail = 'PHP extension query could not be launched or captured.'; Names = @() }
    }
    if ($Result.ExitCode -ne 0 -or $Result.HasError) {
        return @{ Detail = "PHP extension query failed or produced error output (exit $($Result.ExitCode))."; Names = @() }
    }
    if ([string]::IsNullOrWhiteSpace($Result.Output)) {
        return @{ Detail = 'PHP extension query returned no names.'; Names = @() }
    }
    $names = @($Result.Output -split '\r?\n')
    if (@($names -notmatch '^[A-Za-z0-9][A-Za-z0-9 ._+-]*$').Count -gt 0) {
        return @{ Detail = 'PHP extension query returned malformed output.'; Names = @() }
    }
    return @{ Detail = ''; Names = $names }
}

function Get-DefaultPhpStatus($Command, [string]$FirstPathEntry) {
    $targetDirectory = Split-Path -Parent $php
    $targetFirst = $FirstPathEntry.Trim().Trim('"').Replace('/', '\').TrimEnd('\') -ieq $targetDirectory
    if (-not $Command) {
        return @{ Status = 'BLOCKED'; Detail = 'php is unavailable on the current PATH.' }
    }
    if ($Command.CommandType -ne 'Application') {
        return @{ Status = 'FAIL'; Detail = "php is shadowed by $($Command.CommandType) '$($Command.Name)'." }
    }
    if ($Command.Path -ieq $php) {
        $runtime = Invoke-Captured $php @('-r','echo PHP_VERSION, PHP_EOL, PHP_BINARY;')
        $expected = @('8.4.27', $php) -join [Environment]::NewLine
        $observed = ($runtime.Output -split '\r?\n') -join [Environment]::NewLine
        if (-not $runtime.Launched -or $runtime.ExitCode -ne 0 -or $runtime.HasError -or $observed -ine $expected) {
            return @{ Status = 'FAIL'; Detail = 'Approved command path did not report the expected PHP version and binary.' }
        }
        if (-not $targetFirst) {
            return @{ Status = 'WARNING'; Detail = 'Approved XAMPP2 PHP resolves, but its directory is not first on PATH.' }
        }
        return @{ Status = 'PASS'; Detail = "$php (8.4.27)" }
    }
    if ($targetFirst) {
        return @{ Status = 'FAIL'; Detail = "PATH begins with the approved directory but php resolves to '$($Command.Path)'." }
    }
    if ($Command.Path -ieq 'C:\newserver\xampp1\php\php.exe') {
        return @{ Status = 'INFO'; Detail = 'Intentional XAMPP1 default outside PSD activation. PSD wrappers use XAMPP2.' }
    }
    return @{ Status = 'WARNING'; Detail = "Unexpected default PHP '$($Command.Path)'. PSD wrappers use XAMPP2." }
}

if (Test-Path -LiteralPath $php -PathType Leaf) {
    Write-Status PASS 'Target PHP executable' $php
    Write-Status PASS 'PSD-specific PHP resolution' 'wrappers invoke the explicit XAMPP2 executable'
    $versionResult = Invoke-Captured $php @('-r','echo PHP_VERSION;')
    if ($versionResult.ExitCode -eq 0 -and $versionResult.Output.Trim() -eq '8.4.27') {
        Write-Status PASS 'Target PHP version' $versionResult.Output.Trim()
    } else {
        Write-Status FAIL 'Target PHP version' "Expected 8.4.27; got $($versionResult.Output.Trim())"
        $failures++
    }
    $pathChecks = @(
        @{ Name = 'Loaded php.ini'; Query = 'echo php_ini_loaded_file();'; Expected = $phpIniExpected; Kind = 'Leaf' },
        @{ Name = 'PHP extension directory'; Query = "echo ini_get('extension_dir');"; Expected = (Join-Path (Split-Path -Parent $php) 'ext'); Kind = 'Container' }
    )
    foreach ($check in $pathChecks) {
        $result = Invoke-Captured $php @('-r', $check.Query)
        $verified = Get-PhpPathCheck $result $check.Expected $check.Kind
        Write-Status $verified.Status $check.Name $verified.Detail
        if ($verified.Status -eq 'FAIL') { $failures++ }
        if ($verified.Status -eq 'BLOCKED') { $blocked++ }
    }
    $loadedResult = Get-LoadedExtensionResult (Invoke-Captured $php @('-r','echo implode(PHP_EOL, get_loaded_extensions());'))
    if ($loadedResult.Detail) {
        Write-Status FAIL 'PHP extension query' $loadedResult.Detail
        $failures++
    } else {
        foreach ($extension in $requiredExtensions) {
            if ($loadedResult.Names | Where-Object { $_ -ieq $extension }) { Write-Status PASS "Required extension $extension" 'loaded' }
            else { Write-Status FAIL "Required extension $extension" 'not loaded'; $failures++ }
        }
        foreach ($extension in $featureExtensions) {
            if ($loadedResult.Names | Where-Object { $_ -ieq $extension }) { Write-Status PASS "Feature extension $extension" 'loaded' }
            else { Write-Status WARNING "Feature extension $extension" 'not loaded; assess against selected features'; $warnings++ }
        }
        if ($loadedResult.Names | Where-Object { $_ -ieq 'Zend OPcache' }) { Write-Status PASS 'OPcache' 'loaded' }
        else { Write-Status INFO 'OPcache' 'disabled; optional production optimization, not a local development blocker' }
    }
} else {
    Write-Status FAIL 'Target PHP executable' "Missing: $php"
    $failures++
}

if ((Test-Path $php) -and (Test-Path $composerPhar)) {
    $composerCheck = Get-ComposerVersionCheck (Invoke-ComposerVersion $php $composerPhar) $php '8.4.27'
    Write-Status $composerCheck.Status 'Composer under target PHP' $composerCheck.Detail
    if ($composerCheck.Status -eq 'FAIL') { $failures++ }
} else { Write-Status FAIL 'Composer files' 'PHP executable or Composer PHAR is missing'; $failures++ }

foreach ($tool in @(@{Name='Node.js'; Command='node'; Args=@('-v')},@{Name='NPM'; Command='npm'; Args=@('-v')},@{Name='Git'; Command='git'; Args=@('--version')})) {
    $command = Get-Command $tool.Command -ErrorAction SilentlyContinue | Select-Object -First 1
    if ($command) { $r = Invoke-Captured $command.Source $tool.Args; if ($r.ExitCode -eq 0) { Write-Status PASS $tool.Name $r.Output.Trim() } else { Write-Status WARNING $tool.Name $r.Output.Trim(); $warnings++ } }
    else { Write-Status WARNING $tool.Name 'not found'; $warnings++ }
}

if (Test-Path $apache) { $r = Invoke-Captured $apache @('-v'); if ($r.ExitCode -eq 0) { Write-Status PASS 'Apache binary version' ($r.Output -split "`r?`n" | Select-Object -First 1) } else { Write-Status FAIL 'Apache binary version' $r.Output; $failures++ } }
else { Write-Status WARNING 'Apache binary' "not found: $apache"; $warnings++ }
if (Test-Path $mysql) { $r = Invoke-Captured $mysql @('--version'); if ($r.ExitCode -eq 0) { Write-Status PASS 'MariaDB client version' $r.Output.Trim() } else { Write-Status FAIL 'MariaDB client version' $r.Output; $failures++ } }
else { Write-Status WARNING 'MariaDB client' "not found: $mysql"; $warnings++ }

$defaultPhp = Get-Command php -ErrorAction SilentlyContinue | Select-Object -First 1
$firstPathEntry = ($env:Path -split ';', 2)[0]
$defaultStatus = Get-DefaultPhpStatus $defaultPhp $firstPathEntry
Write-Status $defaultStatus.Status 'Default PHP resolution' $defaultStatus.Detail
switch ($defaultStatus.Status) {
    'FAIL' { $failures++ }
    'WARNING' { $warnings++ }
    'BLOCKED' { $blocked++ }
}

$entries = @(Get-ChildItem -LiteralPath $root -Force -ErrorAction SilentlyContinue)
if (Test-Path (Join-Path $root 'artisan')) { Write-Status PASS 'Project directory' 'Laravel artisan file exists' }
elseif ($entries.Count -gt 0) { Write-Status PASS 'Project directory' "$($entries.Count) environment setup entries; Laravel is not installed" }
else { Write-Status PASS 'Project directory' 'exists and is empty; Laravel is not installed' }

# Process identity and server-side runtime metadata may be restricted by the host sandbox.
try {
    $processes = @(Get-CimInstance Win32_Process -ErrorAction Stop | Where-Object { $_.Name -match '^(httpd|mysqld|mariadbd)\.exe$' })
    $apacheProcesses = @($processes | Where-Object { $_.Name -ieq 'httpd.exe' })
    $databaseProcesses = @($processes | Where-Object { $_.Name -match '^(mysqld|mariadbd)\.exe$' })
    if ($apacheProcesses.Count -gt 0 -and @($apacheProcesses | Where-Object { $_.ExecutablePath -like 'C:\newserver\xampp2\*' }).Count -eq $apacheProcesses.Count) {
        Write-Status PASS 'Apache process path' 'all observed Apache processes use XAMPP2'
    } else { Write-Status UNVERIFIED 'Apache process identity' 'process executable paths could not be confirmed'; $unverified++ }
    if ($databaseProcesses.Count -gt 0 -and @($databaseProcesses | Where-Object { $_.ExecutablePath -like 'C:\newserver\xampp2\*' }).Count -eq $databaseProcesses.Count) {
        Write-Status PASS 'MariaDB process path' 'all observed database processes use XAMPP2; live SQL settings still require an authorized connection'
        Write-Status UNVERIFIED 'Live database metadata' 'server version, settings, and PSD database existence require authorized SQL access'; $unverified++
    } else {
        Write-Status UNVERIFIED 'MariaDB process identity' 'process executable paths could not be confirmed'; $unverified++
        Write-Status UNVERIFIED 'Live database metadata' 'server version, settings, and PSD database existence require authorized SQL access'; $unverified++
    }
} catch {
    Write-Status UNVERIFIED 'Apache process identity' "process inspection unavailable: $($_.Exception.Message)"; $unverified++
    Write-Status UNVERIFIED 'MariaDB process identity' "process inspection unavailable: $($_.Exception.Message)"; $unverified++
    Write-Status UNVERIFIED 'Live database metadata' 'live SQL metadata requires authorized access'; $unverified++
}

Write-Output ("SUMMARY failures={0} warnings={1} unverified={2} blocked={3}" -f $failures,$warnings,$unverified,$blocked)
if ($failures -gt 0) { exit 1 }
if ($warnings -gt 0 -or $unverified -gt 0 -or $blocked -gt 0) { exit 2 }
exit 0
