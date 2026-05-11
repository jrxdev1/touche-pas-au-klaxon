<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/Models/Trajet.php';

class TrajetTest extends TestCase
{
    public function testGetTrajetsDisponiblesReturnsArray()
    {
        $trajetModel = new Trajet();

        $trajets = $trajetModel->getTrajetsDisponibles();

        $this->assertIsArray($trajets);
    }
}

?>