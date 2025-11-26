<?php
namespace Andres\Workshop\Models;

class User {
    public function __construct(
        private ?int $id,
        private string $username,
        private string $password,
        private string $roleLevel
    ) {}

    public function getId(): int {
        return $this->id;
    }
    public function getUsername(): string {
        return $this->username;
    }
    public function getPassword(): string {
        return $this->password;
    }
    public function getRoleLevel(): string {
        return $this->roleLevel;
    }

    public function setId(int $id): void {
        $this->id = $id;
    }
    public function setUsername(string $username): void {
        $this->username = $username;
    }
    public function setPassword(string $password): void {
        $this->password = $password;
    }
    public function setRoleLevel(string $roleLevel): void {
        $this->roleLevel = $roleLevel;
    }
    
}