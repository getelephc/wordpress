# Current complete-source WordPress result

The port prepares the complete WordPress 7.1.4 archive with 3,782 original
files, 1,103 complete-file patches and fifteen explicit runtime fixtures.

The source pin selects Elephc v0.27.11. The updated sources passed 230,504
comparisons across all 47 primary control groups in each IR mode. The IR-off
run reproduced the references and controls from a temporary export of the
maintained sources.

## Verified identities

| Input | SHA-256 or revision |
| --- | --- |
| WordPress archive | `881e53a4681ff2cd911651b11cccdede5ae477ddf0765af5d6a1a8b219a1d835` |
| Prepared source manifest | `8f8d58529e49560b6da0164992520805becb1b66b23d4e360ad88f5bf7800d65` |
| Native dependency lock | `564a944e4194535dfadcb25fbbab2ce206aeaedfb7658458735927be10c57c37` |
| Elephc v0.27.11 tag | `62ee460cbf3161eef28e39f7b2f90dcd335661f2` |
| Elephc SDK build revision | `4773b9df377f1836490da3614d13ad30d6c49ee6` |
| Published Linux x86-64 SDK archive | `6413cf0bc634e0adf1b0875d5d4ba9990035b27efa787cd066bd0f290b686a38` |
| Released compiler executable | `1beb232d8e84cb5df23014d7bb64bb6c0f18e67954e9692781c5621b75527e37` |
| Native CLI executable | `f70c354b08d486fb8f2100be3a2aab0f0880f753d22eeeb70f4aaa45d8da274e` |
| Native HTTP executable | `1f803854f1f1af3098f9cff65e1e58a4cce3128405dbece98dccc6621a6fef76` |

The published SDK includes the WordPress compiler fixes from
[Elephc PR #2549](https://github.com/illegalstudio/elephc/pull/2549).
The [release workflow](https://github.com/illegalstudio/elephc/actions/runs/47505970876)
builds the SDK from a version-bump commit after validating the tag.
[Toolchain provenance](../../elephc/full-source/toolchain.json) records the archive,
the stripped executable, the original build manifests and all 32 packaged runtime
bridge checksums. Both WordPress targets use this same SDK without local compiler
patches.

The native lock pins 12 packages. It adds libsodium 1.0.22 and libzip 1.11.4,
including libzip's bzip2 and xz dependencies, and refreshes the libmagic and
OpenSSL recipes. PCRE2 10.47 continues to use recipe 10.
The hook callback adapter accepts mixed values at `spl_object_id()` after the
original object guard, including Closure objects.

## Verified execution

The public CLI build linked the complete bootstrap in 2301.02 seconds. It
emitted 18,000,003,929 assembly bytes, 4,327,252,984 combined object bytes and
2,147,522,936 object code bytes. The section placer preserved allocated
contents and distinct function addresses.

The native bootstrap registered 116 blocks and matched the original PHP state,
including 109 theme pattern hashes and five runtime documents. The bootstrap
also matched all seven WordPress bcrypt observations and the local ZIP round
trip through WordPress archive validation.

## Native HTTP rendering

The public `scripts/build-wordpress.sh --web` build used the complete prepared
core and `elephc/full-source/web.php`. It linked in 2582.73 seconds from
17,746,285,442 assembly bytes, yielding a 2,244,646,928-byte executable. The
section-placement linker preserved allocated object contents and distinct
function addresses.

Each request executes the original `wp-load.php` and `wp-settings.php` and
seeds four published posts in request-local SQLite. The homepage uses the
original Latest Posts block, which queries those rows with `WP_Query` and
generates plain WordPress permalinks. The post route uses `get_post()` and the
original block and shortcode pipeline. The native server listens on
`127.0.0.1:9000` with request isolation.

All 23 HTTP checks passed. Stock PHP rendered the same bodies for the homepage,
five documents and four linked posts. The suite also checked repeated requests,
both local demo assets, HEAD, 404, 405 and invalid input.

Post 1004 is generated with the bundled WordPress 7.1.4 Gutenberg serializer.
Its 18 rendered block hashes and full HTML matched, and the normalized content
diff was empty. Chromium measured zero differing pixels at 390 and 1280 pixels
wide. Stock PHP also produced the same post on the prepared source tree.

The [verification snapshot](full-source-status.json) records exact source,
compiler, harness, native executable and output identities.

## Current adaptations

- Complete original PHP files receive explicit native storage types, checked
  contract views and loader paths. Original algorithms and optional branches
  remain reviewable in their complete-file patches.
- Runtime fixtures provide in-memory SQLite, finite reflection and constant
  metadata, explicit array operations and typed native API boundaries.
- The SDK supplies Sodium, `ZipArchive`, the password provider and the original
  token map's `pack()` length writes. The local `wp_aot_uniqid()` helper retains
  PHP's decimal entropy suffix. Native controls write diagnostics to stderr
  while keeping stdout available for their JSON results.
- SimplePie's cURL version keeps the provider result separate from the string
  returned to callers. The term list builds its query parameters in the
  existing open request map across both taxonomy branches.
- Hook iteration uses explicit cursor state with mutation and recursion checks.
  Named callback identities and original filter/action behavior are retained.
  The cursor control uses named callbacks and explicit per-case state to avoid a
  native closure ownership cycle. Its 147 PHP results are byte-identical to the
  earlier closure-based fixture.
- The control reference preserves PHP 8.4 behavior for invalid
  `array_change_key_case()` modes when the host runs PHP 8.6, which raises a
  `ValueError` for those modes.
- Theme JSON uses a local immutable settings-schema snapshot and non-null key
  presence checks. Its complete-class control has 330 comparisons per IR mode.
- Query cache-key traversal captures a local database snapshot around the original
  recursive walk, retaining fresh global reads around it. Its complete-class
  control has 360 comparisons per IR mode.
- Wrapper attribute merge callbacks have explicit string arguments and results
  after the original caller normalization. The complete file has 409 comparisons
  per IR mode, including zero values, Unicode, escaping and input independence.

The CLI fixture selects the original Twenty Twenty-Five theme, English locale,
no installed plugins and isolated SQLite in memory. The HTTP entry uses the same
fixture. Full theme routing, administration, authentication, arbitrary plugins,
persistence and network operations remain outside this proof. The CLI prints
JSON; the separate web executable serves HTML on `http://127.0.0.1:9000`.
