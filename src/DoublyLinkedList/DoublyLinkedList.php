<?php

declare(strict_types=1);

namespace App\DoublyLinkedList;

class DoublyLinkedList
{
    public ?Node $head = null;
    public ?Node $tail = null;

    public function isListEmpty(): bool
    {
        return $this->head === null && $this->tail === null;
    }

    public function checkEmptyList(): void
    {
        if ($this->isListEmpty()) {
            echo "Doubly linked list is empty" . PHP_EOL;
        }
    }

    public function insertToEnd(string $value): self
    {
        $newNode = new Node(data: $value);
        if ($this->isListEmpty()) {
            $this->head = $newNode;
            $this->tail = $newNode;

            return $this;
        }

        $this->tail->next = $newNode;
        $newNode->prev = $this->tail;
        $this->tail = $newNode;

        return $this;
    }

    public function insertToStart(string $value): self
    {
        $newNode = new Node(data: $value);
        if ($this->isListEmpty()) {
            $this->head = $newNode;
            $this->tail = $newNode;

            return $this;
        }

        $this->head->prev = $newNode;
        $newNode->next = $this->head;
        $this->head = $newNode;

        return $this;
    }

    public function readList(): self
    {
        $this->checkEmptyList();

        $currentNode = $this->head;

        echo "List: NULL <-> ";

        while ($currentNode !== null) {
            echo $currentNode->data . " <-> ";

            $currentNode = $currentNode->next;
        }

        echo "NULL" . PHP_EOL;

        echo "HEAD is: " . $this->head->data . ". TAIL is: " . $this->tail->data . "." . PHP_EOL;

        return $this;
    }
}
