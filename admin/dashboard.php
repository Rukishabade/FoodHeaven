<?php
include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'] ?? '';

if(!isset($admin_id)){
   header('location:admin_login.php');
   exit();
}

// Fetch admin profile
$select_profile = $conn->prepare("SELECT * FROM `admin` WHERE id = ?");
$select_profile->execute([$admin_id]);
$fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin Dashboard | Home Plate</title>

   <!-- Tailwind CSS -->
   <script src="https://cdn.tailwindcss.com"></script>
   
   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   
   <!-- Google Fonts -->
   <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
   
   <!-- Chart.js -->
   <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
   
   <!-- Animate.css -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
   
   <style>
      * {
         font-family: 'Inter', sans-serif;
      }
      
      /* Custom animations */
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
      
      .dashboard-card {
         animation: slideIn 0.5s ease forwards;
         transition: all 0.3s ease;
      }
      
      .dashboard-card:hover {
         transform: translateY(-5px);
         box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
      }
      
      /* Gradient animations */
      .gradient-bg {
         background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
         background-size: 200% 200%;
         animation: gradient 15s ease infinite;
      }
      
      @keyframes gradient {
         0% { background-position: 0% 50%; }
         50% { background-position: 100% 50%; }
         100% { background-position: 0% 50%; }
      }
      
      /* Status badges */
      .badge-pending {
         background: linear-gradient(135deg, #fbbf24, #f59e0b);
      }
      
      .badge-completed {
         background: linear-gradient(135deg, #34d399, #10b981);
      }
   </style>
</head>
<body class="bg-gray-50">

<?php include '../components/admin_header.php' ?>

<!-- Dashboard Header -->
<div class="bg-gradient-to-r from-indigo-600 to-purple-600 py-8 px-4">
   <div class="max-w-7xl mx-auto">
      <div class="flex flex-col md:flex-row md:items-center md:justify-between">
         <div>
            <h1 class="text-3xl font-bold text-white mb-2">Welcome Back, <?= htmlspecialchars($fetch_profile['name']); ?>!</h1>
            <p class="text-indigo-100">Here's what's happening with your restaurant today.</p>
         </div>
         <div class="mt-4 md:mt-0">
            <a href="update_profile.php" class="inline-flex items-center px-6 py-3 bg-white text-indigo-600 font-semibold rounded-xl hover:bg-indigo-50 transition-all transform hover:scale-105 shadow-lg">
               <i class="fas fa-user-edit mr-2"></i>
               Update Profile
            </a>
         </div>
      </div>
   </div>
</div>

<!-- Quick Stats Row -->
<div class="max-w-7xl mx-auto px-4 -mt-6">
   <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
      <!-- Today's Revenue -->
      <div class="bg-white rounded-xl shadow-lg p-6 dashboard-card">
         <div class="flex items-center">
            <div class="p-3 bg-green-100 rounded-xl">
               <i class="fas fa-rupee-sign text-2xl text-green-600"></i>
            </div>
            <div class="ml-4">
               <p class="text-sm text-gray-500">Today's Revenue</p>
               <?php
               $today = date('Y-m-d');
               $today_revenue = $conn->prepare("SELECT SUM(total_price) as total FROM `orders` WHERE DATE(placed_on) = ? AND payment_status = 'completed'");
               $today_revenue->execute([$today]);
               $revenue = $today_revenue->fetch(PDO::FETCH_ASSOC);
               ?>
               <h3 class="text-2xl font-bold text-gray-900">Rs. <?= number_format($revenue['total'] ?? 0); ?></h3>
            </div>
         </div>
      </div>
      
      <!-- Today's Orders -->
      <div class="bg-white rounded-xl shadow-lg p-6 dashboard-card">
         <div class="flex items-center">
            <div class="p-3 bg-blue-100 rounded-xl">
               <i class="fas fa-shopping-bag text-2xl text-blue-600"></i>
            </div>
            <div class="ml-4">
               <p class="text-sm text-gray-500">Today's Orders</p>
               <?php
               $today_orders = $conn->prepare("SELECT COUNT(*) as count FROM `orders` WHERE DATE(placed_on) = ?");
               $today_orders->execute([$today]);
               $orders_count = $today_orders->fetch(PDO::FETCH_ASSOC);
               ?>
               <h3 class="text-2xl font-bold text-gray-900"><?= $orders_count['count']; ?></h3>
            </div>
         </div>
      </div>
      
      <!-- Pending Orders -->
      <div class="bg-white rounded-xl shadow-lg p-6 dashboard-card">
         <div class="flex items-center">
            <div class="p-3 bg-yellow-100 rounded-xl">
               <i class="fas fa-clock text-2xl text-yellow-600"></i>
            </div>
            <div class="ml-4">
               <p class="text-sm text-gray-500">Pending Orders</p>
               <?php
               $pending_orders = $conn->prepare("SELECT COUNT(*) as count FROM `orders` WHERE payment_status = 'pending'");
               $pending_orders->execute();
               $pending_count = $pending_orders->fetch(PDO::FETCH_ASSOC);
               ?>
               <h3 class="text-2xl font-bold text-gray-900"><?= $pending_count['count']; ?></h3>
            </div>
         </div>
      </div>
      
      <!-- New Messages -->
      <div class="bg-white rounded-xl shadow-lg p-6 dashboard-card">
         <div class="flex items-center">
            <div class="p-3 bg-red-100 rounded-xl">
               <i class="fas fa-envelope text-2xl text-red-600"></i>
            </div>
            <div class="ml-4">
               <p class="text-sm text-gray-500">Unread Messages</p>
               <?php
               $unread_messages = $conn->prepare("SELECT COUNT(*) as count FROM `messages` WHERE reply_read = 0 AND admin_reply IS NULL");
               $unread_messages->execute();
               $message_count = $unread_messages->fetch(PDO::FETCH_ASSOC);
               ?>
               <h3 class="text-2xl font-bold text-gray-900"><?= $message_count['count']; ?></h3>
            </div>
         </div>
      </div>
   </div>
</div>

<!-- Main Dashboard Content -->
<section class="py-8 px-4">
   <div class="max-w-7xl mx-auto">
      
      <!-- Stats Cards Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
         
         <!-- Pending Amount Card -->
         <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all dashboard-card">
            <div class="p-6">
               <div class="flex items-center justify-between mb-4">
                  <div class="p-3 bg-orange-100 rounded-xl">
                     <i class="fas fa-hourglass-half text-2xl text-orange-600"></i>
                  </div>
                  <span class="text-sm font-semibold text-orange-600 bg-orange-100 px-3 py-1 rounded-full">Pending</span>
               </div>
               <?php
                  $total_pendings = 0;
                  $select_pendings = $conn->prepare("SELECT * FROM `orders` WHERE payment_status = ?");
                  $select_pendings->execute(['pending']);
                  while($fetch_pendings = $select_pendings->fetch(PDO::FETCH_ASSOC)){
                     $total_pendings += $fetch_pendings['total_price'];
                  }
               ?>
               <h3 class="text-3xl font-bold text-gray-900 mb-2">Rs. <?= number_format($total_pendings); ?></h3>
               <p class="text-gray-600 text-sm mb-4">Total pending amount</p>
               <a href="placed_orders.php?status=pending" class="inline-flex items-center text-orange-600 hover:text-orange-700 font-semibold">
                  View Pending Orders
                  <i class="fas fa-arrow-right ml-2 text-sm"></i>
               </a>
            </div>
            <div class="h-2 bg-gradient-to-r from-orange-400 to-red-500"></div>
         </div>
         
         <!-- Completed Amount Card -->
         <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all dashboard-card">
            <div class="p-6">
               <div class="flex items-center justify-between mb-4">
                  <div class="p-3 bg-green-100 rounded-xl">
                     <i class="fas fa-check-circle text-2xl text-green-600"></i>
                  </div>
                  <span class="text-sm font-semibold text-green-600 bg-green-100 px-3 py-1 rounded-full">Completed</span>
               </div>
               <?php
                  $total_completes = 0;
                  $select_completes = $conn->prepare("SELECT * FROM `orders` WHERE payment_status = ?");
                  $select_completes->execute(['completed']);
                  while($fetch_completes = $select_completes->fetch(PDO::FETCH_ASSOC)){
                     $total_completes += $fetch_completes['total_price'];
                  }
               ?>
               <h3 class="text-3xl font-bold text-gray-900 mb-2">Rs. <?= number_format($total_completes); ?></h3>
               <p class="text-gray-600 text-sm mb-4">Total completed amount</p>
               <a href="placed_orders.php?status=completed" class="inline-flex items-center text-green-600 hover:text-green-700 font-semibold">
                  View Completed Orders
                  <i class="fas fa-arrow-right ml-2 text-sm"></i>
               </a>
            </div>
            <div class="h-2 bg-gradient-to-r from-green-400 to-emerald-500"></div>
         </div>
         
         <!-- Total Orders Card -->
         <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all dashboard-card">
            <div class="p-6">
               <div class="flex items-center justify-between mb-4">
                  <div class="p-3 bg-blue-100 rounded-xl">
                     <i class="fas fa-shopping-cart text-2xl text-blue-600"></i>
                  </div>
               </div>
               <?php
                  $select_orders = $conn->prepare("SELECT * FROM `orders`");
                  $select_orders->execute();
                  $numbers_of_orders = $select_orders->rowCount();
               ?>
               <h3 class="text-3xl font-bold text-gray-900 mb-2"><?= $numbers_of_orders; ?></h3>
               <p class="text-gray-600 text-sm mb-4">Total orders received</p>
               <a href="placed_orders.php" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-semibold">
                  View All Orders
                  <i class="fas fa-arrow-right ml-2 text-sm"></i>
               </a>
            </div>
            <div class="h-2 bg-gradient-to-r from-blue-400 to-indigo-500"></div>
         </div>
         
         <!-- Total Products Card -->
         <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all dashboard-card">
            <div class="p-6">
               <div class="flex items-center justify-between mb-4">
                  <div class="p-3 bg-purple-100 rounded-xl">
                     <i class="fas fa-utensils text-2xl text-purple-600"></i>
                  </div>
               </div>
               <?php
                  $select_products = $conn->prepare("SELECT * FROM `products`");
                  $select_products->execute();
                  $numbers_of_products = $select_products->rowCount();
               ?>
               <h3 class="text-3xl font-bold text-gray-900 mb-2"><?= $numbers_of_products; ?></h3>
               <p class="text-gray-600 text-sm mb-4">Products in menu</p>
               <a href="products.php" class="inline-flex items-center text-purple-600 hover:text-purple-700 font-semibold">
                  Manage Products
                  <i class="fas fa-arrow-right ml-2 text-sm"></i>
               </a>
            </div>
            <div class="h-2 bg-gradient-to-r from-purple-400 to-pink-500"></div>
         </div>
         
         <!-- Users Card -->
         <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all dashboard-card">
            <div class="p-6">
               <div class="flex items-center justify-between mb-4">
                  <div class="p-3 bg-indigo-100 rounded-xl">
                     <i class="fas fa-users text-2xl text-indigo-600"></i>
                  </div>
               </div>
               <?php
                  $select_users = $conn->prepare("SELECT * FROM `users`");
                  $select_users->execute();
                  $numbers_of_users = $select_users->rowCount();
               ?>
               <h3 class="text-3xl font-bold text-gray-900 mb-2"><?= $numbers_of_users; ?></h3>
               <p class="text-gray-600 text-sm mb-4">Registered users</p>
               <a href="users_accounts.php" class="inline-flex items-center text-indigo-600 hover:text-indigo-700 font-semibold">
                  View Users
                  <i class="fas fa-arrow-right ml-2 text-sm"></i>
               </a>
            </div>
            <div class="h-2 bg-gradient-to-r from-indigo-400 to-blue-500"></div>
         </div>
         
         <!-- Admins Card -->
         <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all dashboard-card">
            <div class="p-6">
               <div class="flex items-center justify-between mb-4">
                  <div class="p-3 bg-pink-100 rounded-xl">
                     <i class="fas fa-user-shield text-2xl text-pink-600"></i>
                  </div>
               </div>
               <?php
                  $select_admins = $conn->prepare("SELECT * FROM `admin`");
                  $select_admins->execute();
                  $numbers_of_admins = $select_admins->rowCount();
               ?>
               <h3 class="text-3xl font-bold text-gray-900 mb-2"><?= $numbers_of_admins; ?></h3>
               <p class="text-gray-600 text-sm mb-4">Administrators</p>
               <a href="admin_accounts.php" class="inline-flex items-center text-pink-600 hover:text-pink-700 font-semibold">
                  Manage Admins
                  <i class="fas fa-arrow-right ml-2 text-sm"></i>
               </a>
            </div>
            <div class="h-2 bg-gradient-to-r from-pink-400 to-rose-500"></div>
         </div>
         
         <!-- Messages Card -->
         <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all dashboard-card">
            <div class="p-6">
               <div class="flex items-center justify-between mb-4">
                  <div class="p-3 bg-yellow-100 rounded-xl">
                     <i class="fas fa-envelope text-2xl text-yellow-600"></i>
                  </div>
                  <?php if($message_count['count'] > 0): ?>
                  <span class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full animate-pulse">
                     <?= $message_count['count']; ?> new
                  </span>
                  <?php endif; ?>
               </div>
               <?php
                  $select_messages = $conn->prepare("SELECT * FROM `messages`");
                  $select_messages->execute();
                  $numbers_of_messages = $select_messages->rowCount();
               ?>
               <h3 class="text-3xl font-bold text-gray-900 mb-2"><?= $numbers_of_messages; ?></h3>
               <p class="text-gray-600 text-sm mb-4">Total messages</p>
               <a href="messages.php" class="inline-flex items-center text-yellow-600 hover:text-yellow-700 font-semibold">
                  View Messages
                  <i class="fas fa-arrow-right ml-2 text-sm"></i>
               </a>
            </div>
            <div class="h-2 bg-gradient-to-r from-yellow-400 to-orange-500"></div>
         </div>
         
         <!-- Reviews Card -->
         <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all dashboard-card">
            <div class="p-6">
               <div class="flex items-center justify-between mb-4">
                  <div class="p-3 bg-teal-100 rounded-xl">
                     <i class="fas fa-star text-2xl text-teal-600"></i>
                  </div>
               </div>
               <?php
                  $select_reviews = $conn->prepare("SELECT COUNT(DISTINCT product_id) as count FROM `reviews`");
                  $select_reviews->execute();
                  $reviews_count = $select_reviews->fetch(PDO::FETCH_ASSOC);
               ?>
               <h3 class="text-3xl font-bold text-gray-900 mb-2"><?= $reviews_count['count']; ?></h3>
               <p class="text-gray-600 text-sm mb-4">Products with reviews</p>
               <a href="reviews.php" class="inline-flex items-center text-teal-600 hover:text-teal-700 font-semibold">
                  View Reviews
                  <i class="fas fa-arrow-right ml-2 text-sm"></i>
               </a>
            </div>
            <div class="h-2 bg-gradient-to-r from-teal-400 to-cyan-500"></div>
         </div>
         
      </div>
      
      <!-- Charts Section -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
          <!-- Sales Chart --> 
         <div class="bg-white rounded-2xl shadow-lg p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
               <i class="fas fa-chart-line text-indigo-600 mr-2"></i>
               Weekly Sales Overview
            </h3>
            <canvas id="salesChart" height="200"></canvas>
         </div>
         
         <!-- Recent Orders -->
         <div class="bg-white rounded-2xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-4">
               <h3 class="text-xl font-bold text-gray-900 flex items-center">
                  <i class="fas fa-clock text-orange-600 mr-2"></i>
                  Recent Orders
               </h3>
               <a href="placed_orders.php" class="text-sm text-indigo-600 hover:text-indigo-700 font-semibold">View All</a>
            </div>
            <div class="space-y-3">
               <?php
               $recent_orders = $conn->prepare("SELECT * FROM `orders` ORDER BY placed_on DESC LIMIT 5");
               $recent_orders->execute();
               while($order = $recent_orders->fetch(PDO::FETCH_ASSOC)):
               ?>
               <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl hover:bg-gray-100 transition-all">
                  <div class="flex items-center">
                     <div class="w-10 h-10 <?= $order['payment_status'] == 'completed' ? 'bg-green-100' : 'bg-yellow-100' ?> rounded-full flex items-center justify-center">
                        <i class="fas <?= $order['payment_status'] == 'completed' ? 'fa-check-circle text-green-600' : 'fa-clock text-yellow-600' ?>"></i>
                     </div>
                     <div class="ml-3">
                        <p class="font-semibold text-gray-900">Order #<?= $order['id']; ?></p>
                        <p class="text-xs text-gray-500"><?= date('M d, Y h:i A', strtotime($order['placed_on'])); ?></p>
                     </div>
                  </div>
                  <div class="text-right">
                     <p class="font-bold text-indigo-600">Rs. <?= number_format($order['total_price']); ?></p>
                     <span class="text-xs px-2 py-1 <?= $order['payment_status'] == 'completed' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' ?> rounded-full">
                        <?= ucfirst($order['payment_status']); ?>
                     </span>
                  </div>
               </div>
               <?php endwhile; ?>
            </div>
         </div>
      </div> 
      
      <!-- Quick Actions -->
      <div class="bg-white rounded-2xl shadow-lg p-6">
         <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-bolt text-yellow-500 mr-2"></i>
            Quick Actions
         </h3>
         <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="products.php?add" class="p-4 bg-gradient-to-br from-indigo-50 to-purple-50 rounded-xl text-center hover:shadow-md transition-all group">
               <div class="w-12 h-12 mx-auto mb-3 bg-gradient-to-br from-indigo-400 to-purple-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fas fa-plus text-xl text-white"></i>
               </div>
               <p class="font-semibold text-gray-900">Add Product</p>
               <p class="text-xs text-gray-500">New dish</p>
            </a>
            
            <a href="placed_orders.php" class="p-4 bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl text-center hover:shadow-md transition-all group">
               <div class="w-12 h-12 mx-auto mb-3 bg-gradient-to-br from-green-400 to-emerald-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fas fa-truck text-xl text-white"></i>
               </div>
               <p class="font-semibold text-gray-900">Process Orders</p>
               <p class="text-xs text-gray-500">Pending orders</p>
            </a>
            
            <a href="messages.php" class="p-4 bg-gradient-to-br from-yellow-50 to-orange-50 rounded-xl text-center hover:shadow-md transition-all group">
               <div class="w-12 h-12 mx-auto mb-3 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fas fa-reply text-xl text-white"></i>
               </div>
               <p class="font-semibold text-gray-900">Reply Messages</p>
               <p class="text-xs text-gray-500">Customer support</p>
            </a>
            
            <a href="admin_accounts.php?add" class="p-4 bg-gradient-to-br from-pink-50 to-rose-50 rounded-xl text-center hover:shadow-md transition-all group">
               <div class="w-12 h-12 mx-auto mb-3 bg-gradient-to-br from-pink-400 to-rose-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fas fa-user-shield text-xl text-white"></i>
               </div>
               <p class="font-semibold text-gray-900">Add Admin</p>
               <p class="text-xs text-gray-500">New administrator</p>
            </a>
         </div>
      </div>
      
   </div>
</section>

<!-- Custom JS for Charts -->
<script>
// Sales Chart
const ctx = document.getElementById('salesChart').getContext('2d');
const salesChart = new Chart(ctx, {
   type: 'line',
   data: {
      labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
      datasets: [{
         label: 'Sales (Rs.)',
         data: [12000, 19000, 15000, 25000, 22000, 30000, 28000],
         borderColor: '#4f46e5',
         backgroundColor: 'rgba(79, 70, 229, 0.1)',
         borderWidth: 3,
         fill: true,
         tension: 0.4,
         pointBackgroundColor: '#4f46e5',
         pointBorderColor: '#fff',
         pointBorderWidth: 2,
         pointRadius: 5,
         pointHoverRadius: 7
      }]
   },
   options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
         legend: {
            display: false
         },
         tooltip: {
            backgroundColor: '#1f2937',
            titleColor: '#f3f4f6',
            bodyColor: '#d1d5db',
            padding: 12,
            cornerRadius: 8
         }
      },
      scales: {
         y: {
            beginAtZero: true,
            grid: {
               color: '#e5e7eb'
            },
            ticks: {
               callback: function(value) {
                  return 'Rs. ' + value;
               }
            }
         },
         x: {
            grid: {
               display: false
            }
         }
      }
   }
});
</script>

<!-- custom js file link  -->
<script src="../js/admin_script.js"></script>

</body>
</html>