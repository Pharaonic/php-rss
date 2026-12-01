# Contributing

Thanks for contributing to this Pharaonic package.

## Branches

Each supported PHP minor has its own release line: `8.0.x`, `8.1.x`, and so on. A line only uses syntax and APIs available on its PHP version. `develop` follows the newest line.

Open fixes against the oldest affected line; maintainers port them to the other lines.

## Before coding

- Target the correct supported runtime branch.
- Keep changes focused.
- Prefer native PHP capabilities over new abstractions/dependencies.
- Preserve public compatibility unless the change explicitly targets an approved breaking line.

## Local quality gate

Install dependencies and run:

```bash
composer check
```

The package expects formatting, static analysis, tests, Composer validation, and security audit to pass.

## Package notes

- Add or update tests for every behavior change. Assert on the generated XML (XPath) rather than on getters alone.
- On `8.0.x`, do not use enums, readonly properties, `never`, first-class callables, or any other syntax added after PHP 8.0.
- New namespaced elements belong in `src/Extensions/` as `Extension` implementations; do not add extension-specific methods to `Feed` or `Item`.
- Update the documentation in `docs/` and `CHANGELOG.md` when the public API or behavior changes.

## Pull requests

Keep the PR focused and explain what changed and why. Public API additions should be deliberate and small.

Security vulnerabilities must follow `SECURITY.md`, not a public PR or issue.
