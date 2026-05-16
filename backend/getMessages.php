<?php
include "db.php";

$stmt = $pdo->query("SELECT * FROM messages");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>