# DEV-INT-01 — Owner-operated Windows PowerShell 5.1 checks

These commands address specific DEV-INT-01 evidence gaps. They are read-only and do not write files, change permissions, run applications, or make HTTP requests. Run from Windows PowerShell 5.1. Review output for secrets before returning it; these commands avoid printing file contents and command lines.

## Check 1 — Path, volume, and directory identity

**Why needed:** Codex verified resolved paths, drive letter, and root file IDs, but `fsutil fsinfo volumeinfo C:` was denied in its execution context. Owner execution can confirm volume identity and whether host-local path IDs remain stable.

```powershell
$ErrorActionPreference = 'Stop'
$roots = @(
    'C:\newserver\xampp2\htdocs\psd',
    'C:\newserver\projects\psd-staging\DEV-LOCAL-02-5f6121809af7408ab85fd39fee471655\project'
)

foreach ($root in $roots) {
    if (-not (Test-Path -LiteralPath $root -PathType Container)) {
        throw "Expected root is absent: $root"
    }

    $resolved = (Resolve-Path -LiteralPath $root -ErrorAction Stop).Path
    if (-not $resolved.Equals($root, [StringComparison]::OrdinalIgnoreCase)) {
        throw "Resolved root differs from the approved literal path: $resolved"
    }

    $item = Get-Item -LiteralPath $root -Force -ErrorAction Stop
    if (-not $item.PSIsContainer -or
        (($item.Attributes -band [IO.FileAttributes]::ReparsePoint) -ne 0)) {
        throw "Root is not an ordinary directory: $root"
    }

    [pscustomobject]@{
        Path = $resolved
        Attributes = $item.Attributes.ToString()
        CreationTimeUtc = $item.CreationTimeUtc.ToString('o')
        LastWriteTimeUtc = $item.LastWriteTimeUtc.ToString('o')
        Owner = (Get-Acl -LiteralPath $root -ErrorAction Stop).Owner
    }

    & fsutil.exe file queryfileid $root
    if ($LASTEXITCODE -ne 0) {
        throw "Could not query root file ID: $root"
    }
}

& fsutil.exe fsinfo volumeinfo C:
if ($LASTEXITCODE -ne 0) {
    Write-Error "Volume identity query failed with exit code $LASTEXITCODE. Preserve the denial as a gap."
}
```

## Check 2 — Recheck no-follow traversal counts and errors

**Why needed:** This confirms the current no-follow path coverage from the owner’s native Windows PowerShell 5.1 host. It does not calculate effective ACLs, hash every dependency file, or replace the detailed Codex inventory.

```powershell
$ErrorActionPreference = 'Stop'
$roots = @(
    'C:\newserver\xampp2\htdocs\psd',
    'C:\newserver\projects\psd-staging\DEV-LOCAL-02-5f6121809af7408ab85fd39fee471655\project'
)

foreach ($root in $roots) {
    if (-not (Test-Path -LiteralPath $root -PathType Container)) {
        throw "Expected root is absent: $root"
    }
    $resolved = (Resolve-Path -LiteralPath $root -ErrorAction Stop).Path
    if (-not $resolved.Equals($root, [StringComparison]::OrdinalIgnoreCase)) {
        throw "Unexpected resolved root: $resolved"
    }

    $pending = New-Object 'System.Collections.Generic.Stack[string]'
    $pending.Push($resolved)
    $fileCount = 0
    $directoryCount = 0
    $byteCount = [long]0
    $reparsePaths = New-Object 'System.Collections.Generic.List[string]'
    $errors = New-Object 'System.Collections.Generic.List[string]'

    while ($pending.Count -gt 0) {
        $current = $pending.Pop()
        try {
            $children = Get-ChildItem -LiteralPath $current -Force -ErrorAction Stop
        }
        catch {
            $errors.Add(($current + ': ' + $_.Exception.Message))
            continue
        }

        foreach ($child in $children) {
            if (($child.Attributes -band [IO.FileAttributes]::ReparsePoint) -ne 0) {
                $reparsePaths.Add($child.FullName)
                continue
            }
            if ($child.PSIsContainer) {
                $directoryCount++
                $pending.Push($child.FullName)
            }
            else {
                $fileCount++
                $byteCount += $child.Length
            }
        }
    }

    [pscustomobject]@{
        Root = $resolved
        Files = $fileCount
        DirectoriesBelowRoot = $directoryCount
        Bytes = $byteCount
        ReparsePointCount = $reparsePaths.Count
        TraversalErrorCount = $errors.Count
    }

    if ($reparsePaths.Count -gt 0) { $reparsePaths }
    if ($errors.Count -gt 0) { $errors }
    if ($reparsePaths.Count -gt 0 -or $errors.Count -gt 0) {
        throw "Traversal requires owner review for: $resolved"
    }
}
```

## Check 3 — ACL descriptors, owner token, and Apache identity

**Why needed:** Codex observed ACL descriptors but could not query CIM for the active Apache service/process token. This command records the current owner token and exact ACL descriptors only. It does **not** itself prove effective access for Apache or other identities.

```powershell
$ErrorActionPreference = 'Stop'
whoami.exe /all
if ($LASTEXITCODE -ne 0) { throw 'Could not record the current token groups.' }

$paths = @(
    'C:\newserver\xampp2\htdocs\psd',
    'C:\newserver\xampp2\htdocs\psd\docs',
    'C:\newserver\xampp2\htdocs\psd\scripts',
    'C:\newserver\projects\psd-staging',
    'C:\newserver\projects\psd-staging\DEV-LOCAL-02-5f6121809af7408ab85fd39fee471655\project',
    'C:\newserver\projects\psd-staging\DEV-LOCAL-02-5f6121809af7408ab85fd39fee471655\project\vendor',
    'C:\newserver\projects\psd-staging\DEV-LOCAL-02-5f6121809af7408ab85fd39fee471655\project\storage',
    'C:\newserver\projects\psd-staging\DEV-LOCAL-02-5f6121809af7408ab85fd39fee471655\project\public',
    'C:\newserver\projects\psd-staging\DEV-LOCAL-02-5f6121809af7408ab85fd39fee471655\evidence'
)

foreach ($path in $paths) {
    if (-not (Test-Path -LiteralPath $path -PathType Container)) {
        throw "Expected ACL review directory is absent: $path"
    }
    $acl = Get-Acl -LiteralPath $path -ErrorAction Stop
    [pscustomobject]@{
        Path = $path
        Owner = $acl.Owner
        InheritanceProtected = $acl.AreAccessRulesProtected
        Sddl = $acl.Sddl
        Rules = ($acl.Access | ForEach-Object {
            '{0}|{1}|{2}|Inherited={3}|Inheritance={4}|Propagation={5}' -f
                $_.IdentityReference.Value, $_.AccessControlType,
                $_.FileSystemRights, $_.IsInherited,
                $_.InheritanceFlags, $_.PropagationFlags
        }) -join '; '
    }
}

try {
    $apache = Get-CimInstance Win32_Process -Filter "Name='httpd.exe'" -ErrorAction Stop |
        ForEach-Object {
            $owner = Invoke-CimMethod -InputObject $_ -MethodName GetOwner -ErrorAction Stop
            if ($_.ExecutablePath -and
                $_.ExecutablePath.StartsWith('C:\newserver\xampp2\apache\', [StringComparison]::OrdinalIgnoreCase)) {
                [pscustomobject]@{ ProcessId = $_.ProcessId; ExecutablePath = $_.ExecutablePath; Owner = ($owner.Domain + '\' + $owner.User) }
            }
        }
    if (-not $apache) { Write-Error 'No matching XAMPP2 Apache process identity was returned.' }
    else { $apache }
}
catch {
    Write-Error ('Apache identity remains unverified: ' + $_.Exception.Message)
}
```

To establish actual effective access, the reviewer must evaluate the relevant read/list/execute/write rights for the identified Apache/PHP identity against the current ACLs using an approved Windows access-check method. Do not treat SDDL, `icacls`, `whoami`, or successful owner enumeration as an effective-access result. Do not install or download access-check tools for this task.

## Check 4 — Confirm no application/runtime work was repeated

No owner command is required. DEV-INT-01 must not repeat Composer, PHP, Artisan, database, or HTTP operations. Existing DEV-LOCAL-02 evidence is already identified in the external operation evidence manifest; this check is intentionally omitted.
