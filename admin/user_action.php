<?php
include 'config.php';

$action = $_GET['action'] ?? '';

if($action == 'get'){
    $id = intval($_GET['id']);
    $res = $conn->query("SELECT * FROM users WHERE id=$id");
    echo json_encode($res->fetch_assoc());
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = $_POST['id'] ?? '';
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if($id){ // Update
        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, password=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $email, $password, $id);
        $stmt->execute();
    } else { // Insert
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?,?,?)");
        $stmt->bind_param("sss", $name, $email, $password);
        $stmt->execute();
    }
    exit;
}

if($action == 'delete'){
    $id = intval($_GET['id']);
    $conn->query("DELETE FROM users WHERE id=$id");
}
?>
