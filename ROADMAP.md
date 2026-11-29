# Roadmap

Pending work, ordered. Released history lives in [CHANGELOG.md](CHANGELOG.md); a delivered entry
is **removed** by the pull request that delivers it, not annotated as done.

## Breaking

Below `1.0.0` a breaking change cuts a minor release, so nothing here waits for `1.0.0`
(rak200/workflow `CONVENTIONS.md` §Versioning). The `@deprecated` docblocks remain the source of
truth.

1. **Make the `LinkedList`, `Queue` and `Deque` constructors `protected`** — #4. They are
   soft-`@deprecated` since 0.5.0, and stay public because `Queue` and `Deque` compose a
   `LinkedList` internally, whose element type cannot flow through `any()`, which returns `mixed`.
   The change closes that gap and routes all construction through the factories.
