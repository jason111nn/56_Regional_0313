<?php
include('db.php');
header('Content-Type: application/json');

$title = $_POST['title'] ?? '';
$desc = $_POST['description'] ?? '';
$imgPath = '';

if (isset($_FILES['image'])) {
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $newName = time() . '.' . $ext;
    $target = '../media/' . $newName;
    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $imgPath = './media/' . $newName;
    }
}

$stmt = $pdo->prepare("INSERT INTO `trips` (`title`, `description`, `image`) VALUES (?, ?, ?)");
$res = $stmt->execute([$title, $desc, $imgPath]);

echo json_encode(['status' => $res]);