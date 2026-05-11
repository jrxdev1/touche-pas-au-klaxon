<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/Models/Agence.php';

class AgenceTest extends TestCase
{
    public function testGetAllReturnsArray()
    {
        $agenceModel = new Agence();

        $result = $agenceModel->getAll();

        $this->assertIsArray($result);
    }
}

?>