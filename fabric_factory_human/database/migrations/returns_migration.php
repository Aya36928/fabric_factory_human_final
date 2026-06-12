<?php

function ensure_returns_table(mysqli $conn): bool
{
    $sql = "CREATE TABLE IF NOT EXISTS returns (
        return_id INT AUTO_INCREMENT PRIMARY KEY,
        item_name VARCHAR(255) NOT NULL,
        quantity INT NOT NULL,
        reason TEXT,
        date DATE NOT NULL,
        fabric_id INT NULL,
        user_id INT NULL,
        movement_id INT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )";

    if (!$conn->query($sql)) {
        return false;
    }

    $alterStatements = [
        "ALTER TABLE returns ADD COLUMN IF NOT EXISTS fabric_id INT NULL AFTER date",
        "ALTER TABLE returns ADD COLUMN IF NOT EXISTS user_id INT NULL AFTER fabric_id",
        "ALTER TABLE returns ADD COLUMN IF NOT EXISTS movement_id INT NULL AFTER user_id",
    ];

    foreach ($alterStatements as $statement) {
        if (!$conn->query($statement)) {
            return false;
        }
    }

    return true;
}
