<?php

declare(strict_types=1);

namespace Rak200\Collections\Internal;

use InvalidArgumentException;
use Rak200\Collections\LinkedList;

/**
 * Pseudo-type static factories for the collections that wrap a {@see LinkedList}, `Queue` and
 * `Deque`, whose constructor takes the list itself rather than a type discriminator.
 *
 * Each factory builds the list through the `LinkedList` factory of the same name. The element
 * type then reaches the wrapper statically, from that factory's literal `@return`, and the
 * wrapper never handles a discriminator. That is what lets `LinkedList` keep its constructor
 * `protected`: nothing outside the class needs to call it.
 *
 * The class-string factory `of()` is declared inline in each class, for the reason
 * {@see ProvidesValueFactories} gives.
 *
 * @internal used by Queue and Deque; not a public contract
 *
 * @author rak200 <rak.ricardo@windowslive.com>
 */
trait ProvidesListBackedFactories
{
    /**
     * Untyped collection (no runtime type enforcement).
     *
     * @param iterable<array-key, mixed> $items
     *
     * @return self<mixed>
     */
    public static function any(iterable $items = []): self
    {
        return new self(LinkedList::any($items));
    }

    /**
     * Collection of any objects (`'object'` discriminator).
     *
     * @param iterable<array-key, object> $items
     *
     * @return self<object>
     *
     * @throws InvalidArgumentException when any item is not an object
     */
    public static function ofObject(iterable $items = []): self
    {
        return new self(LinkedList::ofObject($items));
    }

    /**
     * Collection of ints (`'int'` discriminator).
     *
     * @param iterable<array-key, mixed> $items
     *
     * @return self<int>
     *
     * @throws InvalidArgumentException when any item is not an int
     */
    public static function ofInt(iterable $items = []): self
    {
        return new self(LinkedList::ofInt($items));
    }

    /**
     * Collection of strings (`'string'` discriminator).
     *
     * @param iterable<array-key, mixed> $items
     *
     * @return self<string>
     *
     * @throws InvalidArgumentException when any item is not a string
     */
    public static function ofString(iterable $items = []): self
    {
        return new self(LinkedList::ofString($items));
    }

    /**
     * Collection of bools (`'bool'` discriminator).
     *
     * @param iterable<array-key, mixed> $items
     *
     * @return self<bool>
     *
     * @throws InvalidArgumentException when any item is not a bool
     */
    public static function ofBool(iterable $items = []): self
    {
        return new self(LinkedList::ofBool($items));
    }

    /**
     * Collection of floats (`'float'` discriminator).
     *
     * @param iterable<array-key, mixed> $items
     *
     * @return self<float>
     *
     * @throws InvalidArgumentException when any item is not a float
     */
    public static function ofFloat(iterable $items = []): self
    {
        return new self(LinkedList::ofFloat($items));
    }

    /**
     * Collection of callables (`'callable'` discriminator).
     *
     * @param iterable<array-key, mixed> $items
     *
     * @return self<callable>
     *
     * @throws InvalidArgumentException when any item is not callable
     */
    public static function ofCallable(iterable $items = []): self
    {
        return new self(LinkedList::ofCallable($items));
    }
}
