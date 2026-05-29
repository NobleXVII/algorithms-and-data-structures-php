<?php

declare(strict_types=1);

namespace App\DoublyLinkedList;

class Node
{
    public function __construct(
        public ?Node $next = null,
        public ?Node $prev = null,
        public string $data,
    ) {
    }
}
