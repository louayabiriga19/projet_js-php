<?php
include "db.php";

$users = $pdo->query("
SELECT COUNT(*) FROM users
")->fetchColumn();

$services = $pdo->query("
SELECT COUNT(*) FROM services
")->fetchColumn();

$reservations = $pdo->query("
SELECT COUNT(*) FROM reservations
")->fetchColumn();

$accepted = $pdo->query("
SELECT COUNT(*) FROM reservations
WHERE status='accepted'
")->fetchColumn();

echo json_encode([
    "users"=>$users,
    "services"=>$services,
    "reservations"=>$reservations,
    "accepted"=>$accepted
]);
?>