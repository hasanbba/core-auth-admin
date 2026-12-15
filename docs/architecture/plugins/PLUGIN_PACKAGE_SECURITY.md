# Package Security and Publisher Trust

Propose ZIP as portable transport with a root manifest, declared file inventory, protected package digest and publisher evidence. ZIP conveys no trust. Verify distribution and compatibility without executing package code, installing dependencies or invoking package scripts. Exact archive limits, signature formats and publisher policy remain open under OD-024 (archive limits) and OD-018 (publisher policy).

Validate before extraction to live directories. Use controlled private staging. Reject traversal, absolute, drive-qualified and UNC paths, link entries, duplicates, case-insensitive collisions, unexpected executables and writes outside the approved destination. Bound expansion, file count, size and nesting. Verify the declared file inventory against staged content. Bind preview and approval to immutable digest, publisher, version, dependency plan and intended target. Revalidate the same artifact before publication and reject substitution. Quarantine failures privately, capture redacted reasons, and clean staging under approved retention without deleting retained business data.

Publisher trust requires authenticated identity and integrity validation. Recommend signed inventories anchored to an approved publisher trust store for evaluation. Rotation, revocation, previously trusted packages and key distribution remain pending. A digest without authenticated provenance does not establish publisher identity. A valid signature does not establish harmlessness. Commercial license verification has separate authority, trust material and purposes. Unsigned development-only support would require a separate isolated and explicitly approved policy; it is not permitted for normal distribution in this proposal.

```mermaid
flowchart TD
 Upload[Untrusted archive] --> Inspect[Inspect structure and limits]
 Inspect --> Verify[Verify manifest inventory and trusted publisher]
 Verify --> Stage[Private bounded staging]
 Stage --> Preview[Digest bound preview and approval]
 Preview --> Recheck[Recheck exact artifact and plan]
 Recheck --> Publish[Controlled publication]
 Inspect -. reject .-> Quarantine[Private quarantine and redacted audit]
 Verify -. reject .-> Quarantine
 Recheck -. reject .-> Quarantine
```
