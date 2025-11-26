CREATE TABLE IF NOT EXISTS reservations (
    user_id INT NOT NULL,
    workshop_id INT NOT NULL,
    persons INT NOT NULL DEFAULT 1,
    PRIMARY KEY (user_id, workshop_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (workshop_id) REFERENCES workshops(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;