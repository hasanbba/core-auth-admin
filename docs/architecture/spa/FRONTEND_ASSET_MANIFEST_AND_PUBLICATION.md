# Asset Manifest and Publication

The package manifest establishes trusted ownership, declared compatible contributions, and the reference to a frontend artifact inventory. The proposed separate asset metadata describes a validated public artifact set: schema revision, owner, package and asset revision, entry IDs, relative chunk and stylesheet references, safe MIME/type, size and integrity evidence, compatible frontend and shared-runtime ranges, and owned page association. No approved nested manifest or cryptographic format is selected. Validate consistency with package evidence, canonical relative paths, no links/escape, case collisions, allowed static types and expected hashes. Reject arbitrary external origins, executable configuration and server-side executable files in public output.

Stage and verify privately, publish declared precompiled static files only, then commit the complete artifact generation. Do not publish manifests containing private data, PHP, server files, source archives, secrets or sensitive maps. Actual document root and parent localhost exposure must be verified separately. See PC-17, FR-SPA-006, [package security](../plugins/PLUGIN_PACKAGE_SECURITY.md) and [deployment](FRONTEND_DEVELOPMENT_AND_DEPLOYMENT.md). Validation: independent package artifacts, MIME, integrity, case sensitivity, rollback and HTTP boundary in DEC-014.

### D-10 — Public artifact publication

```mermaid
flowchart LR
 Package[Private verified package] --> Stage[Validate declared static inventory]
 Stage --> Complete[Publish complete namespaced immutable generation]
 Complete --> Registry[Commit eligible asset metadata]
 Package -. private source remains protected .-> Private[Private filesystem]
```

## Plugin asset location (approved decision, PoC)

Compiled plugin frontend assets are not copied into `public/`. They stay in private storage, `storage/app/plugin-assets/<key>/<version>/`, outside the web root, and are served by an authorized route, `GET /plugin-assets/{key}/{version}/{file}`.

- The route answers only for an active, enabled plugin whose recorded version matches the URL. Any other state returns 404, so a deactivated plugin's assets stop being served at once.
- Before a file is served, its SHA-256 is checked against the verified inventory for that version.
- The version is part of the URL, so responses may use long-lived immutable caching; a new version gets a new URL.
- Reasons: deactivation cannot leave public files behind; cPanel docroot writes at runtime are not guaranteed; private package files stay outside the web root as the publication rules require.
- Cost: each asset request runs PHP. Plugin assets are small and few; a server-side file send or CDN can replace the route later without changing URLs.

Status: decision recorded. Implementation and runtime verification are not done.
