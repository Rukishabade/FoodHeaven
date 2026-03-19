<?php
include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
   header('location:home.php');
   exit();
};

// Get message statistics
$total_messages = $conn->prepare("SELECT COUNT(*) as count FROM `messages` WHERE user_id = ?");
$total_messages->execute([$user_id]);
$total_count = $total_messages->fetch(PDO::FETCH_ASSOC);

$unread_replies = $conn->prepare("SELECT COUNT(*) as count FROM `messages` WHERE user_id = ? AND admin_reply IS NOT NULL AND reply_read = 0");
$unread_replies->execute([$user_id]);
$unread_count = $unread_replies->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>My Messages | Home Plate</title>

   <!-- Tailwind CSS -->
   <script src="https://cdn.tailwindcss.com"></script>
   
   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   
   <!-- Google Fonts -->
   <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
   
   <!-- Animate.css -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
   
   <style>
      * {
         font-family: 'Poppins', sans-serif;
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
      
      .message-card {
         animation: slideIn 0.5s ease forwards;
         transition: all 0.3s ease;
      }
      
      .message-card:hover {
         transform: translateY(-5px);
         box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
      }
      
      /* Reply badge animation */
      .new-reply-badge {
         animation: pulse 2s infinite;
      }
      
      @keyframes pulse {
         0% { transform: scale(1); }
         50% { transform: scale(1.05); }
         100% { transform: scale(1); }
      }
      
      /* Star rating for order items */
      .product-link {
         transition: all 0.3s ease;
      }
      
      .product-link:hover {
         transform: translateY(-2px);
         box-shadow: 0 10px 15px -3px rgba(249, 115, 22, 0.3);
      }
   </style>
</head>
<body class="bg-gray-50">
   
<?php include 'components/user_header.php'; ?>

<!-- Page Header with Gradient -->
<section class="relative bg-gradient-to-r from-orange-500 to-red-600 py-16 overflow-hidden">
   <!-- Animated Background -->
   <div class="absolute inset-0 opacity-10">
      <div class="absolute top-0 left-0 w-64 h-64 bg-white rounded-full -translate-x-1/2 -translate-y-1/2 animate-pulse"></div>
      <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full translate-x-1/3 translate-y-1/3 animate-pulse delay-1000"></div>
   </div>
   
   <!-- Floating Icons -->
   <div class="absolute inset-0 overflow-hidden">
      <i class="fas fa-envelope absolute top-20 left-1/4 text-6xl text-white opacity-10 transform rotate-12 animate-bounce"></i>
      <i class="fas fa-reply absolute bottom-20 right-1/4 text-7xl text-white opacity-10 transform -rotate-12 animate-pulse" style="animation-delay: 1s;"></i>
      <i class="fas fa-bell absolute top-40 right-1/3 text-5xl text-white opacity-10 animate-spin"></i>
   </div>
   
   <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <!-- Breadcrumb -->
      <div class="flex items-center justify-center space-x-2 text-sm mb-4 text-white/90">
         <a href="home.php" class="hover:text-white transition-colors">
            <i class="fas fa-home mr-1"></i>Home
         </a>
         <i class="fas fa-chevron-right text-xs"></i>
         <span class="text-white font-semibold">My Messages</span>
      </div>
      
      <!-- Title -->
      <h1 class="text-5xl md:text-6xl font-extrabold text-white mb-4 animate__animated animate__fadeInDown">
         My <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-white">Messages</span>
      </h1>
      
      <p class="text-xl text-white/90 max-w-2xl mx-auto">
         View all your conversations and admin replies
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
         <!-- Total Messages -->
         <div class="bg-white rounded-2xl shadow-xl p-6 text-center hover:shadow-2xl transition-all transform hover:-translate-y-2 group">
            <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-orange-400 to-red-500 rounded-2xl rotate-45 group-hover:rotate-90 transition-all duration-500 flex items-center justify-center">
               <i class="fas fa-envelope text-2xl text-white -rotate-45 group-hover:rotate-0 transition-all duration-500"></i>
            </div>
            <h3 class="text-3xl font-bold text-gray-900 mb-2"><?= $total_count['count']; ?></h3>
            <p class="text-gray-600">Total Messages</p>
         </div>
         
         <!-- Unread Replies -->
         <div class="bg-white rounded-2xl shadow-xl p-6 text-center hover:shadow-2xl transition-all transform hover:-translate-y-2 group">
            <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-green-400 to-emerald-500 rounded-2xl rotate-45 group-hover:rotate-90 transition-all duration-500 flex items-center justify-center">
               <i class="fas fa-reply text-2xl text-white -rotate-45 group-hover:rotate-0 transition-all duration-500"></i>
            </div>
            <h3 class="text-3xl font-bold text-gray-900 mb-2"><?= $unread_count['count']; ?></h3>
            <p class="text-gray-600">New Replies</p>
            <?php if($unread_count['count'] > 0): ?>
            <span class="inline-block mt-2 px-3 py-1 bg-green-100 text-green-600 text-xs font-semibold rounded-full new-reply-badge">
                <i class="fas fa-bell mr-1"></i> <?= $unread_count['count']; ?> unread
            </span>
            <?php endif; ?>
         </div>
         
         <!-- Contact Support -->
         <div class="bg-white rounded-2xl shadow-xl p-6 text-center hover:shadow-2xl transition-all transform hover:-translate-y-2 group">
            <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-blue-400 to-indigo-500 rounded-2xl rotate-45 group-hover:rotate-90 transition-all duration-500 flex items-center justify-center">
               <i class="fas fa-headset text-2xl text-white -rotate-45 group-hover:rotate-0 transition-all duration-500"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Need Help?</h3>
            <a href="contact.php" class="inline-block text-blue-500 hover:text-blue-600 font-semibold">
                Contact Support <i class="fas fa-arrow-right ml-1"></i>
            </a>
         </div>
      </div>
   </div>
</section>

<!-- Messages Section -->
<section class="py-12 px-4">
   <div class="max-w-5xl mx-auto">
      
      <!-- Filter Tabs -->
      <div class="flex flex-wrap justify-center gap-3 mb-8">
         <button class="filter-btn active px-6 py-2 bg-gradient-to-r from-orange-500 to-red-600 text-white font-semibold rounded-full hover:shadow-lg transition-all" data-filter="all">
            All Messages
         </button>
         <button class="filter-btn px-6 py-2 bg-white text-gray-700 font-semibold rounded-full hover:bg-gray-100 transition-all border border-gray-200" data-filter="replied">
            Replied
         </button>
         <button class="filter-btn px-6 py-2 bg-white text-gray-700 font-semibold rounded-full hover:bg-gray-100 transition-all border border-gray-200" data-filter="pending">
            Pending
         </button>
      </div>
      
      <!-- Messages Grid -->
      <div class="space-y-6" id="messagesGrid">
         
         <?php
         if($user_id == ''){
            echo '
            <div class="text-center py-16">
               <div class="bg-white rounded-3xl shadow-2xl p-12 max-w-md mx-auto">
                  <div class="w-32 h-32 mx-auto mb-6 bg-gradient-to-br from-orange-400 to-red-500 rounded-full flex items-center justify-center">
                     <i class="fas fa-user-lock text-5xl text-white"></i>
                  </div>
                  <h2 class="text-3xl font-bold text-gray-900 mb-4">Please Login</h2>
                  <p class="text-gray-600 mb-8">You need to be logged in to view your messages.</p>
                  <a href="login.php" class="inline-block px-8 py-4 bg-gradient-to-r from-orange-500 to-red-600 text-white font-bold rounded-xl hover:from-orange-600 hover:to-red-700 transition-all transform hover:scale-105 shadow-lg">
                     <i class="fas fa-sign-in-alt mr-2"></i>Login Now
                  </a>
               </div>
            </div>';
         } else {
            // Mark all replies as read
            $mark_read = $conn->prepare("UPDATE `messages` SET reply_read = 1 WHERE user_id = ? AND admin_reply IS NOT NULL");
            $mark_read->execute([$user_id]);
            
            // FIXED: Changed ORDER BY to use the correct column name
            $select_messages = $conn->prepare("SELECT * FROM `messages` WHERE user_id = ? ORDER BY 
               CASE WHEN admin_reply IS NULL THEN 0 ELSE 1 END, 
               id DESC"); // Changed from created_at to id
            $select_messages->execute([$user_id]);
            
            if($select_messages->rowCount() > 0){
               while($fetch_messages = $select_messages->fetch(PDO::FETCH_ASSOC)){
                  // Check if message is JSON (order message)
                  $is_order_message = false;
                  $order_info = null;
                  $decoded = json_decode($fetch_messages['message'], true);
                  if(is_array($decoded) && isset($decoded['total_products'])){
                     $is_order_message = true;
                     $order_info = $decoded;
                  }
                  
                  $has_reply = !empty($fetch_messages['admin_reply']);
         ?>
         <div class="message-card bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all <?= $has_reply ? 'border-l-4 border-green-500' : ''; ?>" data-status="<?= $has_reply ? 'replied' : 'pending'; ?>">
            <!-- Message Header -->
            <div class="bg-gradient-to-r from-orange-50 to-red-50 px-6 py-4 border-b border-gray-200">
               <div class="flex items-center justify-between">
                  <div class="flex items-center space-x-3">
                     <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-600 rounded-full flex items-center justify-center">
                        <span class="text-white font-bold text-lg">
                           <?= strtoupper(substr($fetch_messages['name'], 0, 1)); ?>
                        </span>
                     </div>
                     <div>
                        <h3 class="font-bold text-gray-900"><?= htmlspecialchars($fetch_messages['name']); ?></h3>
                        <p class="text-xs text-gray-500">
                            <i class="far fa-calendar mr-1"></i> <?= date('d M Y', strtotime($fetch_messages['created_at'] ?? 'now')); ?>
                        </p>
                     </div>
                  </div>
                  <?php if($has_reply): ?>
                  <span class="px-4 py-2 bg-green-100 text-green-600 text-sm font-semibold rounded-full flex items-center">
                     <i class="fas fa-check-circle mr-1"></i> Replied
                  </span>
                  <?php else: ?>
                  <span class="px-4 py-2 bg-yellow-100 text-yellow-600 text-sm font-semibold rounded-full flex items-center">
                     <i class="fas fa-clock mr-1"></i> Pending
                  </span>
                  <?php endif; ?>
               </div>
            </div>
            
            <!-- Message Body -->
            <div class="p-6">
               <!-- Contact Info -->
               <div class="grid grid-cols-2 gap-4 mb-4">
                  <div class="flex items-center text-sm text-gray-600">
                     <i class="fas fa-envelope text-orange-500 w-4 mr-2"></i>
                     <span class="truncate"><?= htmlspecialchars($fetch_messages['email']); ?></span>
                  </div>
                  <div class="flex items-center text-sm text-gray-600">
                     <i class="fas fa-phone text-orange-500 w-4 mr-2"></i>
                     <span><?= htmlspecialchars($fetch_messages['number']); ?></span>
                  </div>
               </div>
               
               <!-- Message Content -->
               <?php if(!$is_order_message): ?>
               <div class="mb-4 p-4 bg-gray-50 rounded-xl">
                  <p class="text-sm font-semibold text-gray-700 mb-2 flex items-center">
                     <i class="fas fa-comment text-orange-500 mr-2"></i>
                     Your Message:
                  </p>
                  <p class="text-gray-600"><?= nl2br(htmlspecialchars($fetch_messages['message'])); ?></p>
               </div>
               <?php endif; ?>
               
               <!-- Admin Reply Section -->
               <?php if($has_reply): ?>
               <div class="mt-4 p-5 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-200">
                  <div class="flex items-start">
                     <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-reply text-white"></i>
                     </div>
                     <div class="ml-3 flex-1">
                        <div class="flex items-center justify-between mb-2">
                           <h4 class="font-semibold text-green-700">Admin Response</h4>
                           <?php if(!empty($fetch_messages['replied_at'])): ?>
                           <span class="text-xs text-gray-500">
                              <i class="far fa-clock mr-1"></i> <?= date('d M Y, h:i A', strtotime($fetch_messages['replied_at'])); ?>
                           </span>
                           <?php endif; ?>
                        </div>
                        <p class="text-gray-700"><?= nl2br(htmlspecialchars($fetch_messages['admin_reply'])); ?></p>
                        
                        <?php if($is_order_message && stripos($fetch_messages['admin_reply'], 'order') !== false): 
                           // Extract product names from total_products string
                           $products_string = $order_info['total_products'];
                           $products = explode(',', $products_string);
                           
                           if(!empty($products)):
                        ?>
                        <div class="mt-4 pt-4 border-t border-green-200">
                           <p class="text-sm font-semibold text-gray-700 mb-3 flex items-center">
                              <i class="fas fa-star text-yellow-500 mr-2"></i>
                              Rate your ordered items:
                           </p>
                           <div class="flex flex-wrap gap-2">
                              <?php foreach($products as $product): 
                                 $product = trim($product);
                                 preg_match('/^([^(]+)/', $product, $name_match);
                                 if(isset($name_match[1])){
                                    $prod_name = trim($name_match[1]);
                                    $get_prod_id = $conn->prepare("SELECT id FROM `products` WHERE name LIKE ? LIMIT 1");
                                    $get_prod_id->execute(["%$prod_name%"]);
                                    if($get_prod_id->rowCount() > 0){
                                       $prod = $get_prod_id->fetch(PDO::FETCH_ASSOC);
                              ?>
                              <a href="quick_view.php?pid=<?= $prod['id']; ?>" 
                                 class="product-link inline-flex items-center px-4 py-2 bg-gradient-to-r from-orange-500 to-red-600 text-white text-sm font-semibold rounded-full hover:from-orange-600 hover:to-red-700 transition-all">
                                 <i class="fas fa-star mr-1"></i> <?= htmlspecialchars($prod_name); ?>
                              </a>
                              <?php 
                                    }
                                 }
                              endforeach; ?>
                           </div>
                        </div>
                        <?php 
                           endif;
                        endif; ?>
                     </div>
                  </div>
               </div>
               <?php else: ?>
               <div class="mt-4 p-5 bg-gradient-to-r from-yellow-50 to-orange-50 rounded-xl border border-yellow-200">
                  <div class="flex items-center">
                     <div class="w-10 h-10 bg-yellow-500 rounded-full flex items-center justify-center animate-pulse">
                        <i class="fas fa-clock text-white"></i>
                     </div>
                     <div class="ml-3">
                        <p class="text-yellow-700 font-semibold">Waiting for admin reply</p>
                        <p class="text-sm text-gray-500">We'll notify you when we respond</p>
                     </div>
                  </div>
               </div>
               <?php endif; ?>
            </div>
            
            <!-- Message Footer -->
            <div class="px-6 py-3 bg-gray-50 border-t border-gray-200 flex justify-between items-center text-xs text-gray-500">
               <span><i class="fas fa-hashtag mr-1"></i> Message ID: <?= $fetch_messages['id']; ?></span>
               <?php if(!$has_reply): ?>
               <span class="text-yellow-600"><i class="fas fa-hourglass-half mr-1"></i> Awaiting response</span>
               <?php endif; ?>
            </div>
         </div>
         <?php
               }
            } else {
               echo '
               <div class="text-center py-16">
                  <div class="bg-white rounded-3xl shadow-2xl p-12 max-w-md mx-auto">
                     <div class="w-32 h-32 mx-auto mb-6 bg-gradient-to-br from-orange-400 to-red-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-envelope-open-text text-5xl text-white"></i>
                     </div>
                     <h2 class="text-3xl font-bold text-gray-900 mb-4">No Messages Yet</h2>
                     <p class="text-gray-600 mb-8">You haven\'t sent any messages to us. Contact us if you need help!</p>
                     <a href="contact.php" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-orange-500 to-red-600 text-white font-bold rounded-xl hover:from-orange-600 hover:to-red-700 transition-all transform hover:scale-105 shadow-lg">
                        <i class="fas fa-headset mr-2"></i>
                        Contact Support
                     </a>
                  </div>
               </div>';
            }
         }
         ?>
         
      </div>
      
      <!-- Load More Button (if needed) -->
      <?php if(isset($select_messages) && $select_messages->rowCount() > 5): ?>
      <div class="text-center mt-8">
         <button id="loadMore" class="px-6 py-3 bg-white text-orange-500 font-semibold rounded-xl hover:bg-gray-100 transition-all border-2 border-orange-200">
            <i class="fas fa-chevron-down mr-2"></i>
            Load More Messages
         </button>
      </div>
      <?php endif; ?>
      
   </div>
</section>

<?php include 'components/footer.php'; ?>

<!-- Custom JavaScript -->
<script src="js/script.js"></script>

<script>
// Filter functionality
const filterButtons = document.querySelectorAll('.filter-btn');
const messageCards = document.querySelectorAll('.message-card');

filterButtons.forEach(button => {
   button.addEventListener('click', function() {
      // Update active button
      filterButtons.forEach(btn => btn.classList.remove('active'));
      this.classList.add('active');
      
      const filter = this.dataset.filter;
      
      // Filter cards
      messageCards.forEach(card => {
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

// Load more functionality (simulated)
const loadMoreBtn = document.getElementById('loadMore');
if(loadMoreBtn) {
   let itemsToShow = 5;
   const allItems = document.querySelectorAll('.message-card');
   
   allItems.forEach((item, index) => {
      if(index >= itemsToShow) {
         item.style.display = 'none';
      }
   });
   
   loadMoreBtn.addEventListener('click', function() {
      itemsToShow += 3;
      
      allItems.forEach((item, index) => {
         if(index < itemsToShow) {
            item.style.display = 'block';
            
            // Add animation
            item.style.animation = 'none';
            item.offsetHeight;
            item.style.animation = 'slideIn 0.5s ease';
         }
      });
      
      if(itemsToShow >= allItems.length) {
         loadMoreBtn.style.display = 'none';
      }
   });
}

// Add slideIn animation
const style = document.createElement('style');
style.textContent = `
   @keyframes slideIn {
      from {
         opacity: 0;
         transform: translateY(20px);
      }
      to {
         opacity: 1;
         transform: translateY(0);
      }
   }
   
   .filter-btn.active {
      background: linear-gradient(135deg, #f97316, #ef4444);
      color: white;
   }
`;
document.head.appendChild(style);
</script>

</body>
</html>