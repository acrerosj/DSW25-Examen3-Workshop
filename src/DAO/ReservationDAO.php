<?php
namespace Andres\Workshop\DAO;


class ReservationDAO {
    public function __construct(
        private \PDO $conn
    ) {}

    public function countPersons(int $workshop_id): int {
        $sql = "SELECT sum(persons) AS total FROM reservations WHERE workshop_id=:workshop_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['workshop_id' => $workshop_id]);
        $register = $stmt->fetch();
        return $register['total'] ?? 0;
    }

    public function reserve($user_id, $workshop_id, $persons) {
        $sql = "DELETE FROM reservations WHERE user_id=:user_id AND workshop_id=:workshop_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            'user_id' => $user_id,
            'workshop_id' => $workshop_id
        ]);

        $sql = "INSERT INTO reservations (user_id, workshop_id, persons) VALUES (:user_id, :workshop_id, :persons)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            'user_id' => $user_id,
            'workshop_id' => $workshop_id,
            'persons' => $persons
        ]);
    }

    public function getReservation($user_id, $workshop_id) {
        $sql = "SELECT * FROM reservations WHERE user_id=:user_id AND workshop_id=:workshop_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            'user_id' => $user_id,
            'workshop_id' => $workshop_id
        ]);
        $register = $stmt->fetch();
        return $register['persons'] ?? 0;
    }
}