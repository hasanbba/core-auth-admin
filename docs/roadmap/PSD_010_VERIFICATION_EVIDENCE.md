# PSD-010 Verification Evidence (read-only review)

Written for: the Project Owner reviewing PSD-010 before formal acceptance.

Status: evidence only. This note does not accept PSD-010 and authorizes no execution. The owner acceptance decision is separate.

Recorded on: 2026-12-14. Repository commit at check time: 864d254.

## Scope performed

- Read-only runtime and dependency checks.
- Full test suite on the approved test database `psd_test_db`.
- No file changes to the application, no migrations, no database creation, no configuration changes.

## Results

| Check | Command | Result |
|---|---|---|
| PHP runtime | `.\scripts\php.ps1 -v` | PHP 8.4.27 (`C:\newserver\xampp2\php\php.exe`) |
| Composer | `.\scripts\composer.ps1 --version` | Composer 2.10.3 |
| Laravel | `.\scripts\php.ps1 artisan about --only=environment` | Laravel Framework 13.46.0, environment local, debug OFF |
| composer.lock | SHA-256 | `f94d0ef2ff426c4b49c20887bab286d9bd4a6d74f50d119586075002770180ec` |
| composer.json | SHA-256 | `99e47cb880beb1640589ac79dcecbe28c86f47874a6a71e66ef03cf93d5784d0` |
| Test suite | `.\scripts\php.ps1 artisan test` with `.env.psd-mariadb-test` loaded | 166 passed, 0 failed, 736 assertions, exit code 0 |

## Notes

- The test run used the approved test database only. No application or production database was touched.
- A first test run returned exit code 255 because of the pipeline used to display output. A rerun without the pipeline returned exit code 0.
- No secrets, passwords or tokens are recorded in this note.

## Not verified by this check

- Owner acceptance of PSD-010 (separate decision).
- Any staging or production behaviour.
- Apache or document-root isolation (see KI-010 in `docs/KNOWN_ISSUES.md`).
