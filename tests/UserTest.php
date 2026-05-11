<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/Models/User.php';

class UserTest extends TestCase
{
    public function testFindByEmail()
    {
        $userModel = new User();

        $user = $userModel->findByEmail('alexandre.martin@email.fr');

        $this->assertIsArray($user);
        $this->assertEquals('alexandre.martin@email.fr', $user['email']);
    }
}

?>