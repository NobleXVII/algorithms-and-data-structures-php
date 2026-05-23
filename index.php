<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\LinkedList\LinkedList;

$namesList = new LinkedList();
$namesList->addToEnd("Daniel");
$namesList->addToEnd("Michael");
$namesList->addToEnd("Peter");
$namesList->addToEnd("Alondra");
$namesList->addToEnd("Teddy");
$namesList->readList();
$namesList->searchByValue(value: "Daniel");
$namesList->searchByPosition(position: 2);
$namesList->listLength();
$namesList->serachByPositionEnd(position: 3);
$namesList->middle();
$namesList->reverse();
$namesList->readListV2();