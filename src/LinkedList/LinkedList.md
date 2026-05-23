# Linked Lists.

## What is a Linked List?

A Linked List is a lineal and dynamic data structure in computer science. It mainly allows efficient insertion and deletion operations compared to Arrays. Like Arrays, it is also used to implement other data structures like the stack, queue and deque.

Contains items called Nodes with two important parts.
- Data: Yes, the data tha you want to store inside that Node.
- Next/Link (Reference/pointer): Connects node with another one.

The first node in a Linked List is called the HEAD Node or simply HEAD. Head is the entrance to Linked List there's no other to get inside. If Head is null, Linked List is empty.

## Comparing to Array.

| Topic | Array | Linked List |
| :--------: |--------|--------|
| Data Structure | Contiguous | Non-Contiguos |
| Memory Allocation | Typically allocated to the whole array | Typically allocated by one to individial elements |
| Access | Random | Sequential |

## Operations.

1.- Lenght Of LL (Linked List).
2.- Print LL.
3.- Search From Head.
4.- Search From Tail (In Reverse)
5.- Insert At Head
6.- Insert At tail
7.- Insert At Right side of Node value
8.- Delete Head.
9.- Remove Tail.
10.- Remove By a Node value.

## Next Linked Lists.

This is the most basic Linked List type, we could call it "Singly Linked List".
Also we have: Doubly Linked List and Circular Linked List.

## About this implementation.
In order to know the "behavior" behind Linked Lists and knowing the PHP's nature, I used the next value from a Node as a simple object reference from php (PHP does not supports pointers unfortunatelly). A Node is a simple php class as well.
