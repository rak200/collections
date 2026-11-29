# Architecture

Why `rak200/collections` is shaped the way it is. The reference for *what* each collection does is
[`docs/`](docs/README.md). This page covers the choices a consumer can see from outside the
library, and the ones a contributor could undo by accident.

## Construction goes through factories

Collections are built through static factories, not with `new`: `any()`, `of()`, and the
pseudo-type family `ofInt()`, `ofString()`, `ofBool()`, `ofFloat()`, `ofObject()` and
`ofCallable()`. The constructors are `protected`. A discriminator string passed to `new` is a
runtime value, and no analyser can turn it into a generic parameter. A factory that declares a
literal `@return self<int>` works in PHPStan and in an IDE alike.
[`docs/internals.md`](docs/internals.md#construction--the-factory-scheme) lists the factories per
class.

- **`protected`, not `private`.** A consumer can subclass a collection and still call
  `parent::__construct()`. `tests/ConstructorVisibilityTest.php` pins this for every class that
  can be subclassed, by calling its constructor through an anonymous subclass. `ImmutableSet` and
  `ImmutableMap` are `final`, so the question does not arise there.
- **`of()` is declared inline in every class**, not in the `ProvidesValueFactories` trait. A
  per-call method template (`class-string<T>` → `self<T>`) does not resolve through a trait in IDE
  analysis.
- **`Queue` and `Deque` are handed the `LinkedList` they wrap.** Their constructor takes the
  list, not a discriminator. Their pseudo-type factories come from `ProvidesListBackedFactories`,
  which builds the list through the `LinkedList` factory of the same name, so the element type
  reaches them from that factory's literal return type. Nothing outside `LinkedList` calls its
  constructor, so all three stay `protected`. Building the list from a discriminator instead would
  need a public `LinkedList` method that takes one at run time: a constructor under another name,
  and the untyped path the factories exist to close.
- **An analyser extension covers the constructor calls that no factory makes.**
  `phpstan/CollectionTypeResolver.php` binds a collection's generic parameters from its
  discriminator argument. PHPStan runs it and an IDE does not, so the factories still carry
  literal return types.

## Every key lookup is literal

Every key lookup goes through `Arr::hasKey()`, never `Arr::has()`. Since `rak200/utils` 3.0.0,
`Arr::has()`, `get()` and `getOrNull()` traverse a string key on `.`, which is wrong at every call
site here:

- a map key is a caller-supplied string, so `'user.name'` is one key, not a path;
- a set or bag key is an `Internal\HashesValues` hash that carries the value verbatim, so the
  string `'a.b'` is stored under `'s:a.b'`.

The dot-aware form would report a stored entry as absent, and it would let a nested array answer
for a dotted key. `tests/LiteralKeyLookupTest.php` pins the literal form across `Map`,
`ImmutableMap`, `MultiMap`, `BiMap`, `Set`, `OrderedSet` and `ImmutableSet`.

## The natives that stay

The rule to prefer `rak200/utils` over native PHP applies here, and the natives that remain are
deliberate. Each is declared in its file's `use function` block, and each has its reason:

- **`is_a()`**, in the class-string arm of `Internal\ValidatesType::checkType()`. The reason is in
  that class's docblock.
- **`max()`** in `MultiSet::count()` and `LinkedList::remove()`. Both clamp into an
  `int<0, max>` property. `Num::max()` widens to `float|int|Number`. Its conditional return, `int`
  over an `iterable<int>`, still cannot express the range, which PHPStan derives from the literal
  `0` in the native's stub.
- **`var_export()` in `Internal\HashesValues::hashValue()`**, for a float. `Num::toStr()` throws
  on NAN and INF, so the replacement would be
  `Num::isFinite($v) ? Num::toStr($v) : var_export($v, true)`, which is longer than the native.
- **`array_pop()`, `key()`, `next()`, `reset()`, `serialize()` and `spl_object_id()`**, and the
  `var_export()` in `BiMap`'s conflict message. Either no equivalent exists, or the utils one is
  immutable (`Arr::pop()` returns an `[element, rest]` pair) where the call site mutates in place.
- **`MultiMap::flattenSnapshot()` keeps its nested `foreach`** rather than `Arr::flatMap()`, which
  does not type-check there. The reason is beside the loop.

## Adding a collection type

1. Create the class under `src/`, in the `Rak200\Collections` namespace.
2. Implement the PHP SPL interfaces that fit (`Iterator`, `Countable`, `ArrayAccess` where the keys
   are `int|string`).
3. Implement `Rak200\Caster\Contracts\ToArray`, as every collection does.
4. Declare its generics in docblocks (`@template T_Value`, `@template T_Key of int|string`).
5. Make its constructor `protected`, and give it the factories: `of()` inline and, for a
   single-value collection, the `ProvidesValueFactories` trait, or `ProvidesListBackedFactories`
   for one that wraps a `LinkedList`. Add it to `tests/ConstructorVisibilityTest.php` and, when
   its constructor takes a discriminator, to the `SPEC` table in
   `phpstan/CollectionTypeResolver.php`.
6. State the complexity of every public method in its docblock, and list the methods in the class
   description grouped by complexity.
7. Add a `docs/<class>.md` page and link it from the index table in
   [`docs/README.md`](docs/README.md).
