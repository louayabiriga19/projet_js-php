<?php
include "db.php";

$data = json_decode(file_get_contents("php://input"));

$stmt = $pdo->prepare("DELETE FROM services WHERE id=?");

$stmt->execute([$data->id]);

echo json_encode([
    "message" => "service deleted"
]);
?>