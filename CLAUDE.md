# CLAUDE.md

Guidance for Claude Code when working in this repository.

@.rak200/CONVENTIONS.md
@vendor/rak200/coding-standard-php/CONVENTIONS.md

> If `.rak200/` is empty, the clone skipped its submodule:
> `git submodule update --init --recursive`. If the second import is missing, run
> `composer install` — PHP development needs it anyway.

## What this repository is

**rak200/collections** is a PHP 8.4+ library of typed generic collections — sixteen classes, from
`Vector` and `Map` to `BiMap`, `MultiSet` and `CircularBuffer` — each enforcing its element type at
run time from a discriminator string and carrying it statically through generics. It depends on
`rak200/utils` for the helpers it is built on, and on `rak200/caster` for the one interface it
implements, `Contracts\ToArray`.

## Architecture

```
src/                         # one class per collection
├── AbstractCollection.php   # shared base of Vector, Stack, Set, OrderedSet and Map
└── Internal/                # @internal: ValidatesType, HashesValues, ProvidesValueFactories,
                             #   ProvidesListBackedFactories, LinkedNode
phpstan/                     # CollectionTypeResolver, the PHPStan extension that binds generics from discriminators
tests/                       # one *Test.php per src/ class, plus suites that span several
docs/                        # the reference: an index, and one page per class
```

Production classes live under `Rak200\Collections\` (PSR-4 from `src/`); test classes under
`Rak200\Collections\Tests\` and the extension under `Rak200\Collections\PHPStan\` (PSR-4 from
`tests/` and `phpstan/`, both dev-only).

## Where the rules are

In the two imports above and in this repository's own documents. This file restates none of them.

- **Design decisions** — [ARCHITECTURE.md](ARCHITECTURE.md). A unit's own reasons are in its
  docblock and beside the lines they explain.
- **The API, the type discriminators and the factory scheme** — [docs/](docs/README.md).
- **Pending work** — [ROADMAP.md](ROADMAP.md).

The two rules this repository is asked to break most often:

- **A key lookup is `Arr::hasKey()`, never `Arr::has()`** — [ARCHITECTURE.md](ARCHITECTURE.md)
  §*Every key lookup is literal*.
- **The natives that remain are deliberate; do not swap them for utils helpers** —
  [ARCHITECTURE.md](ARCHITECTURE.md) §*The natives that stay*.

## Running one thing

A single PHPUnit suite, configured in `phpunit.xml`. One file:
`vendor/bin/phpunit tests/VectorTest.php`. A test that needs a collection no factory can build
uses the helper in `tests/ConstructsProtected.php`.
