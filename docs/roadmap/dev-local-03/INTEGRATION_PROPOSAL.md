# Proposed private bootstrap workspace integration

**Status: proposal for later owner review. No integration is authorized.** DEV-LOCAL-03-R1 preserves the private Laravel project and PSD governance workspace as separate locations.

## Candidate scope and exclusions

- **Source:** `C:\newserver\projects\psd-staging\DEV-LOCAL-02-5f6121809af7408ab85fd39fee471655\project`
- **Candidate destination:** `C:\newserver\xampp2\htdocs\psd`
- **Candidate files:** none are pre-approved. A later operation must produce an exact source and destination path manifest and classify every addition, collision, and exclusion before authorization.
- **Excluded by default:** `vendor`, caches, generated files, `.env*`, credentials, local configuration, private evidence, backups, logs, and host configuration. Any dependency materialization, initialization, key generation, database, Git, frontend, HTTP activation, or deployment work requires separate authority.

## Required entry gates

1. Record exact source and destination physical paths, volume identities, directory identities, attributes, and current state. Stop on mismatch, reparse redirection, or unexpected entries.
2. Recursively inventory both trees without following reparse points. Identify junctions, symlinks, mount points, reparse tags, and paths that can redirect traversal. Resolve and review each explicitly before any inclusion.
3. Verify effective access for the owner, administrators, relevant service identities, and other applicable principals. Review ACL inheritance and write/read access on both trees. Stop on ambiguous or excessive access.
4. Reconcile source files to accepted DEV-LOCAL-02 evidence and create byte-exact backups of every existing destination collision outside served roots. Verify backup hashes and demonstrate restoration feasibility before authorizing writes.
5. Confirm PRE-01 formal acceptance, PRE-02 HTTP exposure protection, PRE-03 readiness, applicable PSD-010 authority, and a separate time-bounded owner approval. Sensitive files cannot enter a served tree until HTTP protection is verified.

## Review package and collision policy

The later proposal package must list every candidate source path, destination path, size, SHA-256, classification, expected action, and verification rule. Mark every path as add, exact collision, excluded, or unresolved. Require a separate owner disposition for each collision. Preserve existing PSD files by default. Do not infer permission to overwrite or merge from matching names, framework conventions, or previous acceptance.

## Controlled execution and rollback

If separately authorized, freeze source and destination identities and revalidate all gates immediately before each write checkpoint. Stage only reviewed additions outside the served tree. Verify hashes, path counts, ACLs, and reparse findings before and after approved moves. Keep the private source unchanged. Stop and preserve state on the first mismatch.

Rollback may restore only verified backups of files explicitly changed by that operation. Remove only exact, hash-identified additions created by the operation. Leave nonempty directories and unexpected content for owner review. Maintain an independent recovery procedure with exact paths, hashes, sequence, and stop conditions.

## Acceptance evidence and stop boundary

The future report must include the approved manifest, complete source/destination inventory, collision decisions, backup and restore checks, ACL and reparse assessment, before/after hashes, protected-scope comparisons, staging-source preservation, and owner acceptance. It must document initialization, secrets, database, source control, frontend, HTTP, and deployment as separate gates.

**Proposed future authorization:** “I authorize integration only of the exact reviewed path manifest, during the stated bounded window, after all PRE-01, PRE-02, PRE-03, PSD-010, path, ACL, reparse, exposure, and rollback gates pass. Stop on the first failed gate and return the evidence for review.” This proposal itself grants no authority. Stop at owner review.
