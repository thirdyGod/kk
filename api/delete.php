<?php
include '../db.php';
$data = json_decode(file_get_contents("php://input"), true);
$stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
$stmt->execute([$data['id']]);
echo json_encode(["status" => "deleted"]);
?>