<?php
if (!isset($user_id)) {
   $user_id = '';
}

if (!empty($message) && is_array($message)){
   foreach($message as $msg){
      echo '
      <div class="fixed top-4 right-4 z-50 animate-slideIn">
         <div class="bg-gradient-to-r from-orange-500 to-red-500 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-3 backdrop-blur-sm bg-opacity-95 border border-white/20">
            <i class="fas fa-info-circle text-xl"></i>
            <span class="font-medium">'.$msg.'</span>
            <i class="fas fa-times cursor-pointer hover:scale-110 transition-transform ml-4" onclick="this.parentElement.parentElement.remove();"></i>
         </div>
      </div>
      ';
   }
}
?>

<header class="fixed top-0 left-0 right-0 z-40 bg-white/95 backdrop-blur-md shadow-lg transition-all duration-300" id="header">
   <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-20">
         
         <!-- Logo -->
         <a href="home.php" class="group flex items-center space-x-2">
            <div class="w-10 h-10 bg-gradient-to-br from-orange-400 to-red-500 rounded-2xl rotate-45 group-hover:rotate-90 transition-all duration-500"></div>
            <span class="text-2xl font-extrabold bg-gradient-to-r from-gray-900 to-gray-700 bg-clip-text text-transparent">Home Plate</span>
         </a>

         <!-- Navigation (Desktop) -->
         <nav class="hidden lg:flex items-center space-x-1">
            <?php
            $nav_items = [
               ['home.php', 'Home', 'fa-home'],
               ['menu.php', 'Menu', 'fa-utensils'],
               ['orders.php', 'Orders', 'fa-truck'],
            ];
            
            if(!empty($user_id)) {
               $nav_items[] = ['contact.php', 'Contact', 'fa-envelope'];
            }
            
            foreach($nav_items as $item):
            ?>
            <a href="<?= $item[0] ?>" class="relative px-5 py-2.5 text-gray-700 font-medium rounded-full hover:text-orange-600 transition-colors group">
               <i class="fas <?= $item[2] ?> mr-2"></i><?= $item[1] ?>
               <span class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-gradient-to-r from-orange-400 to-red-500 group-hover:w-full group-hover:left-0 transition-all duration-300"></span>
            </a>
            <?php endforeach; ?>
         </nav>

         <!-- Icons -->
         <div class="flex items-center space-x-3">
            <?php
               $count_cart_items = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
               $count_cart_items->execute([$user_id]);
               $total_cart_items = $count_cart_items->rowCount();
               
               $count_unread_replies = $conn->prepare("SELECT * FROM `messages` WHERE user_id = ? AND admin_reply IS NOT NULL AND reply_read = 0");
               $count_unread_replies->execute([$user_id]);
               $total_unread_replies = $count_unread_replies->rowCount();
            ?>
            
            <!-- Search Icon -->
            <a href="search.php" class="relative w-10 h-10 flex items-center justify-center text-gray-700 hover:text-orange-600 bg-gray-100 rounded-xl hover:bg-orange-50 transition-all duration-300 group">
               <i class="fas fa-search group-hover:scale-110 transition-transform"></i>
            </a>
            
            <!-- Cart Icon with Badge -->
            <a href="cart.php" class="relative w-10 h-10 flex items-center justify-center text-gray-700 hover:text-orange-600 bg-gray-100 rounded-xl hover:bg-orange-50 transition-all duration-300 group">
               <i class="fas fa-shopping-cart group-hover:scale-110 transition-transform"></i>
               <?php if($total_cart_items > 0): ?>
               <span class="absolute -top-2 -right-2 w-5 h-5 bg-gradient-to-r from-orange-500 to-red-500 text-white text-xs font-bold rounded-full flex items-center justify-center animate-pulse">
                  <?= $total_cart_items ?>
               </span>
               <?php endif; ?>
            </a>
            
            <!-- Notification Icon with Badge -->
            <a href="my_messages.php" class="relative w-10 h-10 flex items-center justify-center text-gray-700 hover:text-orange-600 bg-gray-100 rounded-xl hover:bg-orange-50 transition-all duration-300 group">
               <i class="fas fa-bell group-hover:scale-110 transition-transform"></i>
               <?php if($total_unread_replies > 0): ?>
               <span class="absolute -top-2 -right-2 w-5 h-5 bg-gradient-to-r from-red-500 to-pink-500 text-white text-xs font-bold rounded-full flex items-center justify-center animate-bounce">
                  <?= $total_unread_replies ?>
               </span>
               <?php endif; ?>
            </a>
            
            <!-- User Menu Toggle -->
            <button id="user-btn" class="relative w-10 h-10 flex items-center justify-center text-gray-700 bg-gradient-to-r from-orange-400 to-red-500 text-white rounded-xl hover:shadow-lg transition-all duration-300 group">
               <i class="fas fa-user group-hover:scale-110 transition-transform"></i>
            </button>
            
            <!-- Mobile Menu Toggle -->
            <button id="menu-btn" class="lg:hidden w-10 h-10 flex items-center justify-center text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 transition-all duration-300">
               <i class="fas fa-bars text-xl"></i>
            </button>
         </div>

         <!-- Profile Dropdown -->
         <div id="profile-dropdown" class="absolute top-24 right-4 w-80 bg-white rounded-2xl shadow-2xl border border-gray-100 opacity-0 invisible transition-all duration-300 transform scale-95">
            <div class="p-6">
               <?php
                  $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
                  $select_profile->execute([$user_id]);
                  if($select_profile->rowCount() > 0){
                     $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
               ?>
               <div class="text-center mb-6">
                  <div class="w-20 h-20 mx-auto mb-3 bg-gradient-to-br from-orange-400 to-red-500 rounded-full flex items-center justify-center">
                     <span class="text-3xl font-bold text-white">
                        <?= strtoupper(substr($fetch_profile['name'], 0, 1)) ?>
                     </span>
                  </div>
                  <p class="text-xl font-bold text-gray-900"><?= $fetch_profile['name']; ?></p>
                  <p class="text-sm text-gray-500">Member since 2024</p>
               </div>
               
               <div class="space-y-3">
                  <a href="profile.php" class="flex items-center justify-between w-full px-4 py-3 bg-gray-50 hover:bg-gradient-to-r hover:from-orange-400 hover:to-red-500 hover:text-white rounded-xl transition-all duration-300 group">
                     <span class="font-medium">My Profile</span>
                     <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                  </a>
                  <a href="components/user_logout.php" onclick="return confirm('logout from this website?');" class="flex items-center justify-between w-full px-4 py-3 bg-gray-50 hover:bg-gradient-to-r hover:from-red-500 hover:to-pink-500 hover:text-white rounded-xl transition-all duration-300 group">
                     <span class="font-medium">Logout</span>
                     <i class="fas fa-sign-out-alt group-hover:translate-x-1 transition-transform"></i>
                  </a>
               </div>
               <?php
                  }else{
               ?>
               <div class="text-center">
                  <div class="w-20 h-20 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                     <i class="fas fa-user text-4xl text-gray-400"></i>
                  </div>
                  <p class="text-gray-600 mb-6">Please login to access your account</p>
                  <div class="space-y-3">
                     <a href="login.php" class="block w-full px-4 py-3 bg-gradient-to-r from-orange-400 to-red-500 text-white font-medium rounded-xl hover:shadow-lg transition-all duration-300 transform hover:scale-105">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login
                     </a>
                     <p class="text-sm text-gray-500">
                        Don't have an account? 
                        <a href="register.php" class="text-orange-500 font-semibold hover:underline">Register</a>
                     </p>
                  </div>
               </div>
               <?php
                 }
               ?>
            </div>
         </div>

      </div>

      <!-- Mobile Navigation Menu -->
      <div id="mobile-menu" class="lg:hidden fixed inset-x-0 top-20 bg-white/95 backdrop-blur-md shadow-lg border-t border-gray-100 hidden">
         <div class="px-4 py-6 space-y-3">
            <?php foreach($nav_items as $item): ?>
            <a href="<?= $item[0] ?>" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gradient-to-r hover:from-orange-400 hover:to-red-500 hover:text-white rounded-xl transition-all duration-300">
               <i class="fas <?= $item[2] ?> w-6"></i>
               <span class="font-medium"><?= $item[1] ?></span>
            </a>
            <?php endforeach; ?>
         </div>
      </div>

   </section>
</header>

<!-- Spacer for fixed header -->
<div class="h-20"></div>

<style>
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

/* Profile dropdown active state */
#profile-dropdown.active {
   opacity: 1;
   visibility: visible;
   transform: scale(1);
}

/* Header scroll effect */
.header-scrolled {
   background: rgba(255, 255, 255, 0.98) !important;
   box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.1) !important;
}
</style>

<script>
// User menu dropdown toggle
const userBtn = document.getElementById('user-btn');
const profileDropdown = document.getElementById('profile-dropdown');

userBtn.addEventListener('click', (e) => {
   e.stopPropagation();
   profileDropdown.classList.toggle('active');
});

// Close dropdown when clicking outside
document.addEventListener('click', (e) => {
   if (!profileDropdown.contains(e.target) && !userBtn.contains(e.target)) {
      profileDropdown.classList.remove('active');
   }
});

// Mobile menu toggle
const menuBtn = document.getElementById('menu-btn');
const mobileMenu = document.getElementById('mobile-menu');

menuBtn.addEventListener('click', () => {
   mobileMenu.classList.toggle('hidden');
   
   // Animate menu button
   const icon = menuBtn.querySelector('i');
   if (mobileMenu.classList.contains('hidden')) {
      icon.className = 'fas fa-bars text-xl';
   } else {
      icon.className = 'fas fa-times text-xl';
   }
});

// Header scroll effect
const header = document.getElementById('header');
window.addEventListener('scroll', () => {
   if (window.scrollY > 50) {
      header.classList.add('header-scrolled');
   } else {
      header.classList.remove('header-scrolled');
   }
});

// Close mobile menu when clicking on a link
document.querySelectorAll('#mobile-menu a').forEach(link => {
   link.addEventListener('click', () => {
      mobileMenu.classList.add('hidden');
      const icon = menuBtn.querySelector('i');
      icon.className = 'fas fa-bars text-xl';
   });
});

// Message auto-hide
setTimeout(() => {
   document.querySelectorAll('.fixed.top-4.right-4').forEach(msg => {
      msg.style.opacity = '0';
      msg.style.transform = 'translateX(100%)';
      setTimeout(() => msg.remove(), 300);
   });
}, 5000);
</script>