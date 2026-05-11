<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../config/Database.php';

class DatabaseTest extends TestCase
{
    public function testDatabaseConnection()
    {
        $pdo = getPDO();

        $this->assertInstanceOf(PDO::class, $pdo);
    }
}

?>