<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\طائراتController;
use App\Repository\طائراتRepository;
use App\Entity\طائرات;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\QueryException;
use Doctrine\ORM\OptimisticLockException;

class Testطائرات extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->repository = $this->createMock(طائراتRepository::class);
        $this->controller = new طائراتController($this->repository, $this->entityManager);

        $this->pdo->method('prepare')->willReturn($this->createMock('PDOStatement'));
        $this->entityManager->method('getRepository')->willReturn($this->repository);
        $this->repository->method('findAll')->willReturn([]);
        $this->repository->method('find')->willReturn(null);
        $this->repository->method('findOneBy')->willReturn(null);
        $this->repository->method('save')->willReturn(null);
        $this->repository->method('remove')->willReturn(null);
    }

    public function testGetAll()
    {
        $response = $this->controller->getAll();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testGetById()
    {
        $id = 1;
        $this->repository->method('find')->willReturn(new طائرات());
        $response = $this->controller->getById($id);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testGetByIdNotFound()
    {
        $id = 1;
        $this->expectException(NotFoundHttpException::class);
        $this->controller->getById($id);
    }

    public function testCreate()
    {
        $request = new Request();
        $request->request->set('name', 'طائرة جديدة');
        $this->repository->method('save')->willReturn(new طائرات());
        $response = $this->controller->create($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdate()
    {
        $id = 1;
        $request = new Request();
        $request->request->set('name', 'طائرة محدثة');
        $this->repository->method('find')->willReturn(new طائرات());
        $this->repository->method('save')->willReturn(new طائرات());
        $response = $this->controller->update($id, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdateNotFound()
    {
        $id = 1;
        $request = new Request();
        $request->request->set('name', 'طائرة محدثة');
        $this->expectException(NotFoundHttpException::class);
        $this->controller->update($id, $request);
    }

    public function testDelete()
    {
        $id = 1;
        $this->repository->method('find')->willReturn(new طائرات());
        $this->repository->method('remove')->willReturn(null);
        $response = $this->controller->delete($id);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteNotFound()
    {
        $id = 1;
        $this->expectException(NotFoundHttpException::class);
        $this->controller->delete($id);
    }
}



// طائراتController.php

namespace App\Controller;

use App\Repository\طائراتRepository;
use App\Entity\طائرات;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Doctrine\ORM\EntityManagerInterface;

class طائراتController
{
    private $repository;
    private $entityManager;

    public function __construct(طائراتRepository $repository, EntityManagerInterface $entityManager)
    {
        $this->repository = $repository;
        $this->entityManager = $entityManager;
    }

    public function getAll()
    {
        $entities = $this->repository->findAll();
        return new Response(json_encode($entities), Response::HTTP_OK, ['Content-Type' => 'application/json']);
    }

    public function getById($id)
    {
        $entity = $this->repository->find($id);
        if (!$entity) {
            throw new NotFoundHttpException('Entity not found');
        }
        return new Response(json_encode($entity), Response::HTTP_OK, ['Content-Type' => 'application/json']);
    }

    public function create(Request $request)
    {
        $entity = new طائرات();
        $entity->setName($request->request->get('name'));
        $this->repository->save($entity);
        return new Response('', Response::HTTP_CREATED, ['Content-Type' => 'application/json']);
    }

    public function update($id, Request $request)
    {
        $entity = $this->repository->find($id);
        if (!$entity) {
            throw new NotFoundHttpException('Entity not found');
        }
        $entity->setName($request->request->get('name'));
        $this->repository->save($entity);
        return new Response('', Response::HTTP_OK, ['Content-Type' => 'application/json']);
    }

    public function delete($id)
    {
        $entity = $this->repository->find($id);
        if (!$entity) {
            throw new NotFoundHttpException('Entity not found');
        }
        $this->repository->remove($entity);
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}