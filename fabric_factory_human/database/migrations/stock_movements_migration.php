<?php

function ensure_stock_movement_note_column(mysqli $conn): bool
{
    $sql = "ALTER TABLE stock_movements
            ADD COLUMN IF NOT EXISTS note TEXT NULL AFTER quantity";

    return (bool) $conn->query($sql);
}
