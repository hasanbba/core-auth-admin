# DEPLOYMENT AND ENVIRONMENT SECURITY

**Scope and rationale:** Local target integrity and production exposure gates. Apply these rules at the owning boundary so that reviews can verify behavior and approval before release. **Baseline:** DEC-011, DEC-012, NFR-DEPLOY-001. See the [standards index](README.md) for classifications and rule exceptions.

## STD-OPS-001 — use XAMPP2 project wrappers and explicit target verification

**Rule:** MUST use XAMPP2 project wrappers and explicit target verification. XAMPP1 and permanent PATH stay protected; do not infer environment identity from a successful command.

**Required evidence:** Record wrapper/tool/runtime target and stop on mismatches.

## STD-OPS-002 — verify HTTP denial for project root, private package, config and backup content on intended and alternate paths before sensitive material is introduced

**Rule:** MUST verify HTTP denial for project root, private package, config and backup content on intended and alternate paths before sensitive material is introduced. A public-dir vhost alone is insufficient.

**Required evidence:** Separately authorized harmless probe evidence, both intended host and localhost aliases.

## STD-OPS-003 — verify actual cPanel document root, runtime, database, scheduler, static MIME, permissions and transport

**Rule:** MUST verify actual cPanel document root, runtime, database, scheduler, static MIME, permissions and transport. Serve reviewed precompiled artifacts without mandatory Node production runtime.

**Required evidence:** Require provider acceptance evidence and disable production debug; exact compatibility remains unverified.

Verification is future work under the relevant authorization. An exception requires the documented review process in [change governance](AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md).
