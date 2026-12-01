# Maintaining This Package

This file records package-specific maintainer facts that are safe to keep in the public repository.

## Purpose

A lightweight, dependency-free RSS 2.0 feed generator for PHP: `Feed` and `Item` with a fluent API, validation at serialization time, and namespaced extensions (Atom, Content, Dublin Core, Media RSS, or custom ones through `Contracts\Extension`).

## Supported PHP lines

One branch per PHP minor, from `8.0.x` to `8.6.x`. Each line requires exactly its PHP minor (`>=8.N <8.N+1`) and releases patch versions `8.N.*`. `develop` is the default branch.

## Public API invariants

- The root namespace is `Pharaonic\RSS`.
- Output is RSS 2.0 in specification element order; items and extensions keep insertion order.
- Every generated document is well-formed: invalid UTF-8 and XML 1.0 control characters are rejected with an `InvalidElementException`, and `]]>` is split inside CDATA.
- Dates keep the offset of the given `DateTimeInterface`; output never depends on the server timezone or locale.
- Every package failure extends `Exceptions\RssException`. Messages are English.
- The package never sends headers or prints output.

## Package-specific constraints

- Runtime requirements: PHP and `ext-xmlwriter` only. `ext-dom` is a development requirement for the tests.
- `Writer\Xml` is the documented safe-writing API for custom extensions; keep it stable.

## Recorded compatibility decisions

- 8.0.1 changed the root namespace from `Pharaonic\Rss` back to `Pharaonic\RSS` in a patch release. Accepted as a one-off exception: 8.0.0 was live for minutes and the change restored the 1.x namespace. No alias.
- 8.0.3, the 8.1–8.5 patch releases and 8.6.0 remove the `Support` namespace without aliases (owner decision, 2026-12-01): `Day` and `CloudProtocol` moved to `Elements`, `Xml`, `NamespaceRegistry` and `DateFormatter` to `Writer`. The upgrade guide lists the replacements.

## Branch notes

Fix on the oldest affected line, then port forward to each later `8.N.x` line and `develop`, adjusting tool versions to each line's PHP minor.

## Documentation

https://pharaonic.dev/packages/php/rss

Keep this file factual and package-specific. General Pharaonic engineering policy belongs in the private engineering repository, not here.
