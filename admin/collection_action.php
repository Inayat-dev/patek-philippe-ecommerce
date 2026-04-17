<?php
include 'config.php';

$action = $_GET['action'] ?? '';

if($action == 'get'){
    $id = intval($_GET['id']);
    $res = $conn->query("SELECT * FROM collecations WHERE C_id=$id");
    echo json_encode($res->fetch_assoc());
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $C_id = $_POST['C_id'] ?? '';
    $name = $_POST['name'];
    $description = $_POST['description'];

    // Handle image upload
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $uploadDir = "uploads/";
        if(!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $targetFile = $uploadDir . $fileName;
        move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);
    } else {
        // Keep existing image if editing and no new file uploaded
        $targetFile = $_POST['existing_image'] ?? '';
    }

    if($C_id){ // Update
        $stmt = $conn->prepare("UPDATE collecations SET name=?, image=?, description=? WHERE C_id=?");
        $stmt->bind_param("sssi", $name, $targetFile, $description, $C_id);
        $stmt->execute();
    } else { // Insert
        $stmt = $conn->prepare("INSERT INTO collecations (name, image, description) VALUES (?,?,?)");
        $stmt->bind_param("sss", $name, $targetFile, $description);
        $stmt->execute();
    }
    exit;
}

if($action == 'delete'){
    $id = intval($_GET['id']);
    // Delete image file from server
    $res = $conn->query("SELECT image FROM collecations WHERE C_id=$id")->fetch_assoc();
    if($res['image'] && file_exists($res['image'])) unlink($res['image']);
    $conn->query("DELETE FROM collecations WHERE C_id=$id");
}
?>
