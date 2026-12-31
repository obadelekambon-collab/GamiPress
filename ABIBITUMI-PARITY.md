# GamiPress 8.3.1 parity review

This branch preserves the original fork history. Its first commit is a byte-exact mirror of the free public WordPress.org 8.3.1 core distribution (1,635 files; every SHA-256 matches the official checksums). The next commit restores only the two historical public Tambaqui compatibility hooks from commit 07869ca. The rank-type fix from commit 1003a3f already exists upstream.

- Source: https://downloads.wordpress.org/plugin/gamipress.8.3.1.zip
- Checksums: https://downloads.wordpress.org/plugin-checksums/gamipress/8.3.1.json
- ZIP SHA256: 0b3f953d65de92ee54d6b4a824ee64381d893530a75158ed4f506207151ecfbc
- Exact vendor-tree commit: 7d4b6cf027fcd42a15707c63851161c016ed5554
- Official header identifies GPLv3; the official bundled license text identifies AGPLv3. Both are preserved verbatim. Do not treat either as permission to redistribute vendor trademarks or any commercial-only material. No private add-ons included.

## Historical compatibility

The five-argument award log function remains backward-compatible with its original four-argument call form. The public historical hooks are available for trusted plugin code. Canonical achievement ID and administrative log classification remain authoritative, and unusable filtered values fall back safely.

## Verified locally

- 981/981 PHP source files pass PHP8.3 CLI syntax verification.
- php tests/abibitumi-parity.php: 18 source-contract assertions exercise actual award/log, points allowance/denial and deduction, ranks and legacy hook behaviors using isolated stubs.
- No WordPress/MariaDB fixture, paid-add-on integration, concurrent points transaction, or production upgrade has been certified. Tests are source-level, not a claim of runtime parity. The tests and this review note are not distributable runtime files.

## Launch gate

The authorized upstream 8.3.2 changelog now describes a security race fix for concurrent achievement/rank unlocking with points (https://wordpress.org/plugins/gamipress/). This branch intentionally establishes exact 8.3.1 parity; it is not a recommendation to deploy 8.3.1 while the security fix is outstanding. Review the next official security release on a separate branch, retain the historic hooks, and require clean isolated upgrade/rollback plus points, ranks, achievements, concurrency, and all intended integration acceptance before production.
