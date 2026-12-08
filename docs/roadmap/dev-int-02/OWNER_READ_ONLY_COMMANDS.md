# DEV-INT-02-PREP — Focused Owner Checks

No repeat of PHP, Composer, Laravel, Artisan, database, or HTTP verification is requested.

## 1. Physical volume identity and capacity

**Objective:** Close the physical volume serial gap for C: and record capacity. Codex's `fsutil` and CIM calls were denied; `.NET DriveInfo` confirmed NTFS and available capacity but does not identify the physical volume serial. This is recommended before private integration to detect path/volume drift; it is not a live-runtime gate.

**Authorized path:** `C:\` only. Run Windows PowerShell 5.1 elevated only if that is the normal approved owner context; do not change policy or permissions.

```powershell
$ErrorActionPreference = 'Stop'
$drive = New-Object System.IO.DriveInfo('C:\')
if (-not $drive.IsReady) { throw 'C: is not ready.' }
'FileSystem={0};TotalBytes={1};AvailableBytes={2}' -f $drive.DriveFormat,$drive.TotalSize,$drive.AvailableFreeSpace
& fsutil.exe fsinfo volumeinfo C:
$code = $LASTEXITCODE
if ($code -ne 0) { throw "fsutil volume identity query failed with exit code $code" }
```

Expected: NTFS, capacity values, and a successful volume-information result. Stop if C: changed, is unavailable, or the command fails. Do not send unrelated host output.

## 2. Apache process identity and effective access — live-runtime track only

**Objective:** Establish service/process owner and active configuration before any future HTTP/runtime activation. Codex found no `Apache2.4` service or `httpd.exe` process in its visible context; process-owner CIM was denied. Static XAMPP2 config review is not active-state proof. This check is required for the later live-runtime track, not for a strictly offline Track A copy, provided the destination stays outside `htdocs`, its ACL is restricted, and no server mapping or activation is included.

**Authorized paths:** XAMPP2 Apache service/process metadata and `C:\newserver\xampp2\apache\conf` only. Do not query command lines of unrelated processes, inspect other installations, or make HTTP requests.

```powershell
$ErrorActionPreference = 'Stop'
try {
    $processes = @(Get-CimInstance Win32_Process -Filter "Name='httpd.exe'" -ErrorAction Stop)
    $xamppProcesses = @($processes | Where-Object { $_.ExecutablePath -and $_.ExecutablePath.StartsWith('C:\newserver\xampp2\apache\', [StringComparison]::OrdinalIgnoreCase) })
    if ($xamppProcesses.Count -eq 0) { 'No matching XAMPP2 httpd.exe process observed.' }
    foreach ($process in $xamppProcesses) {
        $owner = Invoke-CimMethod -InputObject $process -MethodName GetOwner -ErrorAction Stop
        if ($owner.ReturnValue -ne 0) { throw "GetOwner failed with code $($owner.ReturnValue)" }
        [pscustomobject]@{ ProcessId=$process.ProcessId; ExecutablePath=$process.ExecutablePath; Owner=($owner.Domain + '\' + $owner.User) }
    }
} catch { throw ('Apache process identity unavailable: ' + $_.Exception.Message) }
```

Expected: exact XAMPP2 executable path and process owner, or an explicit no-process result. For live use, also identify the matching service and active config path through owner review. Evaluate effective read/list/execute access for that identity against the eventual destination ACL using an approved Windows access-check facility; `Get-Acl`, `icacls`, and group listings alone do not establish effective access. Do not install tools or change ACLs as part of this check. Stop live-runtime planning if identity, active config, or effective access remains unknown.
