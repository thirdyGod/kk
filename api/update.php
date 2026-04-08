<?php
include '../db.php';

// Get the posted data
$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['id'])) {
    $sql = "UPDATE products SET name = ?, quantity = ?, price = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    
    try {
        $stmt->execute([
            $data['name'],
            $data['quantity'],
            $data['price'],
            $data['id']
        ]);
        echo json_encode(["status" => "success", "message" => "Item updated"]);
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid ID"]);
}
?>