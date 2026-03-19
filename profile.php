<?php
include 'components/connect.php';
session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
   header('location:home.php');
};

// Fetch user statistics
$select_orders = $conn->prepare("SELECT COUNT(*) as total_orders FROM `orders` WHERE user_id = ?");
$select_orders->execute([$user_id]);
$orders_count = $select_orders->fetch(PDO::FETCH_ASSOC);

$select_messages = $conn->prepare("SELECT COUNT(*) as total_messages FROM `messages` WHERE user_id = ?");
$select_messages->execute([$user_id]);
$messages_count = $select_messages->fetch(PDO::FETCH_ASSOC);

$select_cart = $conn->prepare("SELECT COUNT(*) as total_cart FROM `cart` WHERE user_id = ?");
$select_cart->execute([$user_id]);
$cart_count = $select_cart->fetch(PDO::FETCH_ASSOC);

// Member since (you may need to add this field to your users table)
// For now, we'll use a placeholder
$member_since = "2024";
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>My Profile | Home Plate</title>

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
      
      /* Custom animations */
      @keyframes float {
         0% { transform: translateY(0px); }
         50% { transform: translateY(-10px); }
         100% { transform: translateY(0px); }
      }
      
      .profile-card {
         animation: slideInUp 0.6s ease forwards;
      }
      
      @keyframes slideInUp {
         from {
            transform: translateY(30px);
            opacity: 0;
         }
         to {
            transform: translateY(0);
            opacity: 1;
         }
      }
      
      /* Profile image hover effect */
      .profile-image-container:hover .profile-image-overlay {
         opacity: 1;
      }
      
      .profile-image-container:hover .profile-image {
         transform: scale(1.1);
      }
   </style>
</head>
<body class="bg-gray-50">
   
<?php include 'components/user_header.php'; ?>

<!-- Page Header -->
<section class="relative bg-gradient-to-r from-orange-500 to-red-600 py-20 overflow-hidden">
   <!-- Animated Background -->
   <div class="absolute inset-0 opacity-10">
      <div class="absolute top-0 left-0 w-64 h-64 bg-white rounded-full -translate-x-1/2 -translate-y-1/2 animate-pulse"></div>
      <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full translate-x-1/3 translate-y-1/3 animate-pulse delay-1000"></div>
   </div>
   
   <!-- Floating Icons -->
   <div class="absolute inset-0 overflow-hidden">
      <i class="fas fa-user absolute top-20 left-1/4 text-6xl text-white opacity-10 transform rotate-12 animate-bounce"></i>
      <i class="fas fa-crown absolute bottom-20 right-1/4 text-7xl text-white opacity-10 transform -rotate-12 animate-pulse" style="animation-delay: 1s;"></i>
      <i class="fas fa-star absolute top-40 right-1/3 text-5xl text-white opacity-10 animate-spin"></i>
   </div>
   
   <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <!-- Breadcrumb -->
      <div class="flex items-center justify-center space-x-2 text-sm mb-4 text-white/90">
         <a href="home.php" class="hover:text-white transition-colors">
            <i class="fas fa-home mr-1"></i>Home
         </a>
         <i class="fas fa-chevron-right text-xs"></i>
         <span class="text-white font-semibold">My Profile</span>
      </div>
      
      <!-- Title -->
      <h1 class="text-5xl md:text-7xl font-extrabold text-white mb-4 animate__animated animate__fadeInDown">
         My <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-white">Profile</span>
      </h1>
      
      <p class="text-xl text-white/90 max-w-2xl mx-auto">
         Manage your personal information and account settings
      </p>
   </div>
   
   <!-- Wave Separator -->
   <div class="absolute bottom-0 left-0 right-0">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 100" class="w-full h-auto">
         <path fill="#f9fafb" fill-opacity="1" d="M0,32L48,37.3C96,43,192,53,288,58.7C384,64,480,64,576,58.7C672,53,768,43,864,42.7C960,43,1056,53,1152,58.7C1248,64,1344,64,1392,64L1440,64L1440,100L1392,100C1344,100,1248,100,1152,100C1056,100,960,100,864,100C768,100,672,100,576,100C480,100,384,100,288,100C192,100,96,100,48,100L0,100Z"></path>
      </svg>
   </div>
</section>

<!-- Stats Cards -->
<section class="py-12 px-4 -mt-12 relative z-10">
   <div class="max-w-7xl mx-auto">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
         <!-- Total Orders -->
         <div class="bg-white rounded-2xl shadow-xl p-6 text-center hover:shadow-2xl transition-all transform hover:-translate-y-2 group">
            <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-orange-400 to-red-500 rounded-2xl rotate-45 group-hover:rotate-90 transition-all duration-500 flex items-center justify-center">
               <i class="fas fa-shopping-bag text-2xl text-white -rotate-45 group-hover:rotate-0 transition-all duration-500"></i>
            </div>
            <h3 class="text-3xl font-bold text-gray-900 mb-2"><?= $orders_count['total_orders']; ?></h3>
            <p class="text-gray-600">Total Orders</p>
            <a href="orders.php" class="inline-block mt-4 text-sm text-orange-500 hover:text-orange-600 font-semibold">
                View Orders <i class="fas fa-arrow-right ml-1"></i>
            </a>
         </div>
         
         <!-- Cart Items -->
         <div class="bg-white rounded-2xl shadow-xl p-6 text-center hover:shadow-2xl transition-all transform hover:-translate-y-2 group">
            <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-orange-400 to-red-500 rounded-2xl rotate-45 group-hover:rotate-90 transition-all duration-500 flex items-center justify-center">
               <i class="fas fa-shopping-cart text-2xl text-white -rotate-45 group-hover:rotate-0 transition-all duration-500"></i>
            </div>
            <h3 class="text-3xl font-bold text-gray-900 mb-2"><?= $cart_count['total_cart']; ?></h3>
            <p class="text-gray-600">Items in Cart</p>
            <a href="cart.php" class="inline-block mt-4 text-sm text-orange-500 hover:text-orange-600 font-semibold">
                View Cart <i class="fas fa-arrow-right ml-1"></i>
            </a>
         </div>
         
         <!-- Messages -->
         <div class="bg-white rounded-2xl shadow-xl p-6 text-center hover:shadow-2xl transition-all transform hover:-translate-y-2 group">
            <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-orange-400 to-red-500 rounded-2xl rotate-45 group-hover:rotate-90 transition-all duration-500 flex items-center justify-center">
               <i class="fas fa-envelope text-2xl text-white -rotate-45 group-hover:rotate-0 transition-all duration-500"></i>
            </div>
            <h3 class="text-3xl font-bold text-gray-900 mb-2"><?= $messages_count['total_messages']; ?></h3>
            <p class="text-gray-600">Messages</p>
            <a href="my_messages.php" class="inline-block mt-4 text-sm text-orange-500 hover:text-orange-600 font-semibold">
                View Messages <i class="fas fa-arrow-right ml-1"></i>
            </a>
         </div>
      </div>
   </div>
</section>

<!-- Main Profile Section -->
<section class="py-12 px-4">
   <div class="max-w-5xl mx-auto">
      
      <div class="grid md:grid-cols-3 gap-8">
         <!-- Profile Card - Left Column -->
         <div class="md:col-span-1">
            <div class="profile-card bg-white rounded-3xl shadow-2xl overflow-hidden sticky top-24">
               <!-- Profile Header with Cover -->
               <div class="h-32 bg-gradient-to-r from-orange-500 to-red-600 relative">
                  <div class="absolute -bottom-16 left-1/2 transform -translate-x-1/2">
                     <div class="profile-image-container relative w-32 h-32 rounded-full border-4 border-white overflow-hidden shadow-xl">
                        <img src="images/user-icon.png" alt="Profile" class="profile-image w-full h-full object-cover transition-transform duration-500">
                        <div class="profile-image-overlay absolute inset-0 bg-black/50 opacity-0 transition-opacity duration-300 flex items-center justify-center">
                           <i class="fas fa-camera text-white text-2xl"></i>
                        </div>
                     </div>
                  </div>
               </div>
               
               <!-- Profile Info -->
               <div class="pt-20 pb-8 px-6 text-center">
                  <h2 class="text-2xl font-bold text-gray-900 mb-1"><?= $fetch_profile['name']; ?></h2>
                  <p class="text-gray-500 text-sm mb-4">
                     <i class="fas fa-calendar-alt mr-1"></i> Member since <?= $member_since; ?>
                  </p>
                  
                  <!-- Quick Stats -->
                  <div class="flex justify-center space-x-4 mb-6">
                     <div class="text-center">
                        <div class="text-xl font-bold text-orange-600"><?= $orders_count['total_orders']; ?></div>
                        <div class="text-xs text-gray-500">Orders</div>
                     </div>
                     <div class="w-px h-8 bg-gray-200"></div>
                     <div class="text-center">
                        <div class="text-xl font-bold text-orange-600"><?= $cart_count['total_cart']; ?></div>
                        <div class="text-xs text-gray-500">Cart</div>
                     </div>
                  </div>
                  
                  <!-- Action Buttons -->
                  <div class="space-y-3">
                     <a href="update_profile.php" class="block w-full px-4 py-3 bg-gradient-to-r from-orange-500 to-red-600 text-white font-semibold rounded-xl hover:from-orange-600 hover:to-red-700 transition-all transform hover:scale-105">
                        <i class="fas fa-edit mr-2"></i>Edit Profile
                     </a>
                     <a href="components/user_logout.php" onclick="return confirm('Logout from your account?');" class="block w-full px-4 py-3 bg-gray-100 text-gray-700 font-semibold rounded-xl hover:bg-gray-200 transition-all">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                     </a>
                  </div>
               </div>
            </div>
         </div>
         
         <!-- Profile Details - Right Column -->
         <div class="md:col-span-2 space-y-6">
            <!-- Personal Information Card -->
            <div class="profile-card bg-white rounded-3xl shadow-xl overflow-hidden">
               <div class="bg-gradient-to-r from-orange-500 to-red-600 px-6 py-4">
                  <h2 class="text-xl font-bold text-white flex items-center">
                     <i class="fas fa-user-circle mr-3"></i>
                     Personal Information
                  </h2>
               </div>
               
               <div class="p-6">
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                     <!-- Full Name -->
                     <div class="group hover:bg-orange-50 p-4 rounded-xl transition-all">
                        <label class="text-sm text-gray-500 flex items-center mb-2">
                           <i class="fas fa-user text-orange-500 mr-2"></i>
                           Full Name
                        </label>
                        <p class="text-lg font-semibold text-gray-900"><?= $fetch_profile['name']; ?></p>
                     </div>
                     
                     <!-- Phone Number -->
                     <div class="group hover:bg-orange-50 p-4 rounded-xl transition-all">
                        <label class="text-sm text-gray-500 flex items-center mb-2">
                           <i class="fas fa-phone text-orange-500 mr-2"></i>
                           Phone Number
                        </label>
                        <p class="text-lg font-semibold text-gray-900"><?= $fetch_profile['number']; ?></p>
                     </div>
                     
                     <!-- Email Address -->
                     <div class="group hover:bg-orange-50 p-4 rounded-xl transition-all md:col-span-2">
                        <label class="text-sm text-gray-500 flex items-center mb-2">
                           <i class="fas fa-envelope text-orange-500 mr-2"></i>
                           Email Address
                        </label>
                        <p class="text-lg font-semibold text-gray-900 break-all"><?= $fetch_profile['email']; ?></p>
                     </div>
                  </div>
               </div>
            </div>
            
            <!-- Delivery Address Card -->
            <div class="profile-card bg-white rounded-3xl shadow-xl overflow-hidden">
               <div class="bg-gradient-to-r from-orange-500 to-red-600 px-6 py-4">
                  <h2 class="text-xl font-bold text-white flex items-center">
                     <i class="fas fa-map-marker-alt mr-3"></i>
                     Delivery Address
                  </h2>
               </div>
               
               <div class="p-6">
                  <?php if($fetch_profile['address'] == ''): ?>
                  <!-- No Address State -->
                  <div class="text-center py-8">
                     <div class="w-24 h-24 mx-auto mb-4 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-3xl text-yellow-600"></i>
                     </div>
                     <h3 class="text-xl font-semibold text-gray-900 mb-2">No Address Added</h3>
                     <p class="text-gray-600 mb-6">Please add your delivery address to continue ordering.</p>
                     <a href="update_address.php" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-orange-500 to-red-600 text-white font-semibold rounded-xl hover:from-orange-600 hover:to-red-700 transition-all transform hover:scale-105">
                        <i class="fas fa-plus-circle mr-2"></i>
                        Add Address
                     </a>
                  </div>
                  <?php else: ?>
                  <!-- Address Display -->
                  <div class="flex items-start space-x-4">
                     <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-check-circle text-2xl text-green-600"></i>
                     </div>
                     <div class="flex-1">
                        <div class="flex justify-between items-start">
                           <div>
                              <p class="text-gray-900 text-lg font-medium">Default Delivery Address</p>
                              <p class="text-gray-600 mt-2"><?= $fetch_profile['address']; ?></p>
                              <div class="flex items-center mt-3 text-sm text-gray-500">
                                 <i class="fas fa-user mr-2"></i>
                                 <span><?= $fetch_profile['name']; ?></span>
                                 <span class="mx-2">•</span>
                                 <i class="fas fa-phone mr-2"></i>
                                 <span><?= $fetch_profile['number']; ?></span>
                              </div>
                           </div>
                           <a href="update_address.php" class="px-4 py-2 bg-orange-500 text-white font-semibold rounded-xl hover:bg-orange-600 transition-all text-sm">
                              <i class="fas fa-edit mr-1"></i>Edit
                           </a>
                        </div>
                     </div>
                  </div>
                  <?php endif; ?>
               </div>
            </div>
            
            <!-- Recent Activity Card -->
            <div class="profile-card bg-white rounded-3xl shadow-xl overflow-hidden">
               <div class="bg-gradient-to-r from-orange-500 to-red-600 px-6 py-4">
                  <h2 class="text-xl font-bold text-white flex items-center">
                     <i class="fas fa-history mr-3"></i>
                     Recent Activity
                  </h2>
               </div>
               
               <div class="p-6">
                  <?php
                  // Fetch recent orders
                  $recent_orders = $conn->prepare("SELECT * FROM `orders` WHERE user_id = ? ORDER BY id DESC LIMIT 3");
                  $recent_orders->execute([$user_id]);
                  
                  if($recent_orders->rowCount() > 0):
                  ?>
                  <div class="space-y-4">
                     <?php while($order = $recent_orders->fetch(PDO::FETCH_ASSOC)): ?>
                     <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-orange-50 transition-all">
                        <div class="flex items-center space-x-3">
                           <div class="w-10 h-10 <?= $order['payment_status'] == 'completed' ? 'bg-green-100' : 'bg-yellow-100' ?> rounded-full flex items-center justify-center">
                              <i class="fas <?= $order['payment_status'] == 'completed' ? 'fa-check-circle text-green-600' : 'fa-clock text-yellow-600' ?>"></i>
                           </div>
                           <div>
                              <p class="font-semibold text-gray-900">Order #<?= $order['id']; ?></p>
                              <p class="text-xs text-gray-500"><?= date('M d, Y', strtotime($order['placed_on'])); ?></p>
                           </div>
                        </div>
                        <div class="text-right">
                           <p class="font-bold text-orange-600">Rs. <?= $order['total_price']; ?></p>
                           <span class="text-xs px-2 py-1 <?= $order['payment_status'] == 'completed' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' ?> rounded-full">
                              <?= ucfirst($order['payment_status']); ?>
                           </span>
                        </div>
                     </div>
                     <?php endwhile; ?>
                  </div>
                  
                  <div class="text-center mt-6">
                     <a href="orders.php" class="inline-flex items-center text-orange-500 hover:text-orange-600 font-semibold">
                        View All Orders
                        <i class="fas fa-arrow-right ml-2"></i>
                     </a>
                  </div>
                  
                  <?php else: ?>
                  <div class="text-center py-6">
                     <div class="w-20 h-20 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-shopping-bag text-3xl text-gray-400"></i>
                     </div>
                     <p class="text-gray-600">No recent orders</p>
                     <a href="menu.php" class="inline-block mt-4 text-orange-500 hover:text-orange-600 font-semibold">
                        Start Shopping <i class="fas fa-arrow-right ml-1"></i>
                     </a>
                  </div>
                  <?php endif; ?>
               </div>
            </div>
            
            <!-- Account Settings Card -->
            <div class="profile-card bg-white rounded-3xl shadow-xl overflow-hidden">
               <div class="bg-gradient-to-r from-orange-500 to-red-600 px-6 py-4">
                  <h2 class="text-xl font-bold text-white flex items-center">
                     <i class="fas fa-cog mr-3"></i>
                     Account Settings
                  </h2>
               </div>
               
               <div class="p-6">
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                     <a href="update_profile.php" class="flex items-center p-4 bg-gray-50 rounded-xl hover:bg-orange-50 transition-all group">
                        <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center group-hover:bg-orange-500 transition-colors">
                           <i class="fas fa-user-edit text-orange-600 group-hover:text-white"></i>
                        </div>
                        <div class="ml-3">
                           <p class="font-semibold text-gray-900">Edit Profile</p>
                           <p class="text-xs text-gray-500">Update personal info</p>
                        </div>
                     </a>
                     
                     <a href="update_address.php" class="flex items-center p-4 bg-gray-50 rounded-xl hover:bg-orange-50 transition-all group">
                        <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center group-hover:bg-orange-500 transition-colors">
                           <i class="fas fa-map-marker-alt text-orange-600 group-hover:text-white"></i>
                        </div>
                        <div class="ml-3">
                           <p class="font-semibold text-gray-900">Change Address</p>
                           <p class="text-xs text-gray-500">Update delivery location</p>
                        </div>
                     </a>
                     
                     <a href="my_messages.php" class="flex items-center p-4 bg-gray-50 rounded-xl hover:bg-orange-50 transition-all group">
                        <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center group-hover:bg-orange-500 transition-colors">
                           <i class="fas fa-envelope text-orange-600 group-hover:text-white"></i>
                        </div>
                        <div class="ml-3">
                           <p class="font-semibold text-gray-900">My Messages</p>
                           <p class="text-xs text-gray-500">View conversations</p>
                        </div>
                     </a>
                     
                     <a href="components/user_logout.php" onclick="return confirm('Logout from your account?');" class="flex items-center p-4 bg-gray-50 rounded-xl hover:bg-red-50 transition-all group">
                        <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center group-hover:bg-red-500 transition-colors">
                           <i class="fas fa-sign-out-alt text-red-600 group-hover:text-white"></i>
                        </div>
                        <div class="ml-3">
                           <p class="font-semibold text-gray-900">Logout</p>
                           <p class="text-xs text-gray-500">Sign out from account</p>
                        </div>
                     </a>
                  </div>
               </div>
            </div>
         </div>
      </div>
      
   </div>
</section>

<!-- Account Security Banner -->
<section class="py-12 px-4 bg-gradient-to-r from-gray-900 to-gray-800 text-white">
   <div class="max-w-5xl mx-auto text-center">
      <i class="fas fa-shield-alt text-5xl text-orange-500 mb-4"></i>
      <h2 class="text-3xl font-bold mb-4">Secure Account</h2>
      <p class="text-gray-300 mb-6 max-w-2xl mx-auto">
        Your account security is our priority. We use encryption to protect your personal information.
      </p>
      <div class="flex flex-wrap justify-center gap-4">
         <span class="px-4 py-2 bg-gray-700 rounded-full text-sm flex items-center">
            <i class="fas fa-check-circle text-green-500 mr-2"></i> 2-Factor Authentication
         </span>
         <span class="px-4 py-2 bg-gray-700 rounded-full text-sm flex items-center">
            <i class="fas fa-check-circle text-green-500 mr-2"></i> Secure Password
         </span>
         <span class="px-4 py-2 bg-gray-700 rounded-full text-sm flex items-center">
            <i class="fas fa-check-circle text-green-500 mr-2"></i> Data Encryption
         </span>
      </div>
   </div>
</section>

<?php include 'components/footer.php'; ?>

<!-- Custom JavaScript -->
<script src="js/script.js"></script>

<script>
// Add smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if(target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Profile image hover effect (if you want to add image upload later)
document.querySelector('.profile-image-container')?.addEventListener('click', function() {
    // You can implement profile image upload here
    alert('Profile image upload feature coming soon!');
});
</script>

</body>
</html>