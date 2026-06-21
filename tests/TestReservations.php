<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ReservationsController;
use App\Repository\ReservationsRepository;
use App\Service\ReservationsService;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class TestReservations extends TestCase
{
    private $controller;
    private $repository;
    private $service;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->repository = $this->createMock(ReservationsRepository::class);
        $this->service = $this->createMock(ReservationsService::class);
        $this->controller = new ReservationsController($this->repository, $this->service);
    }

    public function testGetReservations()
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Reservation 1'],
                ['id' => 2, 'name' => 'Reservation 2'],
            ]);

        $response = $this->controller->getReservations();
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals([
            ['id' => 1, 'name' => 'Reservation 1'],
            ['id' => 2, 'name' => 'Reservation 2'],
        ], $response->getBody()->getContents());
    }

    public function testCreateReservation()
    {
        $data = ['name' => 'New Reservation'];
        $this->service->expects($this->once())
            ->method('create')
            ->with($data)
            ->willReturn(['id' => 3, 'name' => 'New Reservation']);

        $response = $this->controller->createReservation($data);
        $this->assertEquals(201, $response->getStatusCode());
        $this->assertEquals(['id' => 3, 'name' => 'New Reservation'], $response->getBody()->getContents());
    }

    public function testUpdateReservation()
    {
        $data = ['name' => 'Updated Reservation'];
        $this->service->expects($this->once())
            ->method('update')
            ->with(1, $data)
            ->willReturn(['id' => 1, 'name' => 'Updated Reservation']);

        $response = $this->controller->updateReservation(1, $data);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Updated Reservation'], $response->getBody()->getContents());
    }

    public function testDeleteReservation()
    {
        $this->service->expects($this->once())
            ->method('delete')
            ->with(1)
            ->willReturn(true);

        $response = $this->controller->deleteReservation(1);
        $this->assertEquals(204, $response->getStatusCode());
    }
}



// ReservationsController.php

namespace App\Controller;

use App\Repository\ReservationsRepository;
use App\Service\ReservationsService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class ReservationsController
{
    private $repository;
    private $service;

    public function __construct(ReservationsRepository $repository, ReservationsService $service)
    {
        $this->repository = $repository;
        $this->service = $service;
    }

    public function getReservations()
    {
        $reservations = $this->repository->findAll();
        return new JsonResponse($reservations);
    }

    public function createReservation(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $reservation = $this->service->create($data);
        return new JsonResponse($reservation, 201);
    }

    public function updateReservation(int $id, Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $reservation = $this->service->update($id, $data);
        return new JsonResponse($reservation);
    }

    public function deleteReservation(int $id)
    {
        $this->service->delete($id);
        return new Response('', 204);
    }
}



// ReservationsService.php

namespace App\Service;

use App\Entity\Reservations;

class ReservationsService
{
    public function create(array $data)
    {
        // Create a new reservation entity
        $reservation = new Reservations();
        $reservation->setName($data['name']);

        // Save the reservation to the database
        // (This is where you would use the PDO instance to save the reservation)

        return $reservation;
    }

    public function update(int $id, array $data)
    {
        // Find the reservation by ID
        $reservation = $this->find($id);

        // Update the reservation entity
        $reservation->setName($data['name']);

        // Save the updated reservation to the database
        // (This is where you would use the PDO instance to save the updated reservation)

        return $reservation;
    }

    public function delete(int $id)
    {
        // Find the reservation by ID
        $reservation = $this->find($id);

        // Delete the reservation from the database
        // (This is where you would use the PDO instance to delete the reservation)

        return true;
    }

    private function find(int $id)
    {
        // This is a placeholder for finding a reservation by ID
        // (This is where you would use the PDO instance to find the reservation)
    }
}