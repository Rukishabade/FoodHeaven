<?php
include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'] ?? '';

if(!isset($admin_id)){
   header('location:admin_login.php');
   exit();
};

if(isset($_POST['update_payment'])){

   $order_id = $_POST['order_id'];
   $payment_status = $_POST['payment_status'];
   
   // Get order details
   $get_order = $conn->prepare("SELECT user_id, name, email, number FROM `orders` WHERE id = ?");
   $get_order->execute([$order_id]);
   $order_details = $get_order->fetch(PDO::FETCH_ASSOC);
   
   $update_status = $conn->prepare("UPDATE `orders` SET payment_status = ? WHERE id = ?");
   $update_status->execute([$payment_status, $order_id]);
   
   // If payment is completed, send message to user
   if($payment_status == 'completed'){
      // Get the order details including all products
      $order_details_full = $conn->prepare("SELECT * FROM `orders` WHERE id = ?");
      $order_details_full->execute([$order_id]);
      $order = $order_details_full->fetch(PDO::FETCH_ASSOC);
      
      $user_message = " ";
      $admin_reply = "Your order have been placed successfully! Your order is being prepared and will be delivered soon. Thank you for your order!";
      
      // Store order details with all product info
      $order_info = json_encode(['order_id' => $order_id, 'total_products' => $order['total_products']]);
      $insert_message = $conn->prepare("INSERT INTO `messages` (user_id, name, email, number, message, admin_reply) VALUES (?, ?, ?, ?, ?, ?)");
      $insert_message->execute([$order_details['user_id'], $order_details['name'], $order_details['email'], $order_details['number'], $order_info, $admin_reply]);
   }
   
   $message[] = 'payment status updated!';
}

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   $delete_order = $conn->prepare("DELETE FROM `orders` WHERE id = ?");
   $delete_order->execute([$delete_id]);
   header('location:placed_orders.php');
   exit();
}

// Get order statistics
$total_orders = $conn->query("SELECT COUNT(*) as count FROM `orders`")->fetch(PDO::FETCH_ASSOC);
$pending_orders = $conn->query("SELECT COUNT(*) as count FROM `orders` WHERE payment_status = 'pending'")->fetch(PDO::FETCH_ASSOC);
$completed_orders = $conn->query("SELECT COUNT(*) as count FROM `orders` WHERE payment_status = 'completed'")->fetch(PDO::FETCH_ASSOC);
$total_revenue = $conn->query("SELECT SUM(total_price) as total FROM `orders` WHERE payment_status = 'completed'")->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Manage Orders | Admin</title>

   <!-- Tailwind CSS -->
   <script src="https://cdn.tailwindcss.com"></script>
   
   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   
   <!-- Google Fonts -->
   <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
   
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
      
      .order-card {
         animation: slideIn 0.5s ease forwards;
         transition: all 0.3s ease;
      }
      
      .order-card:hover {
         transform: translateY(-5px);
         box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
      }
      
      /* Status badges */
      .status-badge {
         padding: 0.25rem 0.75rem;
         border-radius: 9999px;
         font-size: 0.75rem;
         font-weight: 600;
         display: inline-flex;
         align-items: center;
      }
      
      .status-pending {
         background: linear-gradient(135deg, #fef3c7, #fde68a);
         color: #92400e;
      }
      
      .status-completed {
         background: linear-gradient(135deg, #d1fae5, #a7f3d0);
         color: #065f46;
      }
      
      /* Filter buttons */
      .filter-btn {
         transition: all 0.3s ease;
      }
      
      .filter-btn.active {
         background: linear-gradient(135deg, #6366f1, #8b5cf6);
         color: white;
         border-color: transparent;
      }
   </style>
</head>
<body class="bg-gray-50">

<?php include '../components/admin_header.php' ?>

<!-- Page Header -->
<div class="bg-gradient-to-r from-indigo-600 to-purple-600 py-8 px-4">
   <div class="max-w-7xl mx-auto">
      <div class="flex flex-col md:flex-row md:items-center md:justify-between">
         <div>
            <h1 class="text-3xl font-bold text-white mb-2">Manage Orders</h1>
            <p class="text-indigo-100">View and process all customer orders</p>
         </div>
         <div class="mt-4 md:mt-0 flex gap-3">
            <span class="px-4 py-2 bg-white/20 backdrop-blur-sm text-white rounded-xl text-sm flex items-center">
               <i class="fas fa-chart-line mr-2"></i>
               Total Revenue: Rs. <?= number_format($total_revenue['total'] ?? 0); ?>
            </span>
         </div>
      </div>
   </div>
</div>

<!-- Stats Cards -->
<div class="max-w-7xl mx-auto px-4 -mt-6">
   <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
      <div class="bg-white rounded-xl shadow-lg p-6 animate__animated animate__fadeInUp">
         <div class="flex items-center">
            <div class="p-3 bg-indigo-100 rounded-xl">
               <i class="fas fa-shopping-bag text-2xl text-indigo-600"></i>
            </div>
            <div class="ml-4">
               <p class="text-sm text-gray-500">Total Orders</p>
               <h3 class="text-2xl font-bold text-gray-900"><?= $total_orders['count']; ?></h3>
            </div>
         </div>
      </div>
      
      <div class="bg-white rounded-xl shadow-lg p-6 animate__animated animate__fadeInUp animate__delay-1s">
         <div class="flex items-center">
            <div class="p-3 bg-yellow-100 rounded-xl">
               <i class="fas fa-clock text-2xl text-yellow-600"></i>
            </div>
            <div class="ml-4">
               <p class="text-sm text-gray-500">Pending</p>
               <h3 class="text-2xl font-bold text-gray-900"><?= $pending_orders['count']; ?></h3>
            </div>
         </div>
      </div>
      
      <div class="bg-white rounded-xl shadow-lg p-6 animate__animated animate__fadeInUp animate__delay-2s">
         <div class="flex items-center">
            <div class="p-3 bg-green-100 rounded-xl">
               <i class="fas fa-check-circle text-2xl text-green-600"></i>
            </div>
            <div class="ml-4">
               <p class="text-sm text-gray-500">Completed</p>
               <h3 class="text-2xl font-bold text-gray-900"><?= $completed_orders['count']; ?></h3>
            </div>
         </div>
      </div>
      
      <div class="bg-white rounded-xl shadow-lg p-6 animate__animated animate__fadeInUp animate__delay-3s">
         <div class="flex items-center">
            <div class="p-3 bg-purple-100 rounded-xl">
               <i class="fas fa-rupee-sign text-2xl text-purple-600"></i>
            </div>
            <div class="ml-4">
               <p class="text-sm text-gray-500">Revenue</p>
               <h3 class="text-2xl font-bold text-gray-900">Rs. <?= number_format($total_revenue['total'] ?? 0); ?></h3>
            </div>
         </div>
      </div>
   </div>
</div>

<!-- Filter Tabs -->
<div class="max-w-7xl mx-auto px-4 mb-6">
   <div class="flex flex-wrap gap-2">
      <button class="filter-btn active px-6 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold rounded-xl hover:shadow-lg transition-all" data-filter="all">
         All Orders
      </button>
      <button class="filter-btn px-6 py-2 bg-white text-gray-700 font-semibold rounded-xl hover:bg-gray-100 transition-all border border-gray-200" data-filter="pending">
         Pending
      </button>
      <button class="filter-btn px-6 py-2 bg-white text-gray-700 font-semibold rounded-xl hover:bg-gray-100 transition-all border border-gray-200" data-filter="completed">
         Completed
      </button>
   </div>
</div>

<!-- Orders Grid -->
<section class="py-8 px-4">
   <div class="max-w-7xl mx-auto">
      
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6" id="ordersGrid">
         
         <?php
         $select_orders = $conn->prepare("SELECT * FROM `orders` ORDER BY placed_on DESC");
         $select_orders->execute();
         if($select_orders->rowCount() > 0){
            while($fetch_orders = $select_orders->fetch(PDO::FETCH_ASSOC)){
               $status_class = $fetch_orders['payment_status'] == 'completed' ? 'status-completed' : 'status-pending';
               $status_icon = $fetch_orders['payment_status'] == 'completed' ? 'fa-check-circle' : 'fa-clock';
         ?>
         <div class="order-card bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all" data-status="<?= $fetch_orders['payment_status']; ?>">
            <!-- Order Header -->
            <div class="bg-gradient-to-r from-indigo-50 to-purple-50 px-6 py-4 border-b border-gray-200">
               <div class="flex items-center justify-between">
                  <div>
                     <span class="text-sm text-gray-500">Order #<?= $fetch_orders['id']; ?></span>
                     <h3 class="text-lg font-bold text-gray-900"><?= date('M d, Y h:i A', strtotime($fetch_orders['placed_on'])); ?></h3>
                  </div>
                  <span class="status-badge <?= $status_class; ?>">
                     <i class="fas <?= $status_icon; ?> mr-1"></i>
                     <?= ucfirst($fetch_orders['payment_status']); ?>
                  </span>
               </div>
            </div>
            
            <!-- Order Details -->
            <div class="p-6">
               <!-- Customer Info -->
               <div class="grid grid-cols-2 gap-4 mb-4">
                  <div class="flex items-center space-x-2">
                     <i class="fas fa-user text-indigo-500 w-4"></i>
                     <span class="text-sm text-gray-700"><?= htmlspecialchars($fetch_orders['name']); ?></span>
                  </div>
                  <div class="flex items-center space-x-2">
                     <i class="fas fa-phone text-indigo-500 w-4"></i>
                     <span class="text-sm text-gray-700"><?= htmlspecialchars($fetch_orders['number']); ?></span>
                  </div>
                  <div class="flex items-center space-x-2 col-span-2">
                     <i class="fas fa-envelope text-indigo-500 w-4"></i>
                     <span class="text-sm text-gray-700 truncate"><?= htmlspecialchars($fetch_orders['email']); ?></span>
                  </div>
               </div>
               
               <!-- User ID & Payment Method -->
               <div class="grid grid-cols-2 gap-4 mb-4">
                  <div class="bg-gray-50 rounded-xl p-3">
                     <p class="text-xs text-gray-500 mb-1">User ID</p>
                     <p class="text-sm font-semibold text-gray-900">#<?= $fetch_orders['user_id']; ?></p>
                  </div>
                  <div class="bg-gray-50 rounded-xl p-3">
                     <p class="text-xs text-gray-500 mb-1">Payment Method</p>
                     <p class="text-sm font-semibold text-gray-900 capitalize"><?= str_replace('_', ' ', $fetch_orders['method']); ?></p>
                  </div>
               </div>
               
               <!-- Delivery Address -->
               <!-- Delivery Address -->
<div class="mb-4 p-3 bg-gray-50 rounded-xl">
   <div class="flex items-start space-x-2">
      <i class="fas fa-map-marker-alt text-indigo-500 mt-1"></i>
      <div>
         <p class="text-xs text-gray-500 mb-1">Delivery Address</p>
         <p class="text-sm text-gray-700"><?= htmlspecialchars($fetch_orders['address']); ?></p>

         <!-- ✅ VIEW MAP BUTTON -->
         <a href="view_map.php?user_id=<?= $fetch_orders['user_id']; ?>" 
         class="inline-block mt-2 bg-blue-500 text-white px-3 py-1 rounded text-xs hover:bg-blue-600">
         📍 View Map
         </a>

      </div>
   </div>
</div>
               
               <!-- Order Items -->
               <div class="mb-4 p-3 bg-indigo-50 rounded-xl">
                  <p class="text-xs text-indigo-500 mb-2 flex items-center">
                     <i class="fas fa-shopping-bag mr-1"></i>
                     Order Items
                  </p>
                  <p class="text-sm text-gray-700"><?= htmlspecialchars($fetch_orders['total_products']); ?></p>
               </div>
               
               <!-- Total Price -->
               <div class="flex items-center justify-between mb-4 p-3 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl">
                  <span class="text-sm font-semibold text-white">Total Amount</span>
                  <span class="text-xl font-bold text-white">Rs. <?= number_format($fetch_orders['total_price']); ?></span>
               </div>
               
               <!-- Update Form -->
               <form action="" method="POST" class="space-y-4">
                  <input type="hidden" name="order_id" value="<?= $fetch_orders['id']; ?>">
                  
                  <div class="space-y-2">
                     <label class="block text-sm font-semibold text-gray-700">
                        <i class="fas fa-credit-card mr-2 text-indigo-500"></i>
                        Payment Status
                     </label>
                     <select name="payment_status" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all outline-none">
                        <?php if($fetch_orders['payment_status'] == 'pending'): ?>
                           <option value="pending" selected>⏳ Pending</option>
                           <option value="completed">✅ Completed</option>
                        <?php elseif($fetch_orders['payment_status'] == 'completed'): ?>
                           <option value="completed" selected>✅ Completed</option>
                           <option value="pending">⏳ Pending</option>
                        <?php else: ?>
                           <option value="" selected disabled><?= ucfirst($fetch_orders['payment_status']); ?></option>
                           <option value="pending">⏳ Pending</option>
                           <option value="completed">✅ Completed</option>
                        <?php endif; ?>
                     </select>
                  </div>
                  
                  <div class="flex gap-3">
                     <button type="submit" name="update_payment" class="flex-1 px-4 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-semibold rounded-xl hover:from-indigo-600 hover:to-purple-700 transition-all transform hover:scale-105">
                        <i class="fas fa-sync-alt mr-2"></i>
                        Update
                     </button>
                     <a href="placed_orders.php?delete=<?= $fetch_orders['id']; ?>" 
                        onclick="return confirm('Delete this order? This action cannot be undone.');" 
                        class="px-4 py-3 bg-red-500 text-white font-semibold rounded-xl hover:bg-red-600 transition-all transform hover:scale-105">
                        <i class="fas fa-trash-alt"></i>
                     </a>
                  </div>
               </form>
            </div>
            
            <!-- Order Footer -->
            <div class="px-6 py-3 bg-gray-50 border-t border-gray-200">
               <div class="flex items-center justify-between text-xs text-gray-500">
                  <span><i class="fas fa-clock mr-1"></i> Order placed: <?= date('M d, Y', strtotime($fetch_orders['placed_on'])); ?></span>
                  <span><i class="fas fa-hashtag mr-1"></i> ID: <?= $fetch_orders['id']; ?></span>
               </div>
            </div>
         </div>
         <?php
            }
         } else {
            echo '
            <div class="col-span-full text-center py-16">
               <div class="bg-white rounded-3xl shadow-2xl p-12 max-w-md mx-auto">
                  <div class="w-32 h-32 mx-auto mb-6 bg-gradient-to-br from-indigo-400 to-purple-500 rounded-full flex items-center justify-center">
                     <i class="fas fa-shopping-bag text-5xl text-white"></i>
                  </div>
                  <h2 class="text-3xl font-bold text-gray-900 mb-4">No Orders Yet</h2>
                  <p class="text-gray-600 mb-8">There are no orders in the system at the moment.</p>
                  <a href="dashboard.php" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-semibold rounded-xl hover:from-indigo-600 hover:to-purple-700 transition-all">
                     <i class="fas fa-tachometer-alt mr-2"></i>
                     Back to Dashboard
                  </a>
               </div>
            </div>';
         }
         ?>
         
      </div>
      
      <!-- Export Button -->
      <?php if($select_orders->rowCount() > 0): ?>
      <div class="flex justify-end mt-8">
         <button onclick="exportOrders()" class="px-6 py-3 bg-green-500 text-white font-semibold rounded-xl hover:bg-green-600 transition-all transform hover:scale-105 flex items-center">
            <i class="fas fa-file-excel mr-2"></i>
            Export Orders
         </button>
      </div>
      <?php endif; ?>
      
   </div>
</section>

<!-- custom js file link  -->
<script src="../js/admin_script.js"></script>

<script>
// Filter functionality
const filterButtons = document.querySelectorAll('.filter-btn');
const orderCards = document.querySelectorAll('.order-card');

filterButtons.forEach(button => {
   button.addEventListener('click', function() {
      // Update active button
      filterButtons.forEach(btn => btn.classList.remove('active'));
      this.classList.add('active');
      
      const filter = this.dataset.filter;
      
      // Filter cards
      orderCards.forEach(card => {
         if(filter === 'all') {
            card.style.display = 'block';
         } else {
            const status = card.dataset.status;
            if(status === filter) {
               card.style.display = 'block';
            } else {
               card.style.display = 'none';
            }
         }
      });
   });
});

// Export function (mock - you can implement actual export)
function exportOrders() {
   alert('Export functionality would download orders as CSV/Excel');
   
   // Show toast notification
   const toast = document.createElement('div');
   toast.className = 'fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-xl shadow-lg z-50 animate-slideIn';
   toast.innerHTML = '<i class="fas fa-check-circle mr-2"></i> Orders exported successfully!';
   document.body.appendChild(toast);
   
   setTimeout(() => {
      toast.remove();
   }, 3000);
}

// Confirm delete with better UI
document.querySelectorAll('a[href*="delete"]').forEach(link => {
   link.addEventListener('click', function(e) {
      if(!confirm('⚠️ Delete this order?\n\nThis action cannot be undone!')) {
         e.preventDefault();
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
   
   .filter-btn.active {
      background: linear-gradient(135deg, #6366f1, #8b5cf6);
      color: white;
   }
`;
document.head.appendChild(style);
</script>

</body>
</html>