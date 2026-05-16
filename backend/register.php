<?php
include "db.php";

$data = json_decode(file_get_contents("php://input"));

$password = password_hash($data->password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO users(name,email,password) VALUES (?,?,?)");
$stmt->execute([$data->name,$data->email,$password]);

echo json_encode(["message"=>"registered"]);
?>