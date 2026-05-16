<?php
include "db.php";

$data = json_decode(file_get_contents("php://input"));

$stmt = $pdo->prepare("
UPDATE services
SET name=?, type=?, description=?, address=?
WHERE id=?
");

$stmt->execute([
    $data->name,
    $data->type,
    $data->description,
    $data->address,
    $data->id
]);

echo json_encode([
    "message" => "service updated"
]);
?>