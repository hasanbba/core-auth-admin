# PSD Development Environment


## DEV-INT-04 governance handoff

The authoritative private development workspace is C:\newserver\projects\psd. Run workspace-relative commands from this root. Both original trees remain preserved. Keep the approved XAMPP2 PHP and Composer paths.

## Current private runtime

The accepted private workspace uses Laravel skeleton v13.11.0, Laravel Framework v13.45.0, XAMPP2 PHP 8.4.27, Composer 2.10.3, Git 2.52.0.windows.1 and MariaDB 10.11.16. The two application identities have schema-specific DML access and verified cross-schema denial. Laravel uses strict UTC sessions. DEV-HTTP-01 verified a temporary IPv4 loopback runtime and confirmed cleanup. The accepted Core frontend foundation adds Inertia Laravel 3.8.0, Inertia Vue 3.11.0, Vue 3.5.47, Bootstrap 5.3.9, Vite 8.4.1, Vue Vite plugin 6.1.1 and Laravel Vite plugin 3.2.1 with a JavaScript frontend (PSD-013). Apache exposure protection and production readiness remain pending.

## Overview

PSD uses the PHP CLI shipped with XAMPP2. XAMPP1 remains available for existing projects. The project wrappers invoke XAMPP2 explicitly so their behavior does not depend on whichever PHP installation is first on the machine PATH.

## PHP and Composer paths

- XAMPP2 PHP: `C:\newserver\xampp2\php\php.exe` (expected 8.4.27)
- XAMPP2 php.ini: `C:\newserver\xampp2\php\php.ini`
- Composer PHAR: `C:\ProgramData\ComposerSetup\bin\composer.phar`
- XAMPP1 PHP remains at `C:\newserver\xampp1\php\php.exe` and is not modified.

The current XAMPP2 CLI loads `C:\newserver\xampp2\php\php.ini` and reports PHP 8.4.27. At the PSD-001-R3 inspection, the `gd`, `sodium`, and `zip` directives were already enabled and all three extensions loaded. This task did not edit the shared configuration, so no PSD-001-R3 backup was created; the file's inspected SHA-256 was `CAD7904D9B494252B5ABCECA32BA66EFAD18083BEF1E1A99A180003DCC4BBD9C`. The timing and author of the existing directive changes were not established.

## PowerShell activation

From the PSD project root, activate the current PowerShell process with:

```powershell
. .\scripts\psd-env.ps1
```

Dot-sourcing is necessary for the PATH change to remain in the current shell. To start a configured child PowerShell shell instead:

```powershell
. .\scripts\psd-env.ps1 -StartChildShell
```

The PATH adjustment exists only in that shell process and its children. It does not change User or Machine PATH and does not affect already-running or unrelated terminals. No execution policy is changed.

## VS Code

The workspace settings point PHP validation at XAMPP2 PHP. The PSD PowerShell profile gets the workspace root from `${workspaceFolder}` and dot-sources the activation script without changing the current directory. Activation prepends one canonical XAMPP2 PHP entry, drops empty or whitespace-only entries, and preserves unrelated entries, their order, and their duplicates. A shadowing alias, function, or wrong command causes failure and restores the incoming PATH. VS Code settings do not configure Codex Desktop terminals. On 6 December 2026 the Project Owner confirmed XAMPP2 PHP 8.4.27 in a new VS Code integrated terminal, a direct startup in `scripts`, and a second new terminal. PHP reported `C:\newserver\xampp2\php\php.exe` and loaded `C:\newserver\xampp2\php\php.ini`. The root and non-root terminals returned `C:\newserver\xampp2\php\ext` with exit 0 after correcting the command’s quoting.

```powershell
php -r "echo ini_get('extension_dir'), PHP_EOL;"
Write-Host "Exit code: $LASTEXITCODE"
```

The original verifier exited 2 with one warning and three unverified checks. The hardened PRE-01 verifier exited 2 with zero warnings and three unverified checks in PowerShell 7. It validates extension-query success before checking membership, uses a PHP string literal compatible with tested PowerShell modes, and reports PASS for correctly activated XAMPP2 and INFO for the intentional unactivated XAMPP1 default. Subsequent owner evidence verified actual Desktop 5.1 VS Code activation, XAMPP2 Apache and MariaDB process/listener ownership, and authenticated MariaDB 10.11.16 metadata. Both owner verifier runs exited 1 because of PRE01-F01, a Composer capture false negative. Direct Composer wrappers exited 0. The Composer-only correction now verifies native exit, Composer version and approved PHP identity while allowing the observed normal stderr. Full Core verifier runs pass the Composer check in both PATH contexts. Post-correction owner Desktop 5.1 verified Composer in actual activated VS Code and a controlled unactivated child. The authenticated phpMyAdmin Home panel reports Apache-served PHP 8.4.27 and confirms mysqli, curl, mbstring and sodium. Actual web SAPI, loaded INI, extension directory, OPcache and remaining extension checks are unverified. Supplemental owner evidence established the complete global and session SQL mode sets. PRE01-F02 remains open for downstream connection-level strict-mode validation. See the [PRE-01 report](roadmap/PRE_01_VALIDATION_AND_IMPLEMENTATION_REPORT.md) for the required evidence. See the [ENV-01-R1 report](roadmap/ENV_01_R1_VALIDATION_AND_SYNCHRONIZATION_REPORT.md).

## Codex terminal

In a Codex PowerShell terminal opened at the project root, source `scripts/psd-env.ps1` for PATH-based PHP commands. For deterministic commands, use the wrappers below; they do not require prior activation.

## PHP wrapper

```powershell
.\scripts\php.ps1 -v
.\scripts\php.ps1 --ini
.\scripts\php.ps1 -m
# After Laravel is installed:
.\scripts\php.ps1 artisan --version
```

The wrapper invokes the explicit XAMPP2 executable, forwards arguments, and returns PHP's exit code.

## Composer wrapper

```powershell
.\scripts\composer.ps1 --version
```

It invokes the configured Composer PHAR using XAMPP2 PHP, temporarily prioritizes the XAMPP2 PHP directory for child processes, then restores the wrapper process PATH. It does not install packages or change global Composer configuration.

## Verification

```powershell
.\scripts\verify-environment.ps1
```

Exit codes: `0` means no detected failure or warning; `1` means a required check failed; `2` means required tooling is present but warnings or unverified checks remain. The script is read-only and distinguishes local tool readiness from live service readiness.

## PHP extensions

Laravel's core requirements and PSD feature extensions should be checked in the verification output. ZIP supports archive management; GD supports image work; Sodium may be used for signature verification; OPcache is a later production optimization and remains disabled. Current CLI tests confirmed ZIP, GD, and Sodium are loaded and functional: an archive round trip, PNG creation and dimension check, and an ephemeral signature verification (including rejection of a modified message) all passed. The test directory was removed. A first attempt under the host's protected temporary directory failed because ZipArchive could not rename its temporary file; retrying in the writable PSD workspace succeeded and left no artifacts.

The target `php.ini` directives were already active when inspected:

```ini
extension=gd
extension=sodium
extension=zip
```

No `php.ini` changes or backup were made in PSD-001-R3. Any future edit to this shared XAMPP2 configuration requires explicit approval and a verified backup. Apache is configured to load `C:/newserver/xampp2/php/php8apache2_4.dll` and use `C:/newserver/xampp2/php` as its PHP INI directory. The observed running Apache process could not be mapped to an executable path or its loaded module state. Because this configuration uses mod_php, a running Apache process generally needs a controlled restart to load PHP configuration changes; do not restart it without separate approval.

## Live server verification

In PSD-001-R4, the owner approved a one-time randomly named diagnostic PHP endpoint in this workspace. It accepted only loopback clients and returned exactly PHP version, SAPI, loaded INI path, and ZIP, GD, Sodium, PDO MySQL, and OPcache loaded status. The local HTTP response was 200 and reported PHP 8.4.27, SAPI `apache2handler`, XAMPP2 `php.ini`, ZIP/GD/Sodium/PDO MySQL loaded, and OPcache disabled. A loopback HTTP HEAD request also returned 200 with `Apache/2.4.65 (Win64), OpenSSL/3.5.1, PHP/8.4.27`. The endpoint file was removed immediately after the request; no diagnostic artifact remains.

Apache and MariaDB process names and PIDs were observed, but Windows did not return their executable paths. Loopback TCP checks to ports 80, 443, and 3306 succeeded. The Apache configuration points to the XAMPP2 PHP module, and the one-time diagnostic confirms the active web PHP configuration is XAMPP2. Since ZIP, GD, and Sodium were already loaded in the live web runtime, no Apache restart was needed; no service was restarted. At the time of PSD-001-R4, MariaDB identity and settings could not be verified because there was no authorized SQL session. The owner later supplied phpMyAdmin evidence, recorded below; the remaining SQL variables are still unverified.

## Owner-provided MariaDB evidence

The project owner supplied phpMyAdmin screenshots reporting the following active server details. These are owner-provided observations; Codex did not independently authenticate to MariaDB or query these values.

| Property | Owner-provided value |
|---|---|
| Server | MariaDB 10.11.16 |
| Host / port | `127.0.0.1:3306` |
| Base directory | `C:/newserver/xampp2/mysql` |
| Data directory | `C:\newserver\xampp2\mysql\data\` |
| Character set | `utf8mb4` |
| Collation | `utf8mb4_general_ci` |
| `SHOW DATABASES LIKE 'psd_db'` | Zero rows returned for the authenticated phpMyAdmin account |
| `SHOW DATABASES LIKE 'psd_test_db'` | Zero rows returned for the authenticated phpMyAdmin account |

The database names should therefore be treated as not visible to that account; this does not establish visibility for other accounts. The original screenshots were incomplete. Later owner evidence established both complete SQL mode sets, global `max_allowed_packet` at 1 MiB, the InnoDB default and `innodb_file_per_table=ON`. A separate session packet value was not asserted. No databases were created or changed by the PSD tasks.

## Future Laravel staging plan

Do not run Laravel installation directly over the PSD workspace. In a separately approved task:

1. Confirm the target PSD root and current file inventory; create a verified backup of project-local files before integration.
2. Choose a unique, initially nonexistent staging directory outside Apache's document root, for example `C:\newserver\xampp2\psd-staging\laravel-<timestamp>`. Verify the resolved path is outside `C:\newserver\xampp2\htdocs` and does not already exist.
3. Run the project Composer wrapper with the explicit XAMPP2 runtime to scaffold Laravel into that empty staging directory, using `--no-scripts` so skeleton hooks do not generate `.env`, run key generation, or perform migrations as a side effect. Do not use a nested `psd` target directory.
4. Inventory hidden and ordinary staged files and compare them with the PSD root before copying anything. Produce a conflict list first; never overwrite `.vscode`, `scripts`, existing `docs`, `AGENTS.md`, `README.md`, or `CHANGELOG.md`. Resolve any collision explicitly and preserve the original workspace backup.
5. Transfer only reviewed, non-conflicting application files into the PSD root. Keep `.env` absent until a later approved local configuration step. Do not point the serving document root at the Laravel repository root; configure it to the project's `public` directory in a separate authorized web-server task.
6. Validate the merged inventory and PHP/Composer runtime, then retain the staging tree until acceptance. Roll back by restoring the verified PSD backup and removing only the uniquely named staging directory after confirming its resolved path.

This plan has not been executed; no staging directory exists. Exact package resolution and any migration behavior must be checked in the future approved installation task.

## Known limitations

- Default machine PHP resolution may still select XAMPP1; wrappers avoid that ambiguity.
- PATH activation affects only the current process and child processes.
- VS Code workspace terminal settings do not affect Codex Desktop terminals.
- This setup does not configure Apache, `psd.test`, MariaDB, or databases.
- Apache and MariaDB process executable identities remain UNVERIFIED because Windows did not return paths, even though process IDs were observed.
- Loopback TCP reachability to ports 80, 443, and 3306 succeeded. Live PHP was confirmed separately by the approved temporary endpoint. Owner evidence identifies MariaDB 10.11.16 and its XAMPP2 directories; process executable attribution and several SQL settings remain unverified, and the target databases returned zero rows for that phpMyAdmin account.
- Historical environment verification preceded installation. The private Laravel dependency and runtime baseline is now accepted, and PSD-013 resolved the frontend stack. Apache exposure protection and deployment readiness remain unverified.

## Provisional framework compatibility

Laravel 13's current release policy supports PHP 8.3 through 8.5; the Laravel Framework package constraint is `^8.3` and the current stable package metadata lists Composer runtime API `^2.2`. Laravel's deployment documentation lists the required PHP extensions. MariaDB 10.3+ is supported. The current local PHP version and required extension set meet those documented framework requirements.

Laravel's Vue starter kit uses Vue 3 and Inertia 3, and the official starter kit currently favors Tailwind. PSD's approved admin UI uses Bootstrap 5.3; do not introduce Tailwind automatically. Bootstrap documents its own Vite integration. PSD's custom Vue/Inertia/Bootstrap integration was resolved and accepted in PSD-013 with the versions recorded under Current private runtime. Current Vite 8 documentation requires Node.js 20.19+ or 22.12+; installed Node.js 24.15.0 meets that engine floor. cPanel PHP versions and extensions vary by host and domain, so verify the actual account's MultiPHP availability, extensions, document root, and Composer workflow before deployment.

## Troubleshooting

- Confirm XAMPP2 PHP directly: `& 'C:\newserver\xampp2\php\php.exe' -v`.
- Check which `php` PATH selects: `where.exe php`.
- Re-run the environment verification script and inspect FAIL/WARNING/UNVERIFIED rows.
- Confirm the Composer PHAR exists at the documented path before invoking its wrapper.
- If a requested optional extension is not loaded, inspect its DLL and `php.ini` directive. Do not edit shared configuration without owner approval.
- The environment verifier treats OPcache being disabled as informational for local development. The verifier checks PHP's loaded INI and extension directory against the approved existing absolute paths. A relative extension directory or a detected reparse point is BLOCKED until resolved independently. Exit 0 is clean, exit 1 signals a failed check, and exit 2 signals warnings, blocked checks, or unverified evidence without a failure.

## Rollback

The activation script changes only its PowerShell process; close that shell to discard the change. The Composer wrapper restores its temporary PATH in a `finally` block. To remove this PSD-only setup, delete the listed project-local files after confirming they contain no later edits. No system, XAMPP1, or shared XAMPP2 configuration was changed by this setup.

## cPanel deployment

Local `.vscode` settings and PowerShell scripts are development-only and are not required on production servers. Confirm the hosting account's PHP version, required extensions, Composer availability or deployment workflow, document root, and database support before deployment. Keep production secrets outside source control and configure the web root to the Laravel `public` directory.


**PRE-01-WEB-01:** Preflight blocked. Codex could parse the installed Apache configuration but could not establish live process/listener provenance or test effective loopback isolation. No temporary diagnostic, marker or configuration was created. See the [operation record](roadmap/PRE_01_VALIDATION_AND_IMPLEMENTATION_REPORT.md#pre-01-web-01).


Owner-assisted WEB-01 evidence subsequently identified the live XAMPP2 main and worker processes, all four wildcard HTTP/HTTPS listeners, and the worker ServerRoot selector. That does not establish a loopback-only route. Proposed mechanisms remain undeployed pending effective-config and isolation review.

## PRE-01-WEB-01 owner evidence reconciliation — 2026-12-07

Owner-provided evidence at 2026-12-07T03:46:52.5766351+06:00 identifies the XAMPP2 Apache main/worker process tree, parent XAMPP Control Panel process and IPv4/IPv6 wildcard listeners on ports 80/443. Owner curl to both loopback root URLs returned HTTP 302 with exit 0. A later owner screenshot shows the ordinary XAMPP dashboard reached from a same-Wi-Fi smartphone at 192.168.0.134. These observations establish connectivity and test readiness only; no diagnostic route was deployed.

The installed Apache 2.4.65 configuration parses successfully, but the exact configuration bytes loaded by the running process and effective authorization are not proven. The owner declared local relay topology and smartphone non-loopback IPv6 capability UNKNOWN. Gate A remains blocked. No Apache, PHP, MariaDB, firewall, PATH or XAMPP configuration was changed. See the PRE-01 report.


### PRE-01-WEB-01 final feasibility status — 2026-12-07

TEST H–J establish listener inventory, Ethernet IPv6 scope and active access-log attribution for one harmless loopback root request. They do not prove relay exclusion, non-loopback IPv6 capability, effective live Apache merge or marker-denial attribution. Gate A remains blocked and web-runtime verification is recommended for formal deferral. No route or configuration change was made. See the PRE-01 report.


### DEV-LOCAL-03 acceptance reconciliation

The owner-accepted private staging baseline is Laravel skeleton v13.11.0, Laravel Framework v13.45.0, 77 runtime packages, and 33 development packages. Historical execution evidence records PHP 8.4.27; the skeleton declares PHP ^8.3 and resolved framework dependencies include a PHP >=8.4.1 requirement. This staging result does not change PSD installation or deployment status. DEV-SEC-01 applies only to the approved DEV-LOCAL-02 operation. PRE-01 remains pending, WEB-01 is deferred, PRE-02/PRE-03/PSD-010 retain existing gates, and DEC-014 remains mandatory and pending. Recursive filesystem, effective ACL, and reparse verification is required before integration.

[Evidence, limits and integration gates](roadmap/dev-local-03/DEV_LOCAL_03_REPORT.md), with source details in the [evidence inventory](roadmap/dev-local-03/EVIDENCE_INVENTORY.md).
