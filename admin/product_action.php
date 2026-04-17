<?php
include 'config.php';

$action = $_GET['action'] ?? '';

if($action == 'get'){
    $id = intval($_GET['id']);
    $res = $conn->query("SELECT * FROM products WHERE P_id=$id");
    echo json_encode($res->fetch_assoc());
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $P_id = $_POST['P_id'] ?? '';
    $name = $_POST['name'];
    $C_id = $_POST['C_id'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $description = $_POST['description'];

    // Handle image upload
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $uploadDir = "uploads/";
        if(!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $targetFile = $uploadDir . $fileName;
        move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);
    } else {
        $targetFile = $_POST['existing_image'] ?? '';
    }

    if($P_id){ // Update
        $stmt = $conn->prepare("UPDATE products SET name=?, C_id=?, price=?, stock=?, image=?, description=? WHERE P_id=?");
        $stmt->bind_param("sidissi", $name, $C_id, $price, $stock, $targetFile, $description, $P_id);
        $stmt->execute();
    } else { // Insert
        $stmt = $conn->prepare("INSERT INTO products (name, C_id, price, stock, image, description) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("sidiss", $name, $C_id, $price, $stock, $targetFile, $description);
        $stmt->execute();
    }
    exit;
}

if($action == 'delete'){
    $id = intval($_GET['id']);
    // Delete image
    $res = $conn->query("SELECT image FROM products WHERE P_id=$id")->fetch_assoc();
    if($res['image'] && file_exists($res['image'])) unlink($res['image']);
    $conn->query("DELETE FROM products WHERE P_id=$id");
}
?>
