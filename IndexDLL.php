<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\DoublyLinkedList\DoublyLinkedList;

$dll = new DoublyLinkedList();
$dll->insertToEnd("Pedro")->insertToEnd("Alondra")->insertToEnd("Teddy")->insertToEnd("Michael")->insertToEnd("Daniel");
$dll->readList();
$dll->insertToEnd("Jessica")->insertToEnd("Sofia")->insertToEnd("Mia")->insertToEnd("Valentina")->insertToEnd("Camila");
$dll->readList();