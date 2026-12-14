# ID-02 Argon2id hosting evidence (CLI)

- **Date:** 2026-12-14
- **Records:** DEC-058 (ID-02 password policy). Implementation commits `495543f` (Argon2id, upgrade on sign-in) and `9991dd3` (one 15-character minimum).
- **Scope:** Argon2id support and timing on the shared hosting account, measured through the PHP CLI only.
- **Not in scope:** Web request limits, concurrent logins, CloudLinux/CageFS resource limits, production deployment.

## Method

- A read-only script was run once through the account's cPanel cron, using the PHP 8.4 CLI binary.
- The script hashes a random throwaway string. It reads no credential, database, or configuration.
- Output went to a file in the account home folder, outside the public web root.
- The cron job and the script and output files were removed after the run.

## Results

| Item | Value |
|---|---|
| PHP version | 8.4.28 (CLI) |
| `memory_limit` (CLI) | 512M |
| `max_execution_time` (CLI) | 0 |
| Argon2id available | yes |
| Argon2id, 64 MiB, time 3, 1 thread | median 277 ms (min 268, max 324) |
| Argon2id hash verification | passed |
| bcrypt, cost 12 | median 320 ms |
| Peak PHP memory (CLI) | 2 MiB |

A first run used `/usr/local/bin/php`, which reports PHP 8.2.36. It also supports Argon2id (median 287 ms). It is not the project target and is recorded only for comparison.

## Comparison: development machine

- PHP 8.4.27 CLI, Argon2id median about 165 ms, bcrypt median about 219 ms.
- The hosting account is roughly 1.7 times slower for Argon2id. Its timing is still within an acceptable range for login.

## Not verified

- Web SAPI memory and CPU limits. CLI limits can differ from web request limits.
- Behaviour under several simultaneous logins.
- CloudLinux/CageFS resource limits for the account.
- Any result for the deployed application. No application code was deployed to the hosting account.

## Conclusion

- Argon2id is supported on the hosting account's PHP 8.4 CLI, and verification works.
- Timing is about 277 ms per hash, which is acceptable for normal login volumes.
- The DEC-058 hosting item is partly verified: CLI support and timing are confirmed. Web request limits remain open until the application is deployed under an approved task.
