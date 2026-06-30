<?php

namespace App\Tests\Unit\Auth;

use App\Auth\AuthService;
use App\Auth\LoginService;
use App\Auth\RegisterService;
use App\Auth\User;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Doctrine\DBAL\Connection;

class TestAuth extends TestCase
{
    private $authService;
    private $loginService;
    private $registerService;
    private $entityManager;
    private $connection;

    protected function setUp(): void
    {
        $this->connection = $this->createMock(Connection::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->entityManager->method('getConnection')->willReturn($this->connection);
        $this->loginService = $this->createMock(LoginService::class);
        $this->registerService = $this->createMock(RegisterService::class);
        $this->authService = new AuthService($this->loginService, $this->registerService, $this->entityManager);
    }

    public function testLoginSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';
        $user = new User();
        $user->setUsername($username);
        $user->setPassword($password);

        $this->connection->method('executeQuery')->willReturn($user);
        $this->loginService->method('login')->willReturn($user);

        $result = $this->authService->login($username, $password);
        $this->assertEquals($user, $result);
        $this->assertTrue($result->isLoggedIn());
    }

    public function testLoginFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->connection->method('executeQuery')->willReturn(null);
        $this->loginService->method('login')->willReturn(null);

        $result = $this->authService->login($username, $password);
        $this->assertNull($result);
    }

    public function testRegisterSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';
        $email = 'test@example.com';

        $this->connection->method('executeQuery')->willReturn(null);
        $this->registerService->method('register')->willReturn(new User());

        $result = $this->authService->register($username, $password, $email);
        $this->assertInstanceOf(User::class, $result);
    }

    public function testRegisterFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';
        $email = 'test@example.com';

        $this->connection->method('executeQuery')->willReturn(null);
        $this->registerService->method('register')->willReturn(null);

        $result = $this->authService->register($username, $password, $email);
        $this->assertNull($result);
    }
}