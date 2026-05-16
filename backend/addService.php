<?php
include "db.php";

$name = $_POST['name'];
$type = $_POST['type'];
$description = $_POST['description'];
$address = $_POST['address'];

$imageName = time() . "_" . $_FILES['image']['name'];

$tmpName = $_FILES['image']['tmp_name'];

move_uploaded_file($tmpName, "uploads/" . $imageName);

$stmt = $pdo->prepare("
INSERT INTO services(name,type,image,description,address)
VALUES (?,?,?,?,?)
");

$stmt->execute([
    $name,
    $type,
    $imageName,
    $description,
    $address
]);

echo json_encode([
    "message" => "service added"
]);
?>