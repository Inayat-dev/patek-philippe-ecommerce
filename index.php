<?php
$client_id = '232760793254-blcm96cq5cap90op17nrgnkkflednv5v.apps.googleusercontent.com';
session_start();
$redirect_uri = 'http://localhost:9000/callback.php';
$em = 10000;
if(isset($_GET['messege'])) 
{
    if($_GET['messege'] == '2'){
        $em = 1;
    }else if($_GET['messege'] == '1'){
        $em = 0;
    }
}

if(isset($_SESSION['id'])){
    header("Location: home.php");
}
$login_url = "https://accounts.google.com/o/oauth2/v2/auth?" . http_build_query([
    'client_id' => $client_id,
    'redirect_uri' => $redirect_uri,
    'response_type' => 'code',
    'scope' => 'email profile',
    'access_type' => 'online',
]);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patek Philippe | Member Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600&display=swap');
        
        :root {
            --primary-dark: #0A1E3C;
            --primary-gold: #C9A86B;
            --primary-light: #F8F8F8;
        }
        
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--primary-light);
            color: var(--primary-dark);
            overflow-x: hidden;
        }
        
        .playfair {
            font-family: 'Playfair Display', serif;
        }
        
        .form-container {
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
        }
        
        .form-container:hover {
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        
        .gold-gradient {
            background: linear-gradient(135deg, var(--primary-gold) 0%, #E5D2A9 100%);
        }
        
        .input-field {
            transition: all 0.3s ease;
            border-bottom: 1px solid #d1d5db;
        }
        
        .input-field:focus {
            border-bottom-color: var(--primary-gold);
        }
        
        .tab-active {
            border-bottom: 2px solid var(--primary-gold);
        }
        
        .btn-gold {
            background: linear-gradient(135deg, var(--primary-gold) 0%, #E5D2A9 100%);
            transition: all 0.3s ease;
        }
        
        .btn-gold:hover {
            background: linear-gradient(135deg, #B89354 0%, #D8C39E 100%);
            transform: translateY(-2px);
        }
        
        .btn-dark {
            background: var(--primary-dark);
            transition: all 0.3s ease;
        }
        
        .btn-dark:hover {
            background: #08152D;
            transform: translateY(-2px);
        }
        
        .floating-label {
            transition: all 0.2s ease;
            transform-origin: left top;
        }
        
        .input-field:focus + .floating-label,
        .input-field:not(:placeholder-shown) + .floating-label {
            transform: translateY(-1.75rem) scale(0.85);
            color: var(--primary-gold);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="flex flex-col lg:flex-row w-full max-w-6xl rounded-none lg:rounded-lg overflow-hidden">
        <!-- Left Side - Brand Showcase -->
        <div class="w-full lg:w-1/2 bg-white relative hidden lg:block">
            <img src="https://wempe-media.com/media/image/patek-philippe-brandpage-cw29-25-EN-890_1200.jpg?id=fcb9984a26c57898732826bf3b17c01d" alt="Patek Philippe Grand Complications watch displayed elegantly on dark velvet with selective lighting highlighting craftsmanship details" 
                 class="w-full h-full object-cover">
            
            <div class="absolute inset-0 flex flex-col justify-end p-12 bg-gradient-to-t from-black/70 to-transparent">
                <h2 class="playfair text-4xl font-bold text-white mb-4">Owned, Not Just Worn</h2>
                <p class="text-gold-100 mb-6" style="color:white" style="font:cursive" >Join the Patek Philippe community to access exclusive content, manage your collection, and receive personalized services.</p>
                
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-px bg-yellow-100"></div>
                    <span class="text-yellow-100 text-sm">PATENTED CALIBERS</span>
                </div>
            </div>
        </div>
        
        <!-- Right Side - Forms -->
        <div class="w-full lg:w-1/2 bg-white">
            
            <div class="p-12">
                <!-- Logo -->
                <div class="flex justify-center mb-12">
                    <img src="assets/image/patek-philippe-removebg-preview.png" style="height:120px" alt="Patek Philippe logo in gold lettering" class="h-12">
                </div>
                
                <!-- Form Tabs -->
                <div class="flex mb-12 border-b border-gray-100">
                    <button id="login-tab" class="tab-active px-6 py-3 text-sm font-medium text-gray-900 focus:outline-none flex-1 text-center transition-colors duration-200">
                        LOGIN
                    </button>
                    <button id="register-tab" class="px-6 py-3 text-sm font-medium text-gray-500 hover:text-gray-700 focus:outline-none flex-1 text-center transition-colors duration-200">
                        REGISTER
                    </button>
                </div>

                <div style="color: red;">
                    <center><?php 
                        if($em == 1)
                        {
                            echo "Email is Already Exist";
                        }else if($em == 0){
                            echo "Invalid Details";
                        } 
                    ?></center>
                </div>
                
                <!-- Login Form -->
                <form id="login-form" class="space-y-6" action="login.php" method="POST">
                    <h3 class="playfair text-2xl font-bold text-center mb-8">Welcome Back</h3>
                    
                    <div class="relative">
                        <input type="email" name="email" id="login-email" class="input-field w-full px-3 py-2 outline-none bg-transparent" placeholder=" ">
                        <label for="login-email" class="floating-label absolute left-3 top-2 text-gray-500 pointer-events-none">Email Address</label>
                    </div>
                    
                    <div class="relative">
                        <input type="password" name="password" id="login-password" class="input-field w-full px-3 py-2 outline-none bg-transparent" placeholder=" ">
                        <label for="login-password" class="floating-label absolute left-3 top-2 text-gray-500 pointer-events-none">Password</label>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember-me" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <label for="remember-me" class="ml-2 block text-sm text-gray-500">Remember me</label>
                        </div>
                        
                        <a href="#" class="text-sm text-gray-500 hover:text-primary-gold">Forgot password?</a>
                    </div>
                    
                    <button class="btn-gold w-full py-3 text-white font-medium rounded-md shadow">
                        SIGN IN
                    </button>
                    
                    <div class="flex items-center my-8">
                        <div class="flex-grow border-t border-gray-200"></div>
                        <span class="flex-shrink mx-4 text-gray-400 text-sm">OR</span>
                        <div class="flex-grow border-t border-gray-200"></div>
                    </div>
                    
                    <div class="flex space-x-4">
                        <button  onclick="window.location.href='<?php echo $login_url; ?>'" class="btn-dark flex items-center justify-center w-full py-3 text-white font-medium rounded-md shadow">
                            <i class="fab fa-google mr-2"></i> Google
                        </button>
                    </div>
                    
                    <p class="text-center text-sm text-gray-500 mt-8">
                        Don't have an account? <button onclick="switchToRegister()" class="text-primary-gold font-medium">Create one</button>
                    </p>
                </form>
                
                <!-- Register Form -->
                <div id="register-form" class="space-y-6 hidden">
                    <form action="register.php" class="space-y-6 "  >
                        <h3 class="playfair text-2xl font-bold text-center mb-8">Join Patek Philippe</h3>
                        
                        <div class="">
                            <div class="relative">
                                <input type="text" required name="username" id="first-name" class="input-field w-full px-3 py-2 outline-none bg-transparent" placeholder=" ">
                                <label for="first-name" class="floating-label absolute left-3 top-2 text-gray-500 pointer-events-none">Full Name</label>
                            </div>
                            
                            
                        </div>
                        
                        <div class="relative">
                            <input type="email" required id="register-email" name="email" class="input-field w-full px-3 py-2 outline-none bg-transparent" placeholder=" ">
                            <label for="register-email" class="floating-label absolute left-3 top-2 text-gray-500 pointer-events-none">Email Address</label>
                        </div>
                        
                        <div class="relative">
                            <input type="password" require id="register-password"  oninput="pass()"  name="password" class="input-field w-full px-3 py-2 outline-none bg-transparent" placeholder=" ">
                            <label for="register-password"class="floating-label absolute left-3 top-2 text-gray-500 pointer-events-none">Password</label>
                            <div class="text-xs text-gray-400 mt-1">
                                Must be at least 8 characters
                            </div>
                        </div>
                        
                        <div class="relative">
                            <input type="password" required id="confirm-password" oninput="pass()" class="input-field w-full px-3 py-2 outline-none bg-transparent" placeholder=" ">
                            <label for="confirm-password"  class="floating-label absolute left-3 top-2 text-gray-500 pointer-events-none">Confirm Password</label>
                        </div>
                        <div class="error-msg" id="register-confirm-error" style="display:none; color:red;">Passwords do not match</div>
                        
                        <div class="flex items-start">
                            <div class="flex items-center h-5">
                                <input id="terms" type="checkbox" required class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            </div>
                            <div class="ml-2">
                                <label for="terms" class="block text-sm text-gray-500">
                                    I agree to the Patek Philippe <a href="#" class="text-primary-gold">Terms of Service</a> and <a href="#" class="text-primary-gold">Privacy Policy</a>
                                </label>
                            </div>
                        </div>
                        
                        <input type="submit" value="CREATE ACCOUNT" id="submit" disabled class="btn-gold w-full py-3 text-white font-medium rounded-md shadow" >
                            
                        
                    </form>
                    <div class="flex items-center my-8">
                        <div class="flex-grow border-t border-gray-200"></div>
                        <span class="flex-shrink mx-4 text-gray-400 text-sm">OR</span>
                        <div class="flex-grow border-t border-gray-200"></div>
                    </div>
                    
                    <div class="flex space-x-4">
                        
                        <button  onclick="window.location.href='<?php echo $login_url; ?>'"  class="btn-dark flex items-center justify-center w-full py-3 text-white font-medium rounded-md shadow">
                            <i class="fab fa-google mr-2"></i> Google
                        </button>
                    </div>
                    
                    <p class="text-center text-sm text-gray-500 mt-8">
                        Already have an account? <button onclick="switchToLogin()" class="text-primary-gold font-medium">Sign in</button>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function pass(){
            let pass = document.getElementById("register-password");
            let confirm = document.getElementById("confirm-password");
            setTimeout(function(){
                if(pass.value == confirm.value){
                    c = 1;
                }
                else{
                    c = 0;
                }

                if(c == 1){
                    document.getElementById("register-confirm-error").style.display="none"
                    document.getElementById("submit").removeAttribute("disabled")
                }
                else{
                    document.getElementById("register-confirm-error").style.display="block"
                    document.getElementById("submit").setAttribute("disabled",'')
                }

                console.log("hello",confirm.value," ",pass.value)
            },300);
        }

        function switchToRegister() {
            document.getElementById('login-form').classList.add('hidden');
            document.getElementById('register-form').classList.remove('hidden');
            document.getElementById('login-tab').classList.remove('tab-active');
            document.getElementById('login-tab').classList.add('text-gray-500');
            document.getElementById('register-tab').classList.add('tab-active');
            document.getElementById('register-tab').classList.remove('text-gray-500');
        }
        
        function switchToLogin() {
            document.getElementById('register-form').classList.add('hidden');
            document.getElementById('login-form').classList.remove('hidden');
            document.getElementById('register-tab').classList.remove('tab-active');
            document.getElementById('register-tab').classList.add('text-gray-500');
            document.getElementById('login-tab').classList.add('tab-active');
            document.getElementById('login-tab').classList.remove('text-gray-500');
        }
        
        // Tab click handlers
        document.getElementById('login-tab').addEventListener('click', switchToLogin);
        document.getElementById('register-tab').addEventListener('click', switchToRegister);
        
        // Form validation would be added here in production
    </script>
</body>
</html>
