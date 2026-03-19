<?php
include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
   header('location:home.php');
};

// Get order statistics
$count_orders = $conn->prepare("SELECT 
   COUNT(*) as total,
   SUM(CASE WHEN payment_status = 'pending' THEN 1 ELSE 0 END) as pending,
   SUM(CASE WHEN payment_status = 'completed' THEN 1 ELSE 0 END) as completed
   FROM `orders` WHERE user_id = ?");
$count_orders->execute([$user_id]);
$stats = $count_orders->fetch(PDO::FETCH_ASSOC);

// Get all orders
$select_orders = $conn->prepare("SELECT * FROM `orders` WHERE user_id = ? ORDER BY id DESC");
$select_orders->execute([$user_id]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>My Orders | Home Plate</title>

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
      
      .order-card {
         animation: slideInUp 0.5s ease forwards;
      }
      
      /* Status badge pulse animation for pending */
      .status-pending {
         animation: pulse 2s infinite;
      }
      
      @keyframes pulse {
         0% { opacity: 1; }
         50% { opacity: 0.7; }
         100% { opacity: 1; }
      }
      
      /* Hover effect for order cards */
      .order-card:hover {
         transform: translateY(-5px);
         box-shadow: 0 20px 30px -10px rgba(249, 115, 22, 0.2);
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
      <i class="fas fa-truck absolute top-20 left-1/4 text-6xl text-white opacity-10 transform rotate-12 animate-bounce"></i>
      <i class="fas fa-box absolute bottom-20 right-1/4 text-7xl text-white opacity-10 transform -rotate-12 animate-pulse" style="animation-delay: 1s;"></i>
      <i class="fas fa-clock absolute top-40 right-1/3 text-5xl text-white opacity-10 animate-spin"></i>
   </div>
   
   <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <!-- Breadcrumb -->
      <div class="flex items-center justify-center space-x-2 text-sm mb-4 text-white/90">
         <a href="home.php" class="hover:text-white transition-colors">
            <i class="fas fa-home mr-1"></i>Home
         </a>
         <i class="fas fa-chevron-right text-xs"></i>
         <span class="text-white font-semibold">My Orders</span>
      </div>
      
      <!-- Title -->
      <h1 class="text-5xl md:text-7xl font-extrabold text-white mb-4 animate__animated animate__fadeInDown">
         My <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-white">Orders</span>
      </h1>
      
      <p class="text-xl text-white/90 max-w-2xl mx-auto">
         Track and manage all your food orders in one place
      </p>
   </div>
   
   <!-- Wave Separator -->
   <div class="absolute bottom-0 left-0 right-0">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 100" class="w-full h-auto">
         <path fill="#f9fafb" fill-opacity="1" d="M0,32L48,37.3C96,43,192,53,288,58.7C384,64,480,64,576,58.7C672,53,768,43,864,42.7C960,43,1056,53,1152,58.7C1248,64,1344,64,1392,64L1440,64L1440,100L1392,100C1344,100,1248,100,1152,100C1056,100,960,100,864,100C768,100,672,100,576,100C480,100,384,100,288,100C192,100,96,100,48,100L0,100Z"></path>
      </svg>
   </div>
</section>

<!-- Order Statistics -->
<?php if($stats['total'] > 0): ?>
<section class="py-8 px-4 -mt-12 relative z-10">
   <div class="max-w-7xl mx-auto">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
         <!-- Total Orders -->
         <div class="bg-white rounded-2xl shadow-xl p-6 text-center hover:shadow-2xl transition-all transform hover:-translate-y-2">
            <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-orange-400 to-red-500 rounded-2xl rotate-45 flex items-center justify-center">
               <i class="fas fa-shopping-bag text-2xl text-white -rotate-45"></i>
            </div>
            <h3 class="text-3xl font-bold text-gray-900 mb-2"><?= $stats['total']; ?></h3>
            <p class="text-gray-600">Total Orders</p>
         </div>
         
         <!-- Pending Orders -->
         <div class="bg-white rounded-2xl shadow-xl p-6 text-center hover:shadow-2xl transition-all transform hover:-translate-y-2">
            <div class="w-16 h-16 mx-auto mb-4 bg-yellow-100 rounded-2xl rotate-45 flex items-center justify-center">
               <i class="fas fa-clock text-2xl text-yellow-600 -rotate-45"></i>
            </div>
            <h3 class="text-3xl font-bold text-gray-900 mb-2"><?= $stats['pending']; ?></h3>
            <p class="text-gray-600">Pending Orders</p>
         </div>
         
         <!-- Completed Orders -->
         <div class="bg-white rounded-2xl shadow-xl p-6 text-center hover:shadow-2xl transition-all transform hover:-translate-y-2">
            <div class="w-16 h-16 mx-auto mb-4 bg-green-100 rounded-2xl rotate-45 flex items-center justify-center">
               <i class="fas fa-check-circle text-2xl text-green-600 -rotate-45"></i>
            </div>
            <h3 class="text-3xl font-bold text-gray-900 mb-2"><?= $stats['completed']; ?></h3>
            <p class="text-gray-600">Completed Orders</p>
         </div>
      </div>
   </div>
</section>
<?php endif; ?>

<!-- Orders Section -->
<section class="py-16 px-4">
   <div class="max-w-7xl mx-auto">
      
      <!-- Section Title -->
      <div class="text-center mb-12">
         <span class="inline-block px-4 py-1 mb-4 text-sm font-semibold text-orange-600 bg-orange-100 rounded-full">Order History</span>
         <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Your Order History</h2>
         <p class="text-lg text-gray-600 max-w-2xl mx-auto">Review all your past and current orders</p>
      </div>
      
      <!-- Orders Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8" id="ordersGrid">
         
         <?php
         if($select_orders->rowCount() > 0){
            while($fetch_orders = $select_orders->fetch(PDO::FETCH_ASSOC)){
               
               // Function to get status color and icon
               $status = $fetch_orders['payment_status'];
               if($status == 'pending') {
                  $status_color = 'yellow';
                  $status_bg = 'bg-yellow-100';
                  $status_text = 'text-yellow-800';
                  $status_icon = 'fa-clock';
                  $status_label = 'Pending';
               } elseif($status == 'processing') {
                  $status_color = 'blue';
                  $status_bg = 'bg-blue-100';
                  $status_text = 'text-blue-800';
                  $status_icon = 'fa-spinner';
                  $status_label = 'Processing';
               } elseif($status == 'completed') {
                  $status_color = 'green';
                  $status_bg = 'bg-green-100';
                  $status_text = 'text-green-800';
                  $status_icon = 'fa-check-circle';
                  $status_label = 'Completed';
               } elseif($status == 'cancelled') {
                  $status_color = 'red';
                  $status_bg = 'bg-red-100';
                  $status_text = 'text-red-800';
                  $status_icon = 'fa-times-circle';
                  $status_label = 'Cancelled';
               } else {
                  $status_color = 'gray';
                  $status_bg = 'bg-gray-100';
                  $status_text = 'text-gray-800';
                  $status_icon = 'fa-question-circle';
                  $status_label = $status;
               }
         ?>
         <div class="order-card bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all">
            <!-- Order Header with Status -->
            <div class="bg-gradient-to-r from-gray-50 to-white px-6 py-4 border-b border-gray-100">
               <div class="flex items-center justify-between">
                  <div>
                     <span class="text-sm text-gray-500">Order #<?= $fetch_orders['id']; ?></span>
                     <h3 class="text-lg font-bold text-gray-900"><?= date('F j, Y', strtotime($fetch_orders['placed_on'])); ?></h3>
                  </div>
                  <div class="flex items-center space-x-2">
                     <span class="px-4 py-2 <?= $status_bg; ?> <?= $status_text; ?> rounded-full text-sm font-semibold flex items-center">
                        <i class="fas <?= $status_icon; ?> mr-2"></i>
                        <?= $status_label; ?>
                     </span>
                  </div>
               </div>
            </div>
            
            <!-- Order Details -->
            <div class="p-6">
               <!-- Customer Info -->
               <div class="grid grid-cols-2 gap-4 mb-4">
                  <div class="flex items-center space-x-2">
                     <i class="fas fa-user text-orange-500"></i>
                     <span class="text-sm text-gray-600"><?= htmlspecialchars($fetch_orders['name']); ?></span>
                  </div>
                  <div class="flex items-center space-x-2">
                     <i class="fas fa-phone text-orange-500"></i>
                     <span class="text-sm text-gray-600"><?= htmlspecialchars($fetch_orders['number']); ?></span>
                  </div>
                  <div class="flex items-center space-x-2 col-span-2">
                     <i class="fas fa-envelope text-orange-500"></i>
                     <span class="text-sm text-gray-600 truncate"><?= htmlspecialchars($fetch_orders['email']); ?></span>
                  </div>
               </div>
               
               <!-- Delivery Address -->
               <div class="mb-4 p-3 bg-gray-50 rounded-xl">
                  <div class="flex items-start space-x-2">
                     <i class="fas fa-map-marker-alt text-orange-500 mt-1"></i>
                     <span class="text-sm text-gray-600"><?= htmlspecialchars($fetch_orders['address']); ?></span>
                  </div>
               </div>
               
               <!-- Order Items -->
               <div class="mb-4">
                  <h4 class="text-sm font-semibold text-gray-700 mb-2">Order Items:</h4>
                  <div class="text-sm text-gray-600 bg-gray-50 p-3 rounded-xl">
                     <?= htmlspecialchars($fetch_orders['total_products']); ?>
                  </div>
               </div>
               
            

               <!-- Payment Info & Total -->
               <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                  <div>
                     <span class="text-sm text-gray-500">Payment Method:</span>
                     <span class="text-sm font-semibold text-gray-700 ml-2">
                        <?= ucwords(str_replace('_', ' ', $fetch_orders['method'])); ?>
                     </span>
                  </div>
                  <div class="text-right">
                     <span class="text-sm text-gray-500">Total:</span>
                     <span class="text-2xl font-bold text-orange-600 ml-2">Rs. <?= $fetch_orders['total_price']; ?></span>
                  </div>
               </div>
            </div>
         </div>
         <?php
            }
         } else {
            echo '
            <div class="col-span-full text-center py-16">
               <div class="bg-white rounded-3xl shadow-2xl p-12 max-w-md mx-auto">
                  <div class="w-32 h-32 mx-auto mb-6 bg-gradient-to-br from-orange-400 to-red-500 rounded-full flex items-center justify-center">
                     <i class="fas fa-shopping-bag text-5xl text-white"></i>
                  </div>
                  <h2 class="text-3xl font-bold text-gray-900 mb-4">No Orders Yet!</h2>
                  <p class="text-gray-600 mb-8">Looks like you haven\'t placed any orders. Start exploring our delicious menu!</p>
                  <a href="menu.php" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-orange-500 to-red-600 text-white font-bold rounded-xl hover:from-orange-600 hover:to-red-700 transition-all transform hover:scale-105 shadow-lg">
                     <i class="fas fa-utensils mr-2"></i>
                     Browse Menu
                  </a>
               </div>
            </div>';
         }
         ?>
         
      </div>
   </div>
</section>



<?php include 'components/footer.php'; ?>

<!-- Custom JavaScript -->
<script src="js/script.js"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDV4RusfME-LbLAqLzRRUVuTq8dXfuVCB4"></script>
<script>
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
`;
document.head.appendChild(style);


<?php
$select_orders->execute([$user_id]); // Reset query
while($order = $select_orders->fetch(PDO::FETCH_ASSOC)):
    if($order['delivery_lat'] && $order['delivery_lng']):
?>
    // Initialize map for order <?= $order['id']; ?>
    (function() {
        const orderId = <?= $order['id']; ?>;
        const shopLat = <?= $shop_lat ?? 27.700769 ?>; // Replace with your shop latitude
        const shopLng = <?= $shop_lng ?? 85.300140 ?>; // Replace with your shop longitude
        const deliveryLat = <?= $order['delivery_lat']; ?>;
        const deliveryLng = <?= $order['delivery_lng']; ?>;
        const userLat = <?= $order['user_lat'] ?? 27.700769 ?>; // optionally store user's lat/lng
        const userLng = <?= $order['user_lng'] ?? 85.300140 ?>;

        const map = new google.maps.Map(document.getElementById("map-" + orderId), {
            center: {lat: deliveryLat, lng: deliveryLng},
            zoom: 14
        });

        const deliveryMarker = new google.maps.Marker({
            position: {lat: deliveryLat, lng: deliveryLng},
            map: map,
            label: "🚚"
        });

        const shopMarker = new google.maps.Marker({
            position: {lat: shopLat, lng: shopLng},
            map: map,
            label: "🏪"
        });

        const userMarker = new google.maps.Marker({
            position: {lat: userLat, lng: userLng},
            map: map,
            label: "🏠"
        });

        // Draw route using Directions API
        const directionsService = new google.maps.DirectionsService();
        const directionsRenderer = new google.maps.DirectionsRenderer();
        directionsRenderer.setMap(map);

        directionsService.route(
            {
                origin: {lat: deliveryLat, lng: deliveryLng},
                destination: {lat: userLat, lng: userLng},
                travelMode: 'DRIVING'
            },
            (response, status) => {
                if(status === 'OK'){
                    directionsRenderer.setDirections(response);
                    const eta = response.routes[0].legs[0].duration.text;
                    document.getElementById("eta-" + orderId).innerText = eta;
                } else {
                    document.getElementById("eta-" + orderId).innerText = "ETA unavailable";
                }
            }
        );

    })();
<?php
    endif;
endwhile;
?>
setInterval(() => {
   fetch('fetch_delivery_location.php?order_id=<?= $fetch_orders['id']; ?>')
      .then(res => res.json())
      .then(data => {
         // update map marker and ETA dynamically
      });
}, 30000); // update every 30 seconds

</script>

</body>
</html>