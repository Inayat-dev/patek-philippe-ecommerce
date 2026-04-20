<?php
include 'config.php';

$client_id = "YOUR_GOOGLE_CLIENT_ID";
$client_secret = "YOUR_SECRET";

$redirect_uri = 'http://localhost:9000/callback.php';

if (isset($_GET['code'])) {
    $code = $_GET['code'];

    // Step 1: Exchange code for access token
    $token_url = 'https://oauth2.googleapis.com/token';
    $data = [
        'code' => $code,
        'client_id' => $client_id,
        'client_secret' => $client_secret,
        'redirect_uri' => $redirect_uri,
        'grant_type' => 'authorization_code',
    ];

    $ch = curl_init($token_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    $token_data = json_decode($response, true);

    if (isset($token_data['access_token'])) {
        $access_token = $token_data['access_token'];

        // Step 2: Fetch user info
        $user_info_url = 'https://www.googleapis.com/oauth2/v2/userinfo';
        $headers = ['Authorization: Bearer ' . $access_token];

        $ch = curl_init($user_info_url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $user_response = curl_exec($ch);
        curl_close($ch);

        $user = json_decode($user_response, true);

        // Step 3: Register or login user
        user_auth($user, $con);

    } else {
        echo "Error fetching access token.";
    }
} else {
    echo "No code returned.";
}

function user_auth($user, $con) {
    session_start();

    $email = mysqli_real_escape_string($con, $user['email']);
    $name = mysqli_real_escape_string($con, $user['name']);
    $picture = mysqli_real_escape_string($con, $user['picture']);

    $check = mysqli_query($con, "SELECT * FROM users WHERE email='$email'");
    
    if(mysqli_num_rows($check) > 0){
        // Existing user: login
        $data = mysqli_fetch_assoc($check);
        $_SESSION['user_id'] = $data['id'];
        $_SESSION['user_name'] = $data['name'];
        $_SESSION['user_email'] = $data['email'];
    } else {
        // New user: register
        $insert = mysqli_query($con, "INSERT INTO users (name, email, password, created_at) VALUES ('$name', '$email', '', NOW())");
        if($insert){
            $_SESSION['user_id'] = mysqli_insert_id($con);
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
        } else {
            die("Error registering user.");
        }
    }

    // Redirect to homepage
    header("Location: home.php");
    exit;
}
?>
