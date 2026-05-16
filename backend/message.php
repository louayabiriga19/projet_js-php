<?php
include "db.php";

$data = json_decode(file_get_contents("php://input"));

$stmt = $pdo->prepare("INSERT INTO messages(user_id,subject,content)
VALUES (?,?,?)");

$stmt->execute([
$data->user_id,
$data->subject,
$data->content
]);

echo json_encode(["message"=>"sent"]);
?>