# DEV-INT-02 — Proposed Private Workspace Consolidation Runbook

**Status:** Owner review only. This runbook is not an execution authorization. The approved destination `C:\newserver\projects\psd` is currently absent. Future commands below were prepared for review and were not executed.

## 1. Owner authorization and prerequisite decision

Before running any command that writes, the owner must separately approve the exact text in [INT-P01](PRIVATE_INTEGRATION_PREREQUISITE_DECISION.md) or an approved replacement; accept the exact manifest and SHA-256 in the external artifact index; designate a protected external backup location and evidence location; set a bounded start/expiry time in Dhaka time; and authorize the target creation, restrictive ACL and exact copy operation. The owner must provide/disposition INT-IR-F01–F15. Acceptance of DEV-INT-02-PREP alone authorizes no write.

Keep live gates unchanged. This proposal's offline Track A exception is only to the earlier DEV-INT-01 runbook condition that all runtime gates pass before any write. It does not alter the normative dependency matrix. If the owner does not explicitly adopt this scoped exception, stop before creating C. No application/runtime activity is covered.

## 2. Exact scope and dispositions

- Source A: `C:\newserver\projects\psd-staging\DEV-LOCAL-02-5f6121809af7408ab85fd39fee471655\project`
- Source B: `C:\newserver\xampp2\htdocs\psd`
- Destination C: `C:\newserver\projects\psd`
- Expected result: 230 files (56 from A, 174 from B) and 50 relative directories, subject to a fresh owner-approved manifest. Use the approved manifest's `expected_bytes` value for the byte total; it is pinned by the manifest hash in the owner's authorization.
- Preserve both A and B. Do not move, rename, delete, or retire either source.
- Preserve Source B `AGENTS.md` and `README.md`. Exclude A `vendor/`, generated package/service manifests, and upstream `CLAUDE.md`. Include only the eleven reviewed storage scaffold files, `.env.example`, and `.npmrc` as individually listed. There are zero held files in the reviewed manifest.
- Do not create `.env`, generate a key, run dependencies, initialize Git, access a database, build a frontend, activate an HTTP endpoint, or change server/system configuration.

The manifest is a review snapshot, not a standing authorization. Any source or destination drift requires a new owner review.

## 3. Required external backup and evidence

Choose an exact backup/evidence directory outside all served roots, outside A/B/C, with checked ancestors and no unexpected reparse points. Confirm enough capacity for the complete approved copy (current estimate 3.42 MiB), a byte-exact backup of any pre-existing destination state (currently none), and manifests/logs. The backup should preserve the pre-operation state; because C is absent, this is a destination-absence record plus independently hashed source manifests and external copies of required governance evidence. Do not put private operational evidence under `htdocs`.

The operator must verify backup hashes/readability before any destination write. If C unexpectedly exists, stop; do not overwrite, inspect broadly, back up, or modify it without a new scope decision. No backup was created during preparation.

## 4. Stage A — preflight (read-only)

Run in Windows PowerShell 5.1 after owner approval. Set `$manifestPath` and `$manifestSha256` to the exact external `integration-manifest.json` and digest recorded in `artifact-index.json`; set `$backupRoot` to the exact approved external path. Do not copy this block into a different shell without reviewing literal paths.

```powershell
$ErrorActionPreference = 'Stop'
$sourceA = 'C:\newserver\projects\psd-staging\DEV-LOCAL-02-5f6121809af7408ab85fd39fee471655\project'
$sourceB = 'C:\newserver\xampp2\htdocs\psd'
$destination = 'C:\newserver\projects\psd'
$manifestPath = '<owner-approved external integration-manifest.json>'
$manifestSha256 = '<owner-approved artifact-index digest>'
$backupRoot = '<owner-approved external backup directory>'

if ((Test-Path -LiteralPath $destination)) { throw 'Destination exists; stop for owner review.' }
foreach ($root in @($sourceA, $sourceB, (Split-Path -Parent $destination), $backupRoot)) {
    if (-not (Test-Path -LiteralPath $root -PathType Container)) { throw "Required directory absent: $root" }
}
$manifestHash = (Get-FileHash -LiteralPath $manifestPath -Algorithm SHA256 -ErrorAction Stop).Hash.ToLowerInvariant()
if ($manifestHash -ne $manifestSha256.ToLowerInvariant()) { throw 'Manifest hash mismatch.' }
$manifest = Get-Content -LiteralPath $manifestPath -Raw -ErrorAction Stop | ConvertFrom-Json
if ($manifest.destination.path -ne $destination -or $manifest.destination.exists) { throw 'Manifest target identity is unexpected.' }
if ($manifest.expected_consolidated_file_count -ne 230 -or $manifest.approved_files.Count -ne 230) { throw 'Approved manifest count mismatch; obtain a revised approval.' }
if (Test-Path -LiteralPath (Join-Path $backupRoot '.') -PathType Container) {
    $backupFull = [IO.Path]::GetFullPath($backupRoot).TrimEnd('\')
    foreach ($served in @('C:\newserver\xampp2\htdocs')) {
        if ($backupFull.StartsWith($served, [StringComparison]::OrdinalIgnoreCase)) { throw 'Backup path is under a known served root.' }
    }
}
foreach ($row in $manifest.approved_files) {
    if ($row.source_id -eq 'A') { $expectedRoot = $sourceA }
    elseif ($row.source_id -eq 'B') { $expectedRoot = $sourceB }
    else { throw "Unknown source id: $($row.source_id)" }
    if (-not $row.source_path.StartsWith(($expectedRoot + '\'), [StringComparison]::OrdinalIgnoreCase)) { throw "Source path escapes approved root: $($row.destination_relative_path)" }
    if ($row.destination_relative_path -match '(^|[\\/])\.\.([\\/]|$)|^[\\/]|:') { throw "Unsafe relative path: $($row.destination_relative_path)" }
    if (-not (Test-Path -LiteralPath $row.source_path -PathType Leaf)) { throw "Source file missing: $($row.source_path)" }
    $file = Get-Item -LiteralPath $row.source_path -Force -ErrorAction Stop
    if ($file.Length -ne [int64]$row.bytes) { throw "Source size drift: $($row.destination_relative_path)" }
    $hash = (Get-FileHash -LiteralPath $row.source_path -Algorithm SHA256 -ErrorAction Stop).Hash.ToLowerInvariant()
    if ($hash -ne $row.sha256.ToLowerInvariant()) { throw "Source hash drift: $($row.destination_relative_path)" }
}
$drive = New-Object System.IO.DriveInfo('C:\')
$required = [int64](($manifest.approved_files | Measure-Object -Property bytes -Sum).Sum)
if ($drive.AvailableFreeSpace -lt ($required * 5)) { throw 'Insufficient capacity for copy plus safety margin.' }
'Preflight evidence collected. Do not continue unless every command succeeded and the owner-approved run remains in scope.'
```

This block must also record file IDs for A, B and the destination parent; verify the physical volume identifier using the approved owner procedure; recheck every root ancestor for reparse points; repeat the no-follow inventories; and verify the external backup before creation. Any denied command or unexpected output is a stop, not a PASS. Do not print file contents or secrets.

## 5. Stage B — create C with a restricted ACL

Execute only after the accepted Track A decision, exact manifest, backup verification, path identity, and owner authorization are all recorded. The ACL must protect the destination from inherited broad access; use only the owner SID, SYSTEM, and local Administrators. Verify the resulting owner, protected inheritance and exact allow list before creating child directories. Apply and read back the same policy on all 49 required directories.

```powershell
$ownerSid = [Security.Principal.WindowsIdentity]::GetCurrent().User
$systemSid = New-Object Security.Principal.SecurityIdentifier('S-1-5-18')
$adminsSid = New-Object Security.Principal.SecurityIdentifier('S-1-5-32-544')
$inherit = [Security.AccessControl.InheritanceFlags]::ContainerInherit -bor [Security.AccessControl.InheritanceFlags]::ObjectInherit
$acl = New-Object Security.AccessControl.DirectorySecurity
$acl.SetAccessRuleProtection($true, $false)
$acl.SetOwner($ownerSid)
foreach ($sid in @($ownerSid, $systemSid, $adminsSid)) {
    $rule = New-Object Security.AccessControl.FileSystemAccessRule($sid, [Security.AccessControl.FileSystemRights]::FullControl, $inherit, [Security.AccessControl.PropagationFlags]::None, [Security.AccessControl.AccessControlType]::Allow)
    $acl.AddAccessRule($rule)
}
New-Item -ItemType Directory -Path $destination -ErrorAction Stop | Out-Null
Set-Acl -LiteralPath $destination -AclObject $acl -ErrorAction Stop
$actual = Get-Acl -LiteralPath $destination -ErrorAction Stop
if (-not $actual.AreAccessRulesProtected -or $actual.Owner -ne $ownerSid.Translate([Security.Principal.NTAccount]).Value) { throw 'Destination ACL/owner verification failed; stop and preserve the directory.' }
$allowedSids = @($ownerSid.Value, $systemSid.Value, $adminsSid.Value)
$actualSids = @($actual.Access | ForEach-Object {
    if ($_.AccessControlType -ne [Security.AccessControl.AccessControlType]::Allow -or
        $_.FileSystemRights -ne [Security.AccessControl.FileSystemRights]::FullControl) { throw 'Unexpected destination ACL rule.' }
    $_.IdentityReference.Translate([Security.Principal.SecurityIdentifier]).Value
})
if ($actualSids.Count -ne 3 -or @($actualSids | Where-Object { $_ -notin $allowedSids }).Count -gt 0) { throw 'Destination ACL principal list differs from the approved owner/SYSTEM/Administrators set.' }
```

Create each manifest directory one level at a time under C, with containment checks and the same restricted ACL, then read back each directory's descriptor.

```powershell
function New-RestrictedDirectoryAcl {
    param([Security.Principal.SecurityIdentifier]$OwnerSid)
    $result = New-Object Security.AccessControl.DirectorySecurity
    $result.SetAccessRuleProtection($true, $false)
    $result.SetOwner($OwnerSid)
    foreach ($sid in @($OwnerSid, $systemSid, $adminsSid)) {
        $rule = New-Object Security.AccessControl.FileSystemAccessRule($sid, [Security.AccessControl.FileSystemRights]::FullControl, $inherit, [Security.AccessControl.PropagationFlags]::None, [Security.AccessControl.AccessControlType]::Allow)
        $result.AddAccessRule($rule)
    }
    return $result
}

foreach ($relative in ($manifest.required_directories | Sort-Object { ($_ -split '/').Count })) {
    $targetDirectory = [IO.Path]::GetFullPath((Join-Path $destination $relative))
    if (-not $targetDirectory.StartsWith(($destination + '\'), [StringComparison]::OrdinalIgnoreCase)) { throw "Directory escapes destination: $relative" }
    if (-not (Test-Path -LiteralPath $targetDirectory -PathType Container)) {
        New-Item -ItemType Directory -Path $targetDirectory -ErrorAction Stop | Out-Null
    }
    Set-Acl -LiteralPath $targetDirectory -AclObject (New-RestrictedDirectoryAcl -OwnerSid $ownerSid) -ErrorAction Stop
    $readBack = Get-Acl -LiteralPath $targetDirectory -ErrorAction Stop
    if (-not $readBack.AreAccessRulesProtected) { throw "Directory ACL inheritance is not protected: $relative" }
    $childSids = @($readBack.Access | ForEach-Object {
        if ($_.AccessControlType -ne [Security.AccessControl.AccessControlType]::Allow -or
            $_.FileSystemRights -ne [Security.AccessControl.FileSystemRights]::FullControl) { throw "Unexpected ACL rule: $relative" }
        $_.IdentityReference.Translate([Security.Principal.SecurityIdentifier]).Value
    })
    if ($childSids.Count -ne 3 -or @($childSids | Where-Object { $_ -notin $allowedSids }).Count -gt 0) { throw "Directory ACL principals differ from the approved set: $relative" }
}
```

If directory creation or ACL verification fails, do not copy files and do not recursively delete C. Record the exact partial state for owner review.

## 6. Stage C — copy only manifest files

Copy each row literally from its declared source into its relative destination path. Confirm the destination remains below C, the target file does not already exist, and source SHA-256 still matches. Copy files without preserving unreviewed source ACLs; the new destination must inherit the restricted ACL. Verify each copied file's size and SHA-256 immediately. Do not copy unlisted directories or files.

```powershell
foreach ($row in $manifest.approved_files) {
    $target = [IO.Path]::GetFullPath((Join-Path $destination $row.destination_relative_path))
    if (-not $target.StartsWith(($destination + '\'), [StringComparison]::OrdinalIgnoreCase)) { throw "Target escapes destination: $($row.destination_relative_path)" }
    if (Test-Path -LiteralPath $target) { throw "Unexpected target exists: $($row.destination_relative_path)" }
    $sourceHash = (Get-FileHash -LiteralPath $row.source_path -Algorithm SHA256 -ErrorAction Stop).Hash.ToLowerInvariant()
    if ($sourceHash -ne $row.sha256.ToLowerInvariant()) { throw "Source changed during copy: $($row.destination_relative_path)" }
    Copy-Item -LiteralPath $row.source_path -Destination $target -ErrorAction Stop
    $copied = Get-Item -LiteralPath $target -Force -ErrorAction Stop
    $copiedHash = (Get-FileHash -LiteralPath $target -Algorithm SHA256 -ErrorAction Stop).Hash.ToLowerInvariant()
    if ($copied.Length -ne [int64]$row.bytes -or $copiedHash -ne $row.sha256.ToLowerInvariant()) { throw "Copied file mismatch: $($row.destination_relative_path)" }
}
```

Do not print PASS after a failed copy or verification. Stop on the first error; leave the observed partial state intact for the owner. Do not run Laravel, Composer, Artisan, npm, Git, migrations, database clients, or servers.

## 7. Stage D — final validation and preservation

Re-enumerate C without following reparse points. Require exactly 230 files, the approved 50 directories, no extras, no missing entries, no duplicate paths, no alternate streams, and exact size/hash matches. Confirm the two collision files match Source B. Confirm A's and B's no-follow path/size/timestamp inventories are unchanged from the immediate pre-copy manifests; re-hash all 230 source rows and all 174 B files. Re-read C ACLs and ensure no broad principals were introduced. Compare current live/runtime gates and the original PRE-01 register to the pre-run snapshots; there must be no changes.

Produce before/after manifests, counts, hash reconciliation, ACL and reparse evidence, exact added files, failure/deviation records, and external artifact hashes. Stop at owner review. Do not switch the active governance workspace, retire A/B, or begin a subsequent task.

## 8. Backup, interruption, and rollback boundaries

The operation targets a previously absent directory, so rollback must not affect A or B. Before execution, preserve proof that C is absent and verify an external copy of all evidence needed to reproduce the operation. During execution, log each created directory and copied file with its manifest row and hash. On interruption, stop and preserve C and the log for review. Rollback, if explicitly authorized in the future package, may remove only individually enumerated files and directories positively verified as created by that operation and only while their current hashes/emptiness match the after-manifest. Never use unrestricted `Remove-Item -Recurse`; never remove unexpected or modified items. If any condition differs, leave state untouched for owner review.

## 9. Live-runtime boundary

No HTTP denial probe is required solely to copy offline into C under the proposed Track A decision; the destination is outside the known htdocs root and the task does not activate Apache, PHP, Laravel or a development server. The on-disk Apache mapping review is limited and its active configuration remains unverified. This runbook does not permit access over HTTP or change PRE-02. Before any later web/runtime use, establish active Apache/PHP identity and mappings, effective access and the PRE-01/PRE-02/PRE-03/PSD-010 gates under their separate authorizations. DEC-014 remains mandatory and pending.
