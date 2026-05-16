<?php
include "db.php";

$stmt = $pdo->query("SELECT * FROM services");

$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($services);
?>