<?php

namespace App\Tests\Controller;

use App\Controller\موظفونController;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use PDO;

class Testموظفون extends TestCase
{
    private $controller;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->controller = new موظفونController($this->pdo);
    }

    public function testGetAll()
    {
        $expectedResponse = ['data' => []];
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM موظفون')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->getAll();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetById()
    {
        $id = 1;
        $expectedResponse = ['data' => []];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM موظفون WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('bindParam')
            ->with(':id', $id);

        $response = $this->controller->getById($id);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreate()
    {
        $data = ['name' => 'John Doe', 'email' => 'john@example.com'];
        $expectedResponse = ['message' => 'Employee created successfully'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO موظفون (name, email) VALUES (:name, :email)')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('bindParam')
            ->with(':name', $data['name']);
        $this->pdo->expects($this->once())
            ->method('bindParam')
            ->with(':email', $data['email']);

        $response = $this->controller->create($data);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdate()
    {
        $id = 1;
        $data = ['name' => 'John Doe', 'email' => 'john@example.com'];
        $expectedResponse = ['message' => 'Employee updated successfully'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE موظفون SET name = :name, email = :email WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('bindParam')
            ->with(':name', $data['name']);
        $this->pdo->expects($this->once())
            ->method('bindParam')
            ->with(':email', $data['email']);
        $this->pdo->expects($this->once())
            ->method('bindParam')
            ->with(':id', $id);

        $response = $this->controller->update($id, $data);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDelete()
    {
        $id = 1;
        $expectedResponse = ['message' => 'Employee deleted successfully'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM موظفون WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('bindParam')
            ->with(':id', $id);

        $response = $this->controller->delete($id);
        $this->assertEquals($expectedResponse, $response);
    }
}