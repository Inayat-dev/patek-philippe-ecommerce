<?php

    include 'config.php';
    session_start();

    $username = $_GET['username'];
    $email = $_GET['email'];
    $password = $_GET['password'];
    $data = mysqli_query($con, "select * from users where email = '$email'");
    
    $data = $data->fetch_assoc();

    if(isset($data)){
        echo "<script>window.location.href='index.php?messege=2'</script>";
    }
    if(mysqli_query($con, "INSERT INTO users (name, email, password) VALUES ('$username', '$email', '$password')")){
        $data = mysqli_query($con, "select * from users where email = '$email'");
        $data = $data->fetch_assoc();
        $_SESSION['id'] = $data['id'];
        header("Location: home.php");
    }
    
?>