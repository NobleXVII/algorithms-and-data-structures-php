<?php

declare(strict_types=1);

namespace App\LinkedList;

class Node
{
    public function __construct(
        public readonly string $data,
        public ?Node $next = null
    ) {
    }
}
