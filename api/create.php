<?php
include '../db.php';
$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['name'])) {
    $stmt = $pdo->prepare("INSERT INTO products (name, quantity, price) VALUES (?, ?, ?)");
    $stmt->execute([$data['name'], $data['quantity'], $data['price']]);
    echo json_encode(["status" => "success"]);
}
?>