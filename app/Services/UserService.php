<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

/**
 * Class UserService
 *
 * Strict responsibility: Business Use Cases.
 * This is where "Business Logic" lives.
 */
class UserService
{
    /**
     * Uses Constructor Property Promotion (PHP 8.0+).
     * Dependency is injected automatically.
     */
    public function __construct(
        protected UserRepository $userRepository
    ) {}

    /**
     * Use Case: List all users.
     */
    public function listUsers(): Collection
    {
        return $this->userRepository->all();
    }

    /**
     * Use Case: Create a new user account.
     *
     * Business Logic:
     * 1. Hash the password
     * 2. Log registration (optional example of side-effect)
     * 3. Persist data
     *
     * @param array<string, mixed> $data
     */
    public function registerUser(array $data): User
    {
        // Business Rule: Passwords must always be hashed before storage.
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        // We could trigger events here, send emails, etc.
        // Log::info("Creating new user: {$data['email']}");

        return $this->userRepository->create($data);
    }

    /**
     * Use Case: Show a specific user.
     *
     * Throws exception if not found, enforcing constraints.
     */
    public function getUser(int $id): User
    {
        $user = $this->userRepository->find($id);

        if (! $user) {
            throw new ModelNotFoundException("User with ID {$id} not found.");
        }

        return $user;
    }

    /**
     * Use Case: Update user profile.
     *
     * @param array<string, mixed> $data
     */
    public function updateUser(int $id, array $data): User
    {
        $user = $this->getUser($id);

        // Business Rule: If password is changing, hash it.
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $this->userRepository->update($user, $data);

        return $user->refresh();
    }

    /**
     * Use Case: Remove a user.
     */
    public function deleteUser(int $id): void
    {
        $user = $this->getUser($id);
        $this->userRepository->delete($user);
    }
}
