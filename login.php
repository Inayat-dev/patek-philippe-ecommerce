<?php

    include 'config.php';
    session_start();

    $email = $_POST['email'];
    $password = $_POST['password'];

    $data = mysqli_query($con, "select * from users where email = '$email' and password = '$password'");
    $data = $data->fetch_assoc();

    if(isset($data)){
        $_SESSION['id'] = $data['id'];
        header("Location: home.php");
    } else {
        echo "<script>window.location.href='index.php?messege=1'</script>";
    }

?>
