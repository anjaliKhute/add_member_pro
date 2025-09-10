<?php
// Database connection
$pdo = new PDO('mysql:host=localhost;dbname=Uday', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Add member
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $parentId = $_POST['parent'] ? (int)$_POST['parent'] : 0;
    $stmt = $pdo->prepare("INSERT INTO Members (Name, ParentId) VALUES (?, ?)");
    $stmt->execute([$name, $parentId]);
    $id = $pdo->lastInsertId();
    echo json_encode(['id' => $id, 'name' => $name, 'parentId' => $parentId]);
}
?>
