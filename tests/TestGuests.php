<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use App\Guests;
use App\Database;

class TestGuests extends TestCase
{
    private MockObject $pdo;
    private Guests $guests;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(\PDO::class);
        $this->guests = new Guests(new Database($this->pdo));
    }

    public function testGetAllGuests(): void
    {
        $this->pdo
            ->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM guests')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        $this->guests->getAllGuests($request, $response);
    }

    public function testGetGuestById(): void
    {
        $this->pdo
            ->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM guests WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $response = $this->createMock(ResponseInterface::class);

        $this->guests->getGuestById($request, $response);
    }

    public function testCreateGuest(): void
    {
        $this->pdo
            ->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO guests (name, email) VALUES (:name, :email)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['name' => 'John Doe', 'email' => 'john@example.com']);

        $response = $this->createMock(ResponseInterface::class);

        $this->guests->createGuest($request, $response);
    }

    public function testUpdateGuest(): void
    {
        $this->pdo
            ->expects($this->once())
            ->method('prepare')
            ->with('UPDATE guests SET name = :name, email = :email WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);
        $request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['name' => 'Jane Doe', 'email' => 'jane@example.com']);

        $response = $this->createMock(ResponseInterface::class);

        $this->guests->updateGuest($request, $response);
    }

    public function testDeleteGuest(): void
    {
        $this->pdo
            ->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM guests WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $response = $this->createMock(ResponseInterface::class);

        $this->guests->deleteGuest($request, $response);
    }
}