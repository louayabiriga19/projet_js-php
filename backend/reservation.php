<?php
include "db.php";

$data = json_decode(file_get_contents("php://input"));

$stmt = $pdo->prepare("INSERT INTO reservations(user_id,service_id,date)
VALUES (?,?,?)");

$stmt->execute([
$data->user_id,
$data->service_id,
$data->date
]);

echo json_encode(["message"=>"reservation created"]);
?>