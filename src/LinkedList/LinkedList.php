<?php

declare(strict_types=1);

namespace App\LinkedList;

class LinkedList
{
    public ?Node $head = null;


    // ##################### [ UTILITIES ] ##################### //

    /**
     * Checks if the list is empty.
     * @return bool
     */
    public function isListEmpty(): bool
    {
        return $this->head === null;
    }

    /**
     * Checks if the list is empty.
     * @return void
     */
    public function checkEmptyHead(): void
    {
        if ($this->isListEmpty()) {
            echo 'The list is empty.' . PHP_EOL;
            throw new \UnderflowException('Cannot remove elements from an empty list.');
        }
    }

    /**
     * Returns (and prints) the length of the list.
     * Using 1-based indexing.
     * @return int
     */
    public function listLength(): int
    {
        $this->checkEmptyHead();
        $currentNode = $this->head;
        $length = 1;
        while ($currentNode->next !== null) {
            $currentNode = $currentNode->next;
            $length++;
        }

        echo sprintf('The list length is %s.', $length) . PHP_EOL;
        return $length;
    }

    // ##################### [ END UTILITIES ] ##################### //

    // ##################### [ TRAVERSALS ] ##################### //

        /**
     * Reverses the Linked List.
     * @return void
     */
    public function reverse(): void
    {
        $this->checkEmptyHead();

        $curr = $this->head;
        $prev = null;
        $next = null;

        while ($curr !== null) {
            $next = $curr->next;
            $curr->next = $prev;

            $prev = $curr;
            $curr = $next;
        }

        $this->head = $prev;
    }

        /**
     * Reads the list and prints the data of each node.
     * @return void
     */
    public function traverseList(): void
    {
        $this->checkEmptyHead();

        echo '>>>' . PHP_EOL;

        $currentNode = $this->head;
        while ($currentNode !== null) {
            echo $currentNode->data . PHP_EOL;
            $currentNode = $currentNode->next;
        }

        echo '<<<' . PHP_EOL;
    }

    /**
     * Reads the list and prints the data of each node in a horizontal way.
     * @return void
     */
    public function traverseListV2(): void
    {
        $this->checkEmptyHead();

        echo '[List]: ';
        $currentNode = $this->head;
        while ($currentNode !== null) {
            echo $currentNode->data . ' -> ';
            $currentNode = $currentNode->next;
        }

        echo ' NULL.' . PHP_EOL;
    }

    // ##################### [ END TRAVERSALS ] ##################### //

    // ##################### [ INSERTIONS ] ##################### //

    /**
     * Adds a new node to the end (Tail) of the list.
     * @param string $value The value to add.
     * @return self
     */
    public function insertAtEnd(string $value): self
    {
        $newNode = new Node(data: $value);

        if ($this->isListEmpty()) {
            $this->head = $newNode;
        } else {
            $currentNode = $this->head;
            while ($currentNode->next !== null) {
                $currentNode = $currentNode->next;
            }

            $currentNode->next = $newNode;
        }

        return $this;
    }

    /**
     * Adds a new node to the start (Head) of the list.
     * Current Head becomes the second node.
     * @param string $value The value to add.
     * @return self
     */
    public function insertAtStart(string $value): self
    {
        $newNode = new Node(data: $value);
        $newNode->next = $this->head;
        $this->head = $newNode;

        return $this;
    }

    /**
     * Adds a new node to the right of a target node.
     * @param string $target The value of the target node.
     * @param string $value The value to add.
     * @return void
     */
    public function insertAtRightOfValue(string $target, string $value): void
    {
        $this->checkEmptyHead();

        $currentNode = $this->head;
        while ($currentNode !== null) {
            if ($currentNode->data === $target) {
                $newNode = new Node(data: $value);
                $newNode->next = $currentNode->next;
                $currentNode->next = $newNode;

                echo sprintf('Added %s value to the right of Node with %s data.', $value, $target) . PHP_EOL;
                return;
            }

            $currentNode = $currentNode->next;
        }

        echo sprintf('The target %s cannot be found inside List.', $target) . PHP_EOL;
    }

    // ##################### [ END INSERTIONS ] ##################### //

    // ##################### [ REMOVALS ] ##################### //

    /**
     * Removes the first node (Head) from the list.
     * @return void
     */
    public function removeFirst(): void
    {
        $this->checkEmptyHead();
        $this->head = $this->head->next;
    }

    /**
     * Removes the last node (Tail) from the list.
     * @return void
     */
    public function removeLast(): void
    {
        $this->checkEmptyHead();

        if ($this->head->next === null) {
            $this->head = null;
            return;
        }

        $currentNode = $this->head;
        while ($currentNode->next->next !== null) {
            $currentNode = $currentNode->next;
        }

        $currentNode->next = null;
    }

    /**
     * Removes a Node by its value (find and remove).
     * @param string $target The value to remove.
     * @return void
     */
    public function removeByValue(string $target): void
    {
        $this->checkEmptyHead();

        if ($this->head->data === $target) {
            $this->removeFirst();
            echo sprintf('The %s target were deleted.', $target) . PHP_EOL;
            return;
        }

        $currentNode = $this->head;

        while ($currentNode->next !== null) {
            if ($currentNode->next->data === $target) {
                $currentNode->next = $currentNode->next->next;

                echo sprintf('The %s target were deleted.', $target) . PHP_EOL;
                return;
            }

            $currentNode = $currentNode->next;
        }

        echo sprintf('Cannot find %s target to delete.', $target) . PHP_EOL;
    }

    // ##################### [ END REMOVALS ] ##################### //

    // ##################### [ SEARCHES ] ##################### //

    /**
     * Searchs a Node by its value.
     *
     * @param string $value The value to search for.
     * @return void
     */
    public function searchByValue(string $value): void
    {
        $this->checkEmptyHead();

        $currentNode = $this->head;
        while ($currentNode !== null) {
            if ($currentNode->data === $value) {
                echo sprintf('The %s value were found!.', $value) . PHP_EOL;
                return;
            }

            $currentNode = $currentNode->next;
        }

        echo sprintf('The %s value were NOT found!.', $value) . PHP_EOL;
    }

    /**
     * Searchs a Node by its position.
     * Using 1-based indexing.
     *
     * @param int $position The position of the value to search for.
     * @return void
     */
    public function searchByPosition(int $position): void
    {
        $this->checkEmptyHead();
        $currentPosition = 1;
        $currentNode = $this->head;
        while ($currentNode !== null) {
            if ($currentPosition === $position) {
                echo sprintf('The value at position %s was found!. The value is %s.', $position, $currentNode->data) . PHP_EOL;
                return;
            }

            $currentPosition++;
            $currentNode = $currentNode->next;
        }

        echo sprintf('The position %s was not found!.', $position) . PHP_EOL;
    }


    /**
     * I used the Two Pointers Technique to resolve this Linked List's operation.
     * We thrown one first pointer called fast for number of positions given.
     * After that, both pointers will be moving on. The fast pointer eventually and firstly gets
     * a null value for be thrown first, and when it will be null, the current position
     * where slow pointer is, is the target position.
     *
     * See this example of Linked list about 5 elements: 'A' -> 'B' -> 'C' -> 'D' -> 'E'.
     * And we want to retrieve data from 2nd postion reversed.
     *
     * Head is not null and $position is not lower than 1.
     *
     * $fast = 'A' and $slow = 'B' (I'm using their values only for visual reference).
     *
     * For loop will do two iterations, because between 0 and 2 has two positions, zero and one.
     * This meaning that $fast is now holding Node with 'C' value.
     *
     * While asks if $fast is equals to null, no so enter to while loop and do the statements to move pointers.
     * By this first one iteration:
     * $slow = 'B' and $fast = 'D'.
     * Fast pointer is still not null so, next iteration:
     * $slow = 'C' and $fast = 'E'.
     * Fast is not null again so, next iteration:
     * $slow = 'D' and $fast = NULL.
     * Fast is now null, won't enter in cycle again and move to the last statements to print and return 'D' as data.
     *
     * That's like a mirror, moving positions first as "normal" way, meanwhile another stands and waiting. And after that,
     * both pointers will moving on till fast smash with NULL and slow in the requested position. Slow keeps safe distance (window) from fast.
     * There are 'n' positive positions from slow to last; but there are the same 'n' negative positions from fast to slow.
     *
     * @param int $position
     * @return string|null
     */
    public function serachByPositionEnd(int $position): ?string
    {
        $this->checkEmptyHead();

        if ($position < 1) {
            return null;
        }

        $fast = $this->head;
        $slow = $this->head;

        for ($i = 0; $i < $position; $i++) {
            if ($fast === null) {
                echo sprintf('Linked List is too short to find %d position reversely', $position);
                return null;
            }
            $fast = $fast->next;
        }

        while ($fast != null) {
            $slow = $slow->next;
            $fast = $fast->next;
        }

        echo sprintf('Reversed position %d has a value of: %s.', $position, $slow->data) . PHP_EOL;
        return $slow->data;
    }

    public function searchMiddle(): ?string
    {
        $this->checkEmptyHead();
        $fast = $this->head;
        $slow = $this->head;

        while ($fast !== null && $fast->next !== null) {
            $slow = $slow->next;
            $fast = $fast->next->next;
        }

        echo sprintf('The middle Node has value of: %s.', $slow->data) . PHP_EOL;
        return $slow->data;
    }

    // ##################### [ END SEARCHES ] ##################### //
}
