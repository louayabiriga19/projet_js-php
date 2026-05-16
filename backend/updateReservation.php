<?php
include "db.php";

$data = json_decode(file_get_contents("php://input"));

$stmt = $pdo->prepare("UPDATE reservations SET status=? WHERE id=?");
$stmt->execute([$data->status,$data->id]);

echo json_encode(["message"=>"updated"]);
?>