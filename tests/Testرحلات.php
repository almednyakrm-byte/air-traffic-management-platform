<?php

namespace App\Tests\Controller;

use App\Controller\رحلاتController;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Testرحلات extends TestCase
{
    private $controller;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->controller = new رحلاتController($this->pdo);
    }

    public function testGetAll(): void
    {
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM رحلات')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request();
        $response = $this->controller->getAll($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testGetById(): void
    {
        $id = 1;
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM رحلات WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['id' => $id])
            ->willReturn(true);

        $request = new Request();
        $response = $this->controller->getById($request, $id);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testCreate(): void
    {
        $data = ['name' => 'Test رحلة'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO رحلات (name) VALUES (:name)')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with($data)
            ->willReturn(true);

        $request = new Request([], [], ['name' => 'Test رحلة']);
        $response = $this->controller->create($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testUpdate(): void
    {
        $id = 1;
        $data = ['name' => 'Test رحلة'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE رحلات SET name = :name WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with($data + ['id' => $id])
            ->willReturn(true);

        $request = new Request([], [], $data);
        $response = $this->controller->update($request, $id);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDelete(): void
    {
        $id = 1;
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM رحلات WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['id' => $id])
            ->willReturn(true);

        $request = new Request();
        $response = $this->controller->delete($request, $id);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }
}