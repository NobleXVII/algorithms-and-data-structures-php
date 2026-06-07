<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\LinkedList\LinkedList;

$namesList = new LinkedList();
$namesList->insertAtEnd("Daniel");
$namesList->insertAtEnd("Michael");
$namesList->insertAtEnd("Peter");
$namesList->insertAtEnd("Alondra");
$namesList->insertAtEnd("Teddy");
$namesList->traverseList();
$namesList->searchByValue(value: "Daniel");
$namesList->searchByPosition(position: 2);
$namesList->listLength();
$namesList->serachByPositionEnd(position: 3);
$namesList->searchMiddle();
$namesList->reverse();
$namesList->traverseListV2();