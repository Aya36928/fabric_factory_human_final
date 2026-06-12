<?php

// simple cache so we don't hit information_schema repeatedly in one request
function table_exists($conn, $tableName)
{
    static $checked = [];
    if (isset($checked[$tableName])) return $checked[$tableName];

    $stmt = $conn->prepare(
        "SELECT COUNT(*) AS total FROM information_schema.TABLES
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?"
    );
    $stmt->bind_param('s', $tableName);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    return $checked[$tableName] = ((int)($row['total'] ?? 0) > 0);
}

function column_exists($conn, $tableName, $col)
{
    static $checked = [];
    $key = $tableName . '.' . $col;
    if (isset($checked[$key])) return $checked[$key];

    $stmt = $conn->prepare(
        "SELECT COUNT(*) AS total FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?"
    );
    $stmt->bind_param('ss', $tableName, $col);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    return $checked[$key] = ((int)($row['total'] ?? 0) > 0);
}

// some older DBs have min_quantity instead of minimum_quantity
function inventory_threshold_column($conn)
{
    return column_exists($conn, 'fabrics', 'minimum_quantity') ? 'minimum_quantity' : 'min_quantity';
}

function fetch_low_stock_items($conn, $limit = null)
{
    $col = inventory_threshold_column($conn);
    $sql = "SELECT fabric_id, name, type, quantity, {$col} AS minimum_quantity
            FROM fabrics
            WHERE quantity <= {$col}
            ORDER BY quantity ASC, name ASC";

    if ($limit > 0) {
        $sql .= ' LIMIT ' . (int)$limit;
    }

    $result = $conn->query($sql);
    $items = [];

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $row['status'] = 'منخفض';
            $row['difference'] = (int)$row['minimum_quantity'] - (int)$row['quantity'];
            $items[] = $row;
        }
    }

    return $items;
}

function low_stock_count($conn)
{
    $col = inventory_threshold_column($conn);
    $result = $conn->query("SELECT COUNT(*) AS total FROM fabrics WHERE quantity <= {$col}");
    if (!$result) return 0;
    return (int)($result->fetch_assoc()['total'] ?? 0);
}

function unread_notification_count($conn)
{
    if (!table_exists($conn, 'notifications')) return 0;

    $result = $conn->query("SELECT COUNT(*) AS total FROM notifications WHERE is_read = 0");
    if (!$result) return 0;
    return (int)($result->fetch_assoc()['total'] ?? 0);
}

function sync_low_stock_notification($conn)
{
    if (!table_exists($conn, 'notifications')) return;

    $items = fetch_low_stock_items($conn);
    $count = count($items);

    if ($count === 0) {
        $conn->query("DELETE FROM notifications WHERE type = 'low_stock'");
        return;
    }

    // build message like: "3 منتج مخزونه منخفض: قطن, حرير, كتان..."
    $names = array_slice(array_column($items, 'name'), 0, 3);
    $title = 'تنبيه مخزون منخفض';
    $msg   = $count . ' منتج مخزونه منخفض: ' . implode(', ', $names);
    if ($count > 3) $msg .= '...';

    $existing = $conn->query(
        "SELECT notification_id, title, message, is_read FROM notifications
         WHERE type = 'low_stock' ORDER BY notification_id DESC LIMIT 1"
    );
    $existing = $existing ? $existing->fetch_assoc() : null;

    if ($existing) {
        $changed = ($existing['title'] !== $title || $existing['message'] !== $msg);
        $isRead  = $changed ? 0 : (int)$existing['is_read'];

        $stmt = $conn->prepare("UPDATE notifications SET title = ?, message = ?, is_read = ? WHERE notification_id = ?");
        $stmt->bind_param('ssii', $title, $msg, $isRead, $existing['notification_id']);
        $stmt->execute();

        // remove duplicates if any
        $conn->query("DELETE FROM notifications WHERE type = 'low_stock' AND notification_id <> " . (int)$existing['notification_id']);
        return;
    }

    $stmt = $conn->prepare("INSERT INTO notifications (type, title, message, is_read) VALUES ('low_stock', ?, ?, 0)");
    $stmt->bind_param('ss', $title, $msg);
    $stmt->execute();
}
