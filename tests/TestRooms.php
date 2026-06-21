<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\RoomsController;
use App\Repository\RoomsRepository;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class TestRooms extends TestCase
{
    private $roomsController;
    private $roomsRepository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->roomsRepository = $this->createMock(RoomsRepository::class);
        $this->roomsController = new RoomsController($this->roomsRepository);
    }

    public function testGetRooms()
    {
        $expectedRooms = [
            ['id' => 1, 'name' => 'Room 1'],
            ['id' => 2, 'name' => 'Room 2'],
        ];

        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM rooms')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->roomsRepository->expects($this->once())
            ->method('getRooms')
            ->willReturn($expectedRooms);

        $response = $this->roomsController->getRooms();
        $this->assertEquals($expectedRooms, $response);
    }

    public function testCreateRoom()
    {
        $roomData = ['name' => 'New Room'];
        $expectedRoom = ['id' => 3, 'name' => 'New Room'];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO rooms (name) VALUES (:name)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->roomsRepository->expects($this->once())
            ->method('createRoom')
            ->with($roomData)
            ->willReturn($expectedRoom);

        $response = $this->roomsController->createRoom($roomData);
        $this->assertEquals($expectedRoom, $response);
    }

    public function testUpdateRoom()
    {
        $roomId = 1;
        $roomData = ['name' => 'Updated Room'];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE rooms SET name = :name WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->roomsRepository->expects($this->once())
            ->method('updateRoom')
            ->with($roomId, $roomData)
            ->willReturn(true);

        $response = $this->roomsController->updateRoom($roomId, $roomData);
        $this->assertTrue($response);
    }

    public function testDeleteRoom()
    {
        $roomId = 1;

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM rooms WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->roomsRepository->expects($this->once())
            ->method('deleteRoom')
            ->with($roomId)
            ->willReturn(true);

        $response = $this->roomsController->deleteRoom($roomId);
        $this->assertTrue($response);
    }
}


This test file covers the following scenarios:

- `testGetRooms`: Verifies that the `getRooms` method returns the expected list of rooms.
- `testCreateRoom`: Verifies that the `createRoom` method creates a new room and returns the expected room data.
- `testUpdateRoom`: Verifies that the `updateRoom` method updates an existing room and returns `true`.
- `testDeleteRoom`: Verifies that the `deleteRoom` method deletes a room and returns `true`.

Note that this test file assumes that the `RoomsController` class has the following methods:

- `getRooms`: Returns a list of rooms.
- `createRoom`: Creates a new room and returns the room data.
- `updateRoom`: Updates an existing room and returns `true` if successful.
- `deleteRoom`: Deletes a room and returns `true` if successful.

Also, this test file uses the `createMock` method to create mock objects for the `PDO` and `RoomsRepository` classes. The mock objects are used to simulate the behavior of the real objects and make the tests more efficient.