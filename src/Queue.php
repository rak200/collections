<?php

declare(strict_types=1);

namespace Rak200\Collections;

use Countable;
use InvalidArgumentException;
use Iterator;
use Rak200\Caster\Contracts\ToArray;
use Rak200\Collections\Internal\ProvidesListBackedFactories;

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
    use ProvidesListBackedFactories;

    /**
     * Queue over `$list`, whose head is the front. The list carries the element type, so the
     * queue's is the list's, statically and at run time.
     *
     * The factories build the list through the `LinkedList` factory of the same name and hand
     * it over unshared. A subclass that passes its own list to `parent::__construct()` should
     * do the same, since every change to the list is a change to the queue.
     *
     * @param LinkedList<T_Value> $list
     */
    protected function __construct(private LinkedList $list) {}

    /**
     * Typed factory for class instances: `Queue::of(Foo::class)` is `Queue<Foo>` in both
     * PHPStan and IDE analysis.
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
        return new self(LinkedList::of($class, $items));
    }

    /**
     * Get the configured type of this queue. Complexity: O(1).
     *
     * @return class-string<T_Value>|string
     */
    public function getType(): string
    {
        return $this->list->getType();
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
