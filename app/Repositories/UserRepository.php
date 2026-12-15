<?php
/**
 * Database access for teacher and administrator accounts.
 */

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class UserRepository
{
    public function __construct(private PDO $connection)
    {
    }

    public function findByEmail(string $email): ?array
    {
        $statement = $this->connection->prepare(
            'SELECT id, role, first_name, middle_name, last_name, email, password, status
             FROM users
             WHERE email = :email
             LIMIT 1'
        );
        $statement->execute(['email' => $email]);
        $user = $statement->fetch();

        return is_array($user) ? $user : null;
    }

    public function findById(int $userId): ?array
    {
        $statement = $this->connection->prepare(
            'SELECT id, role, status
             FROM users
             WHERE id = :user_id
             LIMIT 1'
        );
        $statement->execute(['user_id' => $userId]);
        $user = $statement->fetch();

        return is_array($user) ? $user : null;
    }

    public function createTeacher(array $attributes): int
    {
        $statement = $this->connection->prepare(
            'INSERT INTO users (role, first_name, middle_name, last_name, contact_number, email, password, status)
             VALUES (:role, :first_name, :middle_name, :last_name, :contact_number, :email, :password, :status)'
        );
        $statement->execute([
            'role' => 'teacher',
            'first_name' => $attributes['first_name'],
            'middle_name' => $attributes['middle_name'] !== '' ? $attributes['middle_name'] : null,
            'last_name' => $attributes['last_name'],
            'contact_number' => $attributes['contact_number'] !== '' ? $attributes['contact_number'] : null,
            'email' => $attributes['email'],
            'password' => $attributes['password'],
            'status' => 'active',
        ]);

        return (int) $this->connection->lastInsertId();
    }

    public function getTeacherProfile(int $userId): ?array
    {
        $statement = $this->connection->prepare(
            "SELECT first_name, middle_name, last_name, contact_number, email
             FROM users
             WHERE id = :user_id AND role = 'teacher'
             LIMIT 1"
        );
        $statement->execute(['user_id' => $userId]);
        $profile = $statement->fetch();

        return is_array($profile) ? $profile : null;
    }
}
