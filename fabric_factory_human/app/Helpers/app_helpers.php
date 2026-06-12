<?php

// escape output
function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function request_int($source, $key, $default = 0)
{
    return isset($source[$key]) ? (int) $source[$key] : $default;
}

function post_string($key, $default = '')
{
    return isset($_POST[$key]) ? trim((string) $_POST[$key]) : $default;
}

// datetime-local input sends "2024-01-15T14:30", DB wants "2024-01-15 14:30"
function normalize_datetime_local($value)
{
    $value = trim((string) $value);
    if ($value === '') return null;
    return str_replace('T', ' ', $value);
}

function format_datetime_local($value)
{
    $value = trim((string) $value);
    if ($value === '') return '';
    $ts = strtotime($value);
    return $ts ? date('Y-m-d\TH:i', $ts) : str_replace(' ', 'T', $value);
}

function format_number_value($value, $decimals = 0)
{
    return number_format((float) $value, $decimals, '.', ',');
}

// generic delete handler used in older pages
function handle_delete_request($conn, $table, $idColumn, $redirectPage, &$error, $message, $extraWhere = null, $extraParams = [], $extraTypes = '')
{
    if (!isset($_GET['delete'])) return;

    $id = request_int($_GET, 'delete');
    if ($id <= 0) {
        $error = 'المعرف المطلوب غير صالح.';
        return;
    }

    $sql = "DELETE FROM `{$table}` WHERE `{$idColumn}` = ?";
    if ($extraWhere) {
        $sql .= ' AND ' . $extraWhere;
    }

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        $error = $message;
        return;
    }

    $stmt->bind_param('i' . $extraTypes, $id, ...$extraParams);

    if ($stmt->execute()) {
        header('Location: ' . $redirectPage);
        exit();
    }

    $error = $message;
}
