<?php

namespace App\Tests\Unit;

use App\Auth\AuthService;
use App\Auth\AuthRepository;
use App\Auth\User;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use PHPUnit\Framework\MockObject\Call;
use PHPUnit\Framework\MockObject\MockObject as MockObjectAlias;
use PHPUnit\Framework\MockObject\MockObject as MockObjectAlias2;

class TestAuth extends TestCase
{
    private $authService;
    private $authRepository;
    private $user;

    protected function setUp(): void
    {
        $this->authRepository = $this->createMock(AuthRepository::class);
        $this->authService = new AuthService($this->authRepository);
        $this->user = new User();
    }

    public function testLoginSuccess(): void
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->authRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn($this->user);

        $this->authRepository->expects($this->once())
            ->method('verifyPassword')
            ->with($this->user, $password)
            ->willReturn(true);

        $this->authService->login($username, $password);

        $this->assertTrue($this->authService->isLoggedIn());
    }

    public function testLoginFailure(): void
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->authRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn($this->user);

        $this->authRepository->expects($this->once())
            ->method('verifyPassword')
            ->with($this->user, $password)
            ->willReturn(false);

        $this->authService->login($username, $password);

        $this->assertFalse($this->authService->isLoggedIn());
    }

    public function testRegisterSuccess(): void
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->authRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(null);

        $this->authRepository->expects($this->once())
            ->method('createUser')
            ->with($username, $password)
            ->willReturn($this->user);

        $this->authService->register($username, $password);

        $this->assertTrue($this->authService->isLoggedIn());
    }

    public function testRegisterFailure(): void
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->authRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn($this->user);

        $this->authService->register($username, $password);

        $this->assertFalse($this->authService->isLoggedIn());
    }
}


This test file covers the following scenarios:

1.  **Login Success**: Tests that the `login` method of the `AuthService` class successfully logs in a user when the provided credentials are correct.
2.  **Login Failure**: Tests that the `login` method of the `AuthService` class fails to log in a user when the provided credentials are incorrect.
3.  **Register Success**: Tests that the `register` method of the `AuthService` class successfully registers a new user when the provided credentials are valid and the username is not already taken.
4.  **Register Failure**: Tests that the `register` method of the `AuthService` class fails to register a new user when the provided credentials are invalid or the username is already taken.

Each test method uses the `createMock` method to create a mock object for the `AuthRepository` class, which is then used to simulate the behavior of the database. The `expects` method is used to specify the expected behavior of the mock object, and the `willReturn` method is used to specify the return value of the mock object. The `assertTrue` and `assertFalse` methods are used to assert the expected behavior of the `AuthService` class.