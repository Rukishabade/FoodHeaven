<?php
if (!isset($admin_id)) {
   $admin_id = '';
}

if(isset($message)){
   foreach($message as $msg){
      echo '
      <div class="fixed top-4 right-4 z-50 animate-slideIn">
         <div class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-3 backdrop-blur-sm bg-opacity-95 border border-white/20">
            <i class="fas fa-info-circle text-xl"></i>
            <span class="font-medium">'.$msg.'</span>
            <i class="fas fa-times cursor-pointer hover:scale-110 transition-transform ml-4" onclick="this.parentElement.parentElement.remove();"></i>
         </div>
      </div>
      ';
   }
}
?>

<header class="fixed top-0 left-0 right-0 z-40 bg-gradient-to-r from-indigo-900 to-purple-900 shadow-2xl transition-all duration-300" id="header">
   <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-20">
         
         <!-- Logo -->
         <a href="dashboard.php" class="group flex items-center space-x-2">
            <div class="w-10 h-10 bg-gradient-to-br from-indigo-400 to-purple-500 rounded-xl rotate-45 group-hover:rotate-90 transition-all duration-500"></div>
            <span class="text-2xl font-extrabold text-white">
               Admin<span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-300 to-purple-300">Panel</span>
            </span>
         </a>

         <!-- Navigation (Desktop) -->
         <nav class="hidden lg:flex items-center space-x-1">
            <?php
            $nav_items = [
               ['dashboard.php', 'Home', 'fa-home'],
               ['products.php', 'Products', 'fa-box'],
               ['placed_orders.php', 'Orders', 'fa-truck'],
               ['admin_accounts.php', 'Admins', 'fa-user-shield'],
               ['users_accounts.php', 'Users', 'fa-users'],
               ['messages.php', 'Messages', 'fa-envelope'],
            ];
            
            foreach($nav_items as $item):
            ?>
            <a href="<?= $item[0] ?>" class="relative px-4 py-2 text-white/90 font-medium rounded-lg hover:text-white transition-colors group">
               <i class="fas <?= $item[2] ?> mr-2"></i><?= $item[1] ?>
               <span class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-gradient-to-r from-indigo-400 to-purple-400 group-hover:w-full group-hover:left-0 transition-all duration-300"></span>
            </a>
            <?php endforeach; ?>
         </nav>

         <!-- Icons -->
         <div class="flex items-center space-x-3">
            <!-- Menu Toggle (Mobile) -->
            <button id="menu-btn" class="lg:hidden w-10 h-10 flex items-center justify-center text-white/90 hover:text-white bg-white/10 rounded-xl hover:bg-white/20 transition-all duration-300">
               <i class="fas fa-bars text-xl"></i>
            </button>
            
            <!-- User Menu Toggle -->
            <button id="user-btn" class="relative w-10 h-10 flex items-center justify-center text-white bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl hover:shadow-lg transition-all duration-300 group">
               <i class="fas fa-user group-hover:scale-110 transition-transform"></i>
            </button>
         </div>

         <!-- Profile Dropdown -->
         <div id="profile-dropdown" class="absolute top-24 right-4 w-80 bg-white rounded-2xl shadow-2xl border border-gray-100 opacity-0 invisible transition-all duration-300 transform scale-95">
            <div class="p-6">
               <?php
                  if($admin_id != ''){
                     $select_profile = $conn->prepare("SELECT * FROM `admin` WHERE id = ?");
                     $select_profile->execute([$admin_id]);
                     $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
                     if($fetch_profile){
               ?>
               <div class="text-center mb-6">
                  <div class="w-20 h-20 mx-auto mb-3 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center">
                     <span class="text-3xl font-bold text-white">
                        <?= strtoupper(substr($fetch_profile['name'], 0, 1)) ?>
                     </span>
                  </div>
                  <p class="text-xl font-bold text-gray-900"><?= htmlspecialchars($fetch_profile['name']); ?></p>
                  <p class="text-sm text-gray-500">Administrator</p>
               </div>
               
               <div class="space-y-3">
                  <a href="update_profile.php" class="flex items-center justify-between w-full px-4 py-3 bg-gray-50 hover:bg-gradient-to-r hover:from-indigo-500 hover:to-purple-600 hover:text-white rounded-xl transition-all duration-300 group">
                     <span class="font-medium">Update Profile</span>
                     <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                  </a>
                  
                  <div class="flex gap-2">
                     <a href="../login.php" class="flex-1 text-center px-3 py-2 bg-indigo-50 text-indigo-600 font-medium rounded-xl hover:bg-indigo-100 transition-all">
                        Login
                     </a>
                     <a href="register_admin.php" class="flex-1 text-center px-3 py-2 bg-purple-50 text-purple-600 font-medium rounded-xl hover:bg-purple-100 transition-all">
                        Register
                     </a>
                  </div>
                  
                  <a href="../components/admin_logout.php" onclick="return confirm('Logout from this website?');" class="flex items-center justify-between w-full px-4 py-3 bg-red-50 text-red-600 hover:bg-red-500 hover:text-white rounded-xl transition-all duration-300 group">
                     <span class="font-medium">Logout</span>
                     <i class="fas fa-sign-out-alt group-hover:translate-x-1 transition-transform"></i>
                  </a>
               </div>
               <?php
                     }
                  }
               ?>
            </div>
         </div>

      </div>

      <!-- Mobile Navigation Menu -->
      <div id="mobile-menu" class="lg:hidden fixed inset-x-0 top-20 bg-gradient-to-b from-indigo-900 to-purple-900 shadow-lg border-t border-white/10 hidden">
         <div class="px-4 py-6 space-y-2">
            <?php foreach($nav_items as $item): ?>
            <a href="<?= $item[0] ?>" class="flex items-center space-x-3 px-4 py-3 text-white/90 hover:text-white hover:bg-white/10 rounded-xl transition-all duration-300">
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

/* Message animations */
.message {
   animation: slideIn 0.3s ease-out;
}

/* Mobile menu animation */
#mobile-menu {
   transition: all 0.3s ease;
}

#mobile-menu.hidden {
   display: none;
}

/* Admin specific styles */
.admin-badge {
   background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
}
</style>

<script>
// User menu dropdown toggle
const userBtn = document.getElementById('user-btn');
const profileDropdown = document.getElementById('profile-dropdown');

if(userBtn && profileDropdown) {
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
}

// Mobile menu toggle
const menuBtn = document.getElementById('menu-btn');
const mobileMenu = document.getElementById('mobile-menu');

if(menuBtn && mobileMenu) {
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

   // Close mobile menu when clicking on a link
   document.querySelectorAll('#mobile-menu a').forEach(link => {
      link.addEventListener('click', () => {
         mobileMenu.classList.add('hidden');
         const icon = menuBtn.querySelector('i');
         icon.className = 'fas fa-bars text-xl';
      });
   });
}

// Message auto-hide
setTimeout(() => {
   document.querySelectorAll('.fixed.top-4.right-4').forEach(msg => {
      msg.style.opacity = '0';
      msg.style.transform = 'translateX(100%)';
      setTimeout(() => msg.remove(), 300);
   });
}, 5000);

// Add active class to current page in navigation
document.addEventListener('DOMContentLoaded', function() {
   const currentPage = window.location.pathname.split('/').pop();
   document.querySelectorAll('.navbar a, #mobile-menu a').forEach(link => {
      const linkPage = link.getAttribute('href');
      if(linkPage === currentPage) {
         link.classList.add('text-white', 'font-semibold');
         link.classList.remove('text-white/90');
      }
   });
});

// Prevent menu from closing when clicking inside dropdown
profileDropdown?.addEventListener('click', (e) => {
   e.stopPropagation();
});

// Header scroll effect
const header = document.getElementById('header');
window.addEventListener('scroll', () => {
   if (window.scrollY > 50) {
      header.classList.add('shadow-2xl');
      header.classList.remove('shadow-lg');
   } else {
      header.classList.remove('shadow-2xl');
      header.classList.add('shadow-lg');
   }
});

// Keyboard navigation
document.addEventListener('keydown', (e) => {
   if (e.key === 'Escape') {
      profileDropdown?.classList.remove('active');
      if(!mobileMenu?.classList.contains('hidden')) {
         mobileMenu.classList.add('hidden');
         const icon = menuBtn?.querySelector('i');
         if(icon) icon.className = 'fas fa-bars text-xl';
      }
   }
});
</script>

<!-- Add Font Awesome if not already included -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

<!-- Add Google Fonts for better typography -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
   /* Apply Inter font */
   * {
      font-family: 'Inter', sans-serif;
   }
   
   /* Custom scrollbar for admin panel */
   ::-webkit-scrollbar {
      width: 8px;
      height: 8px;
   }
   
   ::-webkit-scrollbar-track {
      background: #f1f1f1;
   }
   
   ::-webkit-scrollbar-thumb {
      background: linear-gradient(135deg, #6366f1, #a855f7);
      border-radius: 4px;
   }
   
   ::-webkit-scrollbar-thumb:hover {
      background: linear-gradient(135deg, #4f46e5, #9333ea);
   }
</style>