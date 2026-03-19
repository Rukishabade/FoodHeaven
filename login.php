<?php
include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   header('location:home.php');
}

if(isset($_SESSION['admin_id'])){
   header('location:admin/dashboard.php');
}

// Handle User Login
if(isset($_POST['user_submit'])){

    $email = filter_var($_POST['user_email'], FILTER_SANITIZE_EMAIL);
    $pass = sha1($_POST['user_pass']); // SHA-1 hash

    $select_user = $conn->prepare("SELECT * FROM `users` WHERE email = ? AND password = ?");
    $select_user->execute([$email, $pass]);
    $row = $select_user->fetch(PDO::FETCH_ASSOC);

    if($row){
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['number'] = $row['number'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['address'] = $row['address'];

        header('location:home.php');
        exit();
    } else {
        $message[] = 'Incorrect email or password!';
    }
}
// Handle Admin Login
if(isset($_POST['admin_submit'])){
   $name = $_POST['admin_name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $pass = $_POST['admin_pass'];
   $pass = filter_var($pass, FILTER_SANITIZE_STRING);

   $select_admin = $conn->prepare("SELECT * FROM `admin` WHERE name = ? AND password = ?");
   $select_admin->execute([$name, $pass]);
   
   if($select_admin->rowCount() > 0){
      $fetch_admin_id = $select_admin->fetch(PDO::FETCH_ASSOC);
      $_SESSION['admin_id'] = $fetch_admin_id['id'];
      header('location:admin/dashboard.php');
   }else{
      $message[] = 'incorrect username or password!';
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login | Home Plate</title>

   <!-- Tailwind CSS -->
   <script src="https://cdn.tailwindcss.com"></script>
   
   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   
   <!-- Google Fonts -->
   <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
   
   <!-- Animate.css -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
   
   <style>
      * {
         font-family: 'Poppins', sans-serif;
      }
      h1, h2, h3, h4 {
         font-family: 'Montserrat', sans-serif;
      }
      
      /* Form animations */
      @keyframes slideIn {
         from {
            transform: translateY(20px);
            opacity: 0;
         }
         to {
            transform: translateY(0);
            opacity: 1;
         }
      }
      
      .form-container {
         animation: slideIn 0.5s ease forwards;
      }
      
      /* Tab transitions */
      .tab-transition {
         transition: all 0.3s ease;
      }
      
      /* Input focus effects */
      .input-group:focus-within {
         transform: translateY(-2px);
         box-shadow: 0 10px 20px -5px rgba(249, 115, 22, 0.2);
      }
      
      .admin-input-group:focus-within {
         box-shadow: 0 10px 20px -5px rgba(72, 52, 212, 0.2);
      }
      
      /* Floating animation for background */
      @keyframes float {
         0% { transform: translateY(0px); }
         50% { transform: translateY(-20px); }
         100% { transform: translateY(0px); }
      }
      
      .float-animation {
         animation: float 6s ease-in-out infinite;
      }
   </style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
   
<!-- header section starts  -->
<?php include 'components/user_header.php'; ?>
<!-- header section ends -->

<!-- Page Header -->
<section class="relative bg-gradient-to-r from-orange-500 to-red-600 py-16 overflow-hidden">
   <!-- Animated Background -->
   <div class="absolute inset-0 opacity-10">
      <div class="absolute top-0 left-0 w-64 h-64 bg-white rounded-full -translate-x-1/2 -translate-y-1/2 animate-pulse"></div>
      <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full translate-x-1/3 translate-y-1/3 animate-pulse delay-1000"></div>
   </div>
   
   <!-- Floating Icons -->
   <div class="absolute inset-0 overflow-hidden">
      <i class="fas fa-user absolute top-20 left-1/4 text-6xl text-white opacity-10 transform rotate-12 animate-bounce"></i>
      <i class="fas fa-lock absolute bottom-20 right-1/4 text-7xl text-white opacity-10 transform -rotate-12 animate-pulse" style="animation-delay: 1s;"></i>
      <i class="fas fa-shield-alt absolute top-40 right-1/3 text-5xl text-white opacity-10 animate-spin"></i>
   </div>
   
   <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <!-- Breadcrumb -->
      <div class="flex items-center justify-center space-x-2 text-sm mb-4 text-white/90">
         <a href="home.php" class="hover:text-white transition-colors">
            <i class="fas fa-home mr-1"></i>Home
         </a>
         <i class="fas fa-chevron-right text-xs"></i>
         <span class="text-white font-semibold">Login</span>
      </div>
      
      <!-- Title -->
      <h1 class="text-5xl md:text-6xl font-extrabold text-white mb-4 animate__animated animate__fadeInDown">
         Welcome <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-white">Back!</span>
      </h1>
      
      <p class="text-xl text-white/90 max-w-2xl mx-auto">
         Sign in to your account to continue your food journey
      </p>
   </div>
   
   <!-- Wave Separator -->
   <div class="absolute bottom-0 left-0 right-0">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 100" class="w-full h-auto">
         <path fill="#f9fafb" fill-opacity="1" d="M0,32L48,37.3C96,43,192,53,288,58.7C384,64,480,64,576,58.7C672,53,768,43,864,42.7C960,43,1056,53,1152,58.7C1248,64,1344,64,1392,64L1440,64L1440,100L1392,100C1344,100,1248,100,1152,100C1056,100,960,100,864,100C768,100,672,100,576,100C480,100,384,100,288,100C192,100,96,100,48,100L0,100Z"></path>
      </svg>
   </div>
</section>

<!-- Login Form Section -->
<section class="py-16 px-4">
   <div class="max-w-2xl mx-auto">
      
      <!-- Login Card -->
      <div class="form-container bg-white rounded-3xl shadow-2xl overflow-hidden">
         <!-- Tabs -->
         <div class="flex border-b border-gray-200">
            <button onclick="showForm('user')" 
                    id="user-tab"
                    class="tab-btn flex-1 px-6 py-5 text-center font-semibold text-lg transition-all duration-300 border-b-2 border-orange-500 text-orange-500">
               <i class="fas fa-user mr-2"></i>
               User Login
            </button>
            <button onclick="showForm('admin')" 
                    id="admin-tab"
                    class="tab-btn flex-1 px-6 py-5 text-center font-semibold text-lg transition-all duration-300 border-b-2 border-transparent text-gray-500 hover:text-gray-700">
               <i class="fas fa-lock mr-2"></i>
               Admin Login
            </button>
         </div>
         
         <!-- Forms Container -->
         <div class="p-8">
            <!-- User Login Form -->
            <form action="" method="post" class="login-form" id="user-form">
               <div class="text-center mb-8">
                  <div class="w-24 h-24 mx-auto mb-4 bg-gradient-to-br from-orange-400 to-red-500 rounded-full flex items-center justify-center">
                     <i class="fas fa-user text-4xl text-white"></i>
                  </div>
                  <h2 class="text-3xl font-bold text-gray-900">User Login</h2>
                  <p class="text-gray-500 mt-2">Sign in to your customer account</p>
               </div>
               
               <div class="space-y-6">
                  <!-- Email Field -->
                  <div class="space-y-2">
                     <label class="block text-sm font-semibold text-gray-700">
                        <i class="fas fa-envelope text-orange-500 mr-2"></i>Email Address
                     </label>
                     <div class="relative input-group transition-all duration-300">
                        <input type="email" 
                               name="user_email" 
                               required 
                               placeholder="Enter your email"
                               maxlength="50"
                               oninput="this.value = this.value.replace(/\s/g, '')"
                               class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all outline-none pl-12">
                        <i class="fas fa-envelope absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                     </div>
                  </div>
                  
                  <!-- Password Field -->
                  <div class="space-y-2">
                     <label class="block text-sm font-semibold text-gray-700">
                        <i class="fas fa-lock text-orange-500 mr-2"></i>Password
                     </label>
                     <div class="relative input-group transition-all duration-300">
                        <input type="password" 
                               name="user_pass" 
                               id="user_pass"
                               required 
                               placeholder="Enter your password"
                               maxlength="50"
                               oninput="this.value = this.value.replace(/\s/g, '')"
                               class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all outline-none pl-12">
                        <i class="fas fa-key absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <button type="button" onclick="togglePassword('user_pass')" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-orange-500 transition-colors">
                           <i class="fas fa-eye" id="user_pass_icon"></i>
                        </button>
                     </div>
                  </div>
                  
                  <!-- Remember Me & Forgot Password -->
                  <div class="flex items-center justify-between">
                     <label class="flex items-center">
                        <input type="checkbox" class="w-4 h-4 text-orange-500 border-gray-300 rounded focus:ring-orange-500">
                        <span class="ml-2 text-sm text-gray-600">Remember me</span>
                     </label>
                     <a href="#" class="text-sm text-orange-500 hover:text-orange-600 font-semibold">
                        Forgot Password?
                     </a>
                  </div>
                  
                  <!-- Submit Button -->
                  <button type="submit" 
                          name="user_submit"
                          class="w-full px-6 py-4 bg-gradient-to-r from-orange-500 to-red-600 text-white font-bold text-lg rounded-xl hover:from-orange-600 hover:to-red-700 transition-all transform hover:scale-105 shadow-lg flex items-center justify-center group">
                     <span>Login to Account</span>
                     <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                  </button>
                  
                  <!-- Register Link -->
                  <div class="text-center">
                     <p class="text-gray-600">
                        Don't have an account? 
                        <a href="register.php" class="text-orange-500 font-semibold hover:underline">
                           Register Now
                        </a>
                     </p>
                  </div>
               </div>
            </form>
            
            <!-- Admin Login Form -->
            <form action="" method="post" class="login-form hidden" id="admin-form">
               <div class="text-center mb-8">
                  <div class="w-24 h-24 mx-auto mb-4 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center">
                     <i class="fas fa-lock text-4xl text-white"></i>
                  </div>
                  <h2 class="text-3xl font-bold text-gray-900">Admin Login</h2>
                  <p class="text-gray-500 mt-2">Sign in to your admin dashboard</p>
               </div>
               
               <div class="space-y-6">
                  <!-- Username Field -->
                  <div class="space-y-2">
                     <label class="block text-sm font-semibold text-gray-700">
                        <i class="fas fa-user text-indigo-500 mr-2"></i>Username
                     </label>
                     <div class="relative admin-input-group transition-all duration-300">
                        <input type="text" 
                               name="admin_name" 
                               required 
                               placeholder="Enter your username"
                               maxlength="50"
                               oninput="this.value = this.value.replace(/\s/g, '')"
                               class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all outline-none pl-12">
                        <i class="fas fa-user-circle absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                     </div>
                  </div>
                  
                  <!-- Password Field -->
                  <div class="space-y-2">
                     <label class="block text-sm font-semibold text-gray-700">
                        <i class="fas fa-lock text-indigo-500 mr-2"></i>Password
                     </label>
                     <div class="relative admin-input-group transition-all duration-300">
                        <input type="password" 
                               name="admin_pass" 
                               id="admin_pass"
                               required 
                               placeholder="Enter your password"
                               maxlength="50"
                               oninput="this.value = this.value.replace(/\s/g, '')"
                               class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all outline-none pl-12">
                        <i class="fas fa-key absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <button type="button" onclick="togglePassword('admin_pass')" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-indigo-500 transition-colors">
                           <i class="fas fa-eye" id="admin_pass_icon"></i>
                        </button>
                     </div>
                  </div>
                  
                  <!-- Submit Button -->
                  <button type="submit" 
                          name="admin_submit"
                          class="w-full px-6 py-4 bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-bold text-lg rounded-xl hover:from-indigo-600 hover:to-purple-700 transition-all transform hover:scale-105 shadow-lg flex items-center justify-center group">
                     <span>Access Dashboard</span>
                     <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                  </button>
               </div>
            </form>
         </div>
         
         <!-- Card Footer with Security Info -->
         <div class="px-8 py-4 bg-gray-50 border-t border-gray-200">
            <div class="flex flex-wrap items-center justify-center gap-6 text-sm text-gray-500">
               <span><i class="fas fa-shield-alt text-green-500 mr-1"></i> Secure Login</span>
               <span><i class="fas fa-lock text-green-500 mr-1"></i> Encrypted Data</span>
               <span><i class="fas fa-clock text-green-500 mr-1"></i> 24/7 Support</span>
            </div>
         </div>
      </div>
      
      <!-- Trust Badges -->
      <div class="mt-8 flex flex-wrap justify-center gap-8">
         <div class="flex items-center text-gray-600">
            <i class="fas fa-check-circle text-green-500 mr-2"></i>
            <span class="text-sm">Secure Authentication</span>
         </div>
         <div class="flex items-center text-gray-600">
            <i class="fas fa-check-circle text-green-500 mr-2"></i>
            <span class="text-sm">Privacy Protected</span>
         </div>
         <div class="flex items-center text-gray-600">
            <i class="fas fa-check-circle text-green-500 mr-2"></i>
            <span class="text-sm">No Spam</span>
         </div>
      </div>
      
      <!-- Demo Credentials (Remove in production) -->
      <div class="mt-8 p-4 bg-blue-50 rounded-xl border border-blue-200">
         <p class="text-sm text-blue-800 font-semibold mb-2">
            <i class="fas fa-info-circle mr-1"></i> Demo Credentials:
         </p>
         <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            <div>
               <p class="text-blue-600"><strong>User:</strong> user@example.com / password123</p>
            </div>
            <div>
               <p class="text-blue-600"><strong>Admin:</strong> admin / admin123</p>
            </div>
         </div>
      </div>
   </div>
</section>

<!-- Features Section -->
<section class="py-12 px-4 bg-white border-t border-gray-200">
   <div class="max-w-7xl mx-auto">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
         <div class="text-center">
            <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-orange-400 to-red-500 rounded-2xl rotate-45 flex items-center justify-center">
               <i class="fas fa-truck text-2xl text-white -rotate-45"></i>
            </div>
            <h3 class="font-semibold text-gray-900 mb-2">Fast Delivery</h3>
            <p class="text-sm text-gray-500">Get your food delivered in 30 minutes</p>
         </div>
         <div class="text-center">
            <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-orange-400 to-red-500 rounded-2xl rotate-45 flex items-center justify-center">
               <i class="fas fa-tag text-2xl text-white -rotate-45"></i>
            </div>
            <h3 class="font-semibold text-gray-900 mb-2">Best Offers</h3>
            <p class="text-sm text-gray-500">Exclusive deals for registered users</p>
         </div>
         <div class="text-center">
            <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-orange-400 to-red-500 rounded-2xl rotate-45 flex items-center justify-center">
               <i class="fas fa-heart text-2xl text-white -rotate-45"></i>
            </div>
            <h3 class="font-semibold text-gray-900 mb-2">Save Favorites</h3>
            <p class="text-sm text-gray-500">Keep track of your favorite dishes</p>
         </div>
      </div>
   </div>
</section>

<!-- Footer -->
<?php include 'components/footer.php'; ?>

<!-- Custom JavaScript -->
<script src="js/script.js"></script>

<script>
function showForm(type) {
   const userForm = document.getElementById('user-form');
   const adminForm = document.getElementById('admin-form');
   const userTab = document.getElementById('user-tab');
   const adminTab = document.getElementById('admin-tab');
   
   if(type === 'user') {
      userForm.classList.remove('hidden');
      adminForm.classList.add('hidden');
      
      // Update tabs
      userTab.classList.remove('border-transparent', 'text-gray-500');
      userTab.classList.add('border-orange-500', 'text-orange-500');
      adminTab.classList.remove('border-indigo-500', 'text-indigo-500');
      adminTab.classList.add('border-transparent', 'text-gray-500');
   } else {
      adminForm.classList.remove('hidden');
      userForm.classList.add('hidden');
      
      // Update tabs
      adminTab.classList.remove('border-transparent', 'text-gray-500');
      adminTab.classList.add('border-indigo-500', 'text-indigo-500');
      userTab.classList.remove('border-orange-500', 'text-orange-500');
      userTab.classList.add('border-transparent', 'text-gray-500');
   }
}

function togglePassword(inputId) {
   const passwordInput = document.getElementById(inputId);
   const icon = document.getElementById(inputId + '_icon');
   
   if(passwordInput.type === 'password') {
      passwordInput.type = 'text';
      icon.classList.remove('fa-eye');
      icon.classList.add('fa-eye-slash');
   } else {
      passwordInput.type = 'password';
      icon.classList.remove('fa-eye-slash');
      icon.classList.add('fa-eye');
   }
}

// Add animation to form inputs
document.querySelectorAll('input').forEach(input => {
   input.addEventListener('focus', function() {
      this.parentElement.classList.add('scale-105');
   });
   
   input.addEventListener('blur', function() {
      this.parentElement.classList.remove('scale-105');
   });
});

// Demo credentials popup (optional)
document.querySelectorAll('.demo-credential').forEach(item => {
   item.addEventListener('click', function(e) {
      e.preventDefault();
      const [field, value] = this.dataset.credential.split(':');
      const input = document.querySelector(`[name="${field}"]`);
      if(input) {
         input.value = value;
         input.dispatchEvent(new Event('input', { bubbles: true }));
      }
   });
});

// Add slideIn animation
const style = document.createElement('style');
style.textContent = `
   @keyframes slideIn {
      from {
         transform: translateX(100%);
         opacity: 0;
      }
      to {
         transform: translateX(0);
         opacity: 1;
      }
   }
   
   .animate-slideIn {
      animation: slideIn 0.3s ease-out;
   }
   
   .login-form.hidden {
      display: none;
   }
   
   .login-form {
      transition: all 0.3s ease;
   }
`;
document.head.appendChild(style);
</script>

</body>
</html>