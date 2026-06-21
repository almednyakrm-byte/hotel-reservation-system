<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\CustomersController;
use App\Repository\CustomersRepository;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class TestCustomers extends TestCase
{
    private $customersController;
    private $customersRepository;

    protected function setUp(): void
    {
        $this->customersRepository = $this->createMock(CustomersRepository::class);
        $this->customersController = new CustomersController($this->customersRepository);
    }

    public function testGetCustomers()
    {
        $expectedCustomers = [
            ['id' => 1, 'name' => 'John Doe'],
            ['id' => 2, 'name' => 'Jane Doe'],
        ];

        $this->customersRepository
            ->expects($this->once())
            ->method('getAll')
            ->willReturn($expectedCustomers);

        $response = $this->customersController->getCustomers();
        $this->assertEquals($expectedCustomers, $response);
    }

    public function testCreateCustomer()
    {
        $customerData = ['name' => 'John Doe', 'email' => 'john@example.com'];
        $expectedCustomer = ['id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com'];

        $this->customersRepository
            ->expects($this->once())
            ->method('create')
            ->with($customerData)
            ->willReturn($expectedCustomer);

        $response = $this->customersController->createCustomer($customerData);
        $this->assertEquals($expectedCustomer, $response);
    }

    public function testUpdateCustomer()
    {
        $customerId = 1;
        $customerData = ['name' => 'Jane Doe', 'email' => 'jane@example.com'];
        $expectedCustomer = ['id' => 1, 'name' => 'Jane Doe', 'email' => 'jane@example.com'];

        $this->customersRepository
            ->expects($this->once())
            ->method('update')
            ->with($customerId, $customerData)
            ->willReturn($expectedCustomer);

        $response = $this->customersController->updateCustomer($customerId, $customerData);
        $this->assertEquals($expectedCustomer, $response);
    }

    public function testDeleteCustomer()
    {
        $customerId = 1;

        $this->customersRepository
            ->expects($this->once())
            ->method('delete')
            ->with($customerId);

        $response = $this->customersController->deleteCustomer($customerId);
        $this->assertTrue($response);
    }
}



// App\Controller\CustomersController.php

namespace App\Controller;

use App\Repository\CustomersRepository;
use PDO;

class CustomersController
{
    private $customersRepository;

    public function __construct(CustomersRepository $customersRepository)
    {
        $this->customersRepository = $customersRepository;
    }

    public function getCustomers()
    {
        return $this->customersRepository->getAll();
    }

    public function createCustomer(array $customerData)
    {
        return $this->customersRepository->create($customerData);
    }

    public function updateCustomer(int $customerId, array $customerData)
    {
        return $this->customersRepository->update($customerId, $customerData);
    }

    public function deleteCustomer(int $customerId)
    {
        return $this->customersRepository->delete($customerId);
    }
}



// App\Repository\CustomersRepository.php

namespace App\Repository;

use PDO;

class CustomersRepository
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        // PDO query to retrieve all customers
        $stmt = $this->pdo->query('SELECT * FROM customers');
        return $stmt->fetchAll();
    }

    public function create(array $customerData)
    {
        // PDO query to create a new customer
        $stmt = $this->pdo->prepare('INSERT INTO customers (name, email) VALUES (:name, :email)');
        $stmt->execute($customerData);
        return $this->pdo->lastInsertId();
    }

    public function update(int $customerId, array $customerData)
    {
        // PDO query to update an existing customer
        $stmt = $this->pdo->prepare('UPDATE customers SET name = :name, email = :email WHERE id = :id');
        $stmt->execute(array_merge($customerData, ['id' => $customerId]));
        return $this->pdo->lastInsertId();
    }

    public function delete(int $customerId)
    {
        // PDO query to delete a customer
        $stmt = $this->pdo->prepare('DELETE FROM customers WHERE id = :id');
        $stmt->execute(['id' => $customerId]);
        return true;
    }
}