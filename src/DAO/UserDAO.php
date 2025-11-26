<?php
namespace Andres\Workshop\DAO;

use Andres\Workshop\Models\User;

class UserDAO {
    public function __construct(
        private \PDO $conn
    ) {}

    public function getAll(): array {
        $users = [];
        $sql = "SELECT * FROM users";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $registers = $stmt->fetchAll();
        foreach ($registers as $register) {
            $users[] = new User(
                $register['id'],
                $register['username'],
                $register['password'],
                $register['role_level']
            );
        }
        return $users;
    }

    public function get(int $id): ?User {
        $sql = "SELECT * FROM users WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        $register = $stmt->fetch();
        if ($register) {
            return new User(
                $register['id'],
                $register['username'],
                $register['password'],
                $register['role_level']
            );
        }
        return null;
    }

    public function create(User $user): User {
        $sql = "INSERT INTO users (username, password, role_level) VALUES (:username, :password, :role_level)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':username' => $user->getUsername(),
            ':password' => $user->getPassword(),
            ':role_level' => $user->getRoleLevel()
        ]);
        $user->setId((int)$this->conn->lastInsertId());
        return $user;
    }

    public function update(User $user): void {
        $sql = "UPDATE users SET username = :username, password = :password, role_level = :role_level WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':username' => $user->getUsername(),
            ':password' => $user->getPassword(),
            ':role_level' => $user->getRoleLevel(),
            ':id' => $user->getId()
        ]);
    }

    public function delete(int $id): void {
        $sql = "DELETE FROM users WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
    }

    public function login(string $username, string $password): ?User {
        $sql = "SELECT * FROM users WHERE username = :username AND password = :password";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':username' => $username,
            ':password' => $password
        ]);
        $register = $stmt->fetch();
        if ($register) {
            return new User(
                $register['id'],
                $register['username'],
                $register['password'],
                $register['role_level']
            );
        }
        return null;
    }
}