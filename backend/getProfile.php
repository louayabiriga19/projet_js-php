<?php
include "db.php";

$id = $_GET['id'];

$stmt = $pdo->prepare("
SELECT id,name,email,role
FROM users
WHERE id=?
");

$stmt->execute([$id]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode($user);
?>