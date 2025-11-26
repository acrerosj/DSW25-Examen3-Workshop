<?php
namespace Andres\Workshop\DAO;

use Andres\Workshop\Models\Workshop;

class WorkshopDAO {
    public function __construct(
        private \PDO $conn
    ) {}

    public function getAll(): array {
        $workshops = [];
        $sql = "SELECT * FROM workshops";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $registers = $stmt->fetchAll();
        foreach($registers as $register) {
            $workshops[] = new Workshop(
                $register['id'],
                $register['name'],
                $register['description'],
                $register['capacity']
            );
        }
        return $workshops;
    }

    
    public function get($id): ?Workshop {
        $sql = "SELECT * FROM workshops WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        $register = $stmt->fetch();
        if ($register) {
            $workshop = new Workshop(
                $register['id'],
                $register['name'],
                $register['description'],
                $register['capacity']
            );
            return $workshop;
        }
        return null;
    }

    public function delete(int $id) {
        $sql = "DELETE FROM workshops WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["id" => $id]);
    }

    public function update(Workshop $workshop) {
        $sql = "UPDATE workshops SET name=:name, description=:description, capacity=:capacity WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            'id' => $workshop->getId(),
            'name' => $workshop->getName(),
            'description' => $workshop->getDescription(),
            'capacity' => $workshop->getCapacity()
        ]);  
    }

}