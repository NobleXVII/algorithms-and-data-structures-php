<?php

declare(strict_types=1);

namespace App\DoublyLinkedList;

class DoublyLinkedList
{
    public ?Node $head = null;
    public ?Node $tail = null;

    public function checkEmptyList(): void
    {
        if ($this->isListEmpty()) {
            echo "Doubly linked list is empty" . PHP_EOL;
        }
    }

    public function isListEmpty(): bool
    {
        return $this->head === null && $this->tail === null;
    }

    public function insertToEnd(string $value): self
    {
        $newNode = new Node(data: $value);

        if ($this->isListEmpty()) {
            $this->head = $newNode;
            $this->tail = $newNode;

            return $this;
        }

        if ($this->head === $this->tail) {
            $this->head->next = $newNode;
            $newNode->prev = $this->head;
            $this->tail = $newNode;

            return $this;
        }

        $currentNode = $this->head;
        while($currentNode !== null) {
            if ($currentNode->next === null) {
                $currentNode->next = $newNode;
                $this->tail = $newNode;

                break;
            }

            $currentNode = $currentNode->next;
        }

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

        return $this;
    }
}
