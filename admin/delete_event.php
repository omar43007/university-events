<?php
session_start();
require_once '../config/db.php';

$id = $_GET['id'] ?? 0;
if ($id) {
    //Delete the old image
    $result = $conn->query("SELECT image FROM events WHERE id = $id");
    if ($row = $result->fetch_assoc()) {
        if ($row['image'] && $row['image'] !== 'default_event.jpg') {
            @unlink('../assets/img/' . $row['image']);
        }
    }
    $conn->query("DELETE FROM events WHERE id = $id");
}
header('Location: dashboard.php?deleted=1');
exit;