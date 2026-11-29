<?php

declare(strict_types=1);

namespace Rak200\Collections\Tests;

use Closure;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Rak200\Collections\BiMap;
use Rak200\Collections\CircularBuffer;
use Rak200\Collections\Deque;
use Rak200\Collections\LinkedList;
use Rak200\Collections\Map;
use Rak200\Collections\MultiMap;
use Rak200\Collections\MultiSet;
use Rak200\Collections\ObjectMap;
use Rak200\Collections\OrderedSet;
use Rak200\Collections\PriorityQueue;
use Rak200\Collections\Queue;
use Rak200\Collections\Set;
use Rak200\Collections\Stack;
use Rak200\Collections\Vector;

/**
 * Every collection's constructor is `protected` rather than `private` — see
 * ARCHITECTURE.md, "Construction goes through factories". Protected (not
 * private) is load-bearing: it is what lets a consumer subclass a collection
 * and still call `parent::__construct()`, which `private` would break.
 *
 * Each case below actually instantiates an anonymous subclass that calls
 * `parent::__construct()` — a pure Reflection visibility check does not
 * execute the constructor line, so it never gets selected by Infection's
 * coverage-based test filter and the mutant escapes. Calling through a real
 * subclass exercises the line for real: it works when the constructor is
 * `protected` and raises `Error: Call to private method` when it is not.
 *
 * For the same reason the class names every collection it subclasses as a
 * coverage target: coverage is counted only against declared targets, so a
 * class missing from the list is a constructor this test is never run against.
 *
 * @internal
 */
#[CoversClass(BiMap::class)]
#[CoversClass(CircularBuffer::class)]
#[CoversClass(Deque::class)]
#[CoversClass(LinkedList::class)]
#[CoversClass(Map::class)]
#[CoversClass(MultiMap::class)]
#[CoversClass(MultiSet::class)]
#[CoversClass(ObjectMap::class)]
#[CoversClass(OrderedSet::class)]
#[CoversClass(PriorityQueue::class)]
#[CoversClass(Queue::class)]
#[CoversClass(Set::class)]
#[CoversClass(Stack::class)]
#[CoversClass(Vector::class)]
final class ConstructorVisibilityTest extends TestCase
{
    public function testBiMapConstructorIsCallableFromSubclass(): void
    {
        $m = new class extends BiMap {
            public function __construct()
            {
                parent::__construct();
            }
        };
        self::assertInstanceOf(BiMap::class, $m);
    }

    public function testCircularBufferConstructorIsCallableFromSubclass(): void
    {
        $b = new class extends CircularBuffer {
            public function __construct()
            {
                parent::__construct(1);
            }
        };
        self::assertInstanceOf(CircularBuffer::class, $b);
    }

    public function testDequeConstructorIsCallableFromSubclass(): void
    {
        $d = new class extends Deque {
            public function __construct()
            {
                parent::__construct(LinkedList::any());
            }
        };
        self::assertInstanceOf(Deque::class, $d);
    }

    public function testLinkedListConstructorIsCallableFromSubclass(): void
    {
        $l = new class extends LinkedList {
            public function __construct()
            {
                parent::__construct();
            }
        };
        self::assertInstanceOf(LinkedList::class, $l);
    }

    public function testMapConstructorIsCallableFromSubclass(): void
    {
        $m = new class extends Map {
            public function __construct()
            {
                parent::__construct();
            }
        };
        self::assertInstanceOf(Map::class, $m);
    }

    public function testMultiMapConstructorIsCallableFromSubclass(): void
    {
        $m = new class extends MultiMap {
            public function __construct()
            {
                parent::__construct();
            }
        };
        self::assertInstanceOf(MultiMap::class, $m);
    }

    public function testMultiSetConstructorIsCallableFromSubclass(): void
    {
        $b = new class extends MultiSet {
            public function __construct()
            {
                parent::__construct();
            }
        };
        self::assertInstanceOf(MultiSet::class, $b);
    }

    public function testObjectMapConstructorIsCallableFromSubclass(): void
    {
        $m = new class extends ObjectMap {
            public function __construct()
            {
                parent::__construct();
            }
        };
        self::assertInstanceOf(ObjectMap::class, $m);
    }

    public function testOrderedSetConstructorIsCallableFromSubclass(): void
    {
        $s = new class('mixed', [], null) extends OrderedSet {
            public function __construct(string $type = 'mixed', iterable $items = [], ?Closure $comparator = null)
            {
                parent::__construct($type, $items, $comparator);
            }
        };
        self::assertInstanceOf(OrderedSet::class, $s);
    }

    public function testPriorityQueueConstructorIsCallableFromSubclass(): void
    {
        $pq = new class extends PriorityQueue {
            public function __construct()
            {
                parent::__construct();
            }
        };
        self::assertInstanceOf(PriorityQueue::class, $pq);
    }

    public function testQueueConstructorIsCallableFromSubclass(): void
    {
        $q = new class extends Queue {
            public function __construct()
            {
                parent::__construct(LinkedList::any());
            }
        };
        self::assertInstanceOf(Queue::class, $q);
    }

    public function testSetConstructorIsCallableFromSubclass(): void
    {
        $s = new class('mixed', []) extends Set {
            public function __construct(string $type = 'mixed', iterable $items = [])
            {
                parent::__construct($type, $items);
            }
        };
        self::assertInstanceOf(Set::class, $s);
    }

    public function testStackConstructorIsCallableFromSubclass(): void
    {
        $s = new class extends Stack {
            public function __construct()
            {
                parent::__construct();
            }
        };
        self::assertInstanceOf(Stack::class, $s);
    }

    public function testVectorConstructorIsCallableFromSubclass(): void
    {
        $v = new class extends Vector {
            public function __construct()
            {
                parent::__construct();
            }
        };
        self::assertInstanceOf(Vector::class, $v);
    }
}
