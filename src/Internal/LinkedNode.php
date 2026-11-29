<?php

declare(strict_types=1);

namespace Rak200\Collections\Internal;

use Rak200\Collections\LinkedList;

/**
 * Node in a {@see LinkedList}.
 *
 * @template T_Value
 *
 * @author rak200 <rak.ricardo@windowslive.com>
 */
final class LinkedNode
{
    /**
     * Node holding `$value` inside `$owner`, between `$prev` and `$next`.
     *
     * @param LinkedList<T_Value> $owner
     * @param T_Value             $value
     * @param null|self<T_Value>  $prev
     * @param null|self<T_Value>  $next
     */
    public function __construct(
        /** The list this node belongs to. */
        public readonly LinkedList $owner,
        /** The value this node holds. */
        public readonly mixed $value,
        /**
         * Previous node, or null at the head.
         *
         * @internal maintained by LinkedList; do not write directly
         */
        public ?self $prev = null,
        /**
         * Next node, or null at the tail.
         *
         * @internal maintained by LinkedList; do not write directly
         */
        public ?self $next = null,
    ) {}
}
