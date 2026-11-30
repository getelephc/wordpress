# Patches for the complete-source WordPress port

- [`full-source/`](full-source/README.md) contains the WordPress compatibility
  series. Every patch applies to a complete original file. Its manifest records
  the original, patch and resulting source hashes.

The repository does not patch Elephc. The official SDK version and complete
artifact provenance are recorded in
[`elephc/full-source/toolchain.json`](../elephc/full-source/toolchain.json).

Runtime fixtures are in `elephc/full-source/fixtures/`. Prepare and check the
complete original distribution with `scripts/prepare-wordpress.py`. Original
sources under `upstream/` are immutable generated dependencies. The primary
profile does not extract selected function ranges.
