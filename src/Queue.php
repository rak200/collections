<?php

declare(strict_types=1);

namespace Rak200\Collections;

use Countable;
use InvalidArgumentException;
use Iterator;
use Rak200\Caster\Contracts\ToArray;
use Rak200\Collections\Internal\ProvidesValueFactories;

/**
 * FIFO queue backed by a {@see LinkedList}.
 *
 * Common cases: background job queues, BFS frontiers, producer / consumer
 * buffers, request pipelines — anywhere "first in, first out" is the rule.
 *
 * Complexity:
 * - O(1): enqueue / dequeue / peek / getType / count / isEmpty / clear / iteration
 * - O(n): toArray
 *
 * @template T_Value
 *
 * @implements Iterator<int, T_Value>
 *
 * @author rak200 <rak.ricardo@windowslive.com>
 */
class Queue implements Iterator, Countable, ToArray
{
    use ProvidesValueFactories;

    /** @var LinkedList<T_Value> */
    private LinkedList $list;

    /**
     * Queue enforcing `$type` on its items, enqueuing `$items` in order.
     *
     * @deprecated soft-deprecated in 0.5.0 — prefer the static factories ({@see self::of()}, {@see self::ofInt()}, {@see self::any()}, …). Stays public alongside the {@see LinkedList} constructor, which this queue calls internally; the `LinkedList`, `Queue` and `Deque` constructors become protected together in a later minor release (rak200/collections#4).
     *
     * @param string            $type  class name or built-in pseudo-type to enforce on items, or `'mixed'` to skip
     * @param iterable<T_Value> $items initial items enqueued in order
     *
     * @throws InvalidArgumentException when any item does not satisfy $type
     */
    public function __construct(private string $type = 'mixed', iterable $items = [])
    {
        $this->list = new LinkedList($type);
        foreach ($items as $item) {
            $this->enqueue($item);
        }
    }

    /**
     * Typed factory for class instances. Unlike the constructor, the item
     * type is inferred statically: `Queue::of(Foo::class)` is `Queue<Foo>`
     * in both PHPStan and IDE analysis.
     *
     * @template T of object
     *
     * @param class-string<T> $class class to enforce on items
     * @param iterable<T>     $items initial items enqueued in order
     *
     * @return self<T>
     *
     * @throws InvalidArgumentException when any item does not satisfy $class
     */
    public static function of(string $class, iterable $items = []): self
    {
        return new self($class, $items);
    }

    /**
     * Get the configured type of this queue. Complexity: O(1).
     *
     * @return class-string<T_Value>|string
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * Append at the tail. Complexity: O(1).
     *
     * @param T_Value $item
     *
     * @throws InvalidArgumentException
     */
    public function enqueue(mixed $item): void
    {
        $this->list->push($item);
    }

    /**
     * Remove and return the head, or null if empty. Complexity: O(1).
     *
     * @return null|T_Value
     */
    public function dequeue(): mixed
    {
        return $this->list->shift();
    }

    /**
     * Return the head without removing it, or null if empty. Complexity: O(1).
     *
     * @return null|T_Value
     */
    public function peek(): mixed
    {
        return $this->list->head()?->value;
    }

    /** Number of items currently in the queue. Complexity: O(1). */
    public function count(): int
    {
        return $this->list->count();
    }

    /** Whether the queue holds no items. Complexity: O(1). */
    public function isEmpty(): bool
    {
        return $this->list->isEmpty();
    }

    /** Discard all items. Complexity: O(1). */
    public function clear(): void
    {
        $this->list->clear();
    }

    /**
     * Item at the current iteration cursor, or null past the end. Complexity: O(1).
     *
     * @return null|T_Value
     */
    public function current(): mixed
    {
        return $this->list->current();
    }

    /** Zero-based offset from the head of the queue. Complexity: O(1). */
    public function key(): int
    {
        return $this->list->key();
    }

    /** Advance the iteration cursor one step toward the tail. Complexity: O(1). */
    public function next(): void
    {
        $this->list->next();
    }

    /** Reset the iteration cursor to the head of the queue. Complexity: O(1). */
    public function rewind(): void
    {
        $this->list->rewind();
    }

    /** Whether the iteration cursor still points at a valid item. Complexity: O(1). */
    public function valid(): bool
    {
        return $this->list->valid();
    }

    /**
     * Items from head to tail. Complexity: O(n).
     *
     * @return T_Value[]
     */
    public function toArray(): array
    {
        return $this->list->toArray();
    }
}
