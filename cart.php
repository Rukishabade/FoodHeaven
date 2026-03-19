<?php
include 'components/connect.php';
session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
   header('location:home.php');
};

if(isset($_POST['delete'])){
   $cart_id = $_POST['cart_id'];
   $delete_cart_item = $conn->prepare("DELETE FROM `cart` WHERE id = ?");
   $delete_cart_item->execute([$cart_id]);
   $message[] = 'cart item deleted!';
}

if(isset($_POST['delete_all'])){
   $delete_cart_item = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
   $delete_cart_item->execute([$user_id]);
   $message[] = 'deleted all from cart!';
}

if(isset($_POST['update_qty'])){
   $cart_id = $_POST['cart_id'];
   $qty = $_POST['qty'];
   $qty = filter_var($qty, FILTER_SANITIZE_STRING);
   $update_qty = $conn->prepare("UPDATE `cart` SET quantity = ? WHERE id = ?");
   $update_qty->execute([$qty, $cart_id]);
   $message[] = 'cart quantity updated';
}

$grand_total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Shopping Cart | Home Plate</title>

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
      
      @keyframes fadeInUp {
         from {
            opacity: 0;
            transform: translateY(20px);
         }
         to {
            opacity: 1;
            transform: translateY(0);
         }
      }
      
      .cart-item {
         animation: fadeInUp 0.5s ease forwards;
      }
      
      /* Cart item hover effect */
      .cart-item:hover {
         transform: translateY(-5px);
         box-shadow: 0 20px 30px -10px rgba(249, 115, 22, 0.2);
      }
      
      /* Quantity input styling */
      input[type=number]::-webkit-inner-spin-button, 
      input[type=number]::-webkit-outer-spin-button { 
         opacity: 1;
         height: 24px;
      }
      
      /* Empty cart animation */
      .empty-cart-animation {
         animation: float 3s ease-in-out infinite;
      }
      
      @keyframes float {
         0% { transform: translateY(0px); }
         50% { transform: translateY(-10px); }
         100% { transform: translateY(0px); }
      }
   </style>
</head>
<body class="bg-gray-50">
   
<?php include 'components/user_header.php'; ?>

<!-- Page Header with Gradient -->
<section class="relative bg-gradient-to-r from-orange-500 to-red-600 py-20 overflow-hidden">
   <!-- Animated Background -->
   <div class="absolute inset-0 overflow-hidden">
      <div class="absolute -top-24 -right-24 w-96 h-96 bg-white rounded-full opacity-10 animate-pulse"></div>
      <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-white rounded-full opacity-10 animate-pulse delay-1000"></div>
   </div>
   
   <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <!-- Breadcrumb -->
      <div class="flex items-center justify-center space-x-2 text-sm mb-4 text-white/90">
         <a href="home.php" class="hover:text-white transition-colors">
            <i class="fas fa-home mr-1"></i>Home
         </a>
         <i class="fas fa-chevron-right text-xs"></i>
         <span class="text-white font-semibold">Cart</span>
      </div>
      
      <!-- Title -->
      <h1 class="text-5xl md:text-6xl font-extrabold text-white mb-4 animate__animated animate__fadeInDown">
         Your <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-white">Shopping Cart</span>
      </h1>
      
      <!-- Description -->
      <p class="text-xl text-white/90 max-w-2xl mx-auto">
         Review your items and proceed to checkout
      </p>
   </div>
   
   <!-- Wave Separator -->
   <div class="absolute bottom-0 left-0 right-0">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 100" class="w-full h-auto">
         <path fill="#f9fafb" fill-opacity="1" d="M0,32L48,37.3C96,43,192,53,288,58.7C384,64,480,64,576,58.7C672,53,768,43,864,42.7C960,43,1056,53,1152,58.7C1248,64,1344,64,1392,64L1440,64L1440,100L1392,100C1344,100,1248,100,1152,100C1056,100,960,100,864,100C768,100,672,100,576,100C480,100,384,100,288,100C192,100,96,100,48,100L0,100Z"></path>
      </svg>
   </div>
</section>

<!-- Cart Section -->
<section class="py-16 px-4">
   <div class="max-w-7xl mx-auto">
      
      <?php
         $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
         $select_cart->execute([$user_id]);
         
         if($select_cart->rowCount() > 0){
      ?>
      
      <!-- Cart Header -->
      <div class="flex flex-col md:flex-row items-center justify-between mb-8">
         <h2 class="text-3xl font-bold text-gray-900 mb-4 md:mb-0">
            <i class="fas fa-shopping-cart text-orange-500 mr-3"></i>
            Cart Items (<?= $select_cart->rowCount(); ?>)
         </h2>
         
         <!-- Cart Actions -->
         <div class="flex gap-3">
            <form action="" method="post" onsubmit="return confirm('Delete all items from cart?');">
               <button type="submit" name="delete_all" class="px-6 py-3 bg-red-500 text-white font-semibold rounded-xl hover:bg-red-600 transition-all transform hover:scale-105 flex items-center gap-2">
                  <i class="fas fa-trash-alt"></i>
                  <span>Clear Cart</span>
               </button>
            </form>
            <a href="menu.php" class="px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-xl hover:bg-gray-300 transition-all flex items-center gap-2">
               <i class="fas fa-utensils"></i>
               <span>Continue Ordering</span>
            </a>
         </div>
      </div>
      
      <!-- Cart Items Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
         <!-- Cart Items - Left Column -->
         <div class="lg:col-span-2 space-y-4">
            <?php
               $grand_total = 0;
               $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
               $select_cart->execute([$user_id]);
               while($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)){
                  $sub_total = ($fetch_cart['price'] * $fetch_cart['quantity']);
                  $grand_total += $sub_total;
            ?>
            <form action="" method="post" class="cart-item bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300">
               <input type="hidden" name="cart_id" value="<?= $fetch_cart['id']; ?>">
               
               <div class="flex flex-col sm:flex-row">
                  <!-- Product Image -->
                  <div class="sm:w-48 h-48 relative group overflow-hidden">
                     <img src="uploaded_img/<?= $fetch_cart['image']; ?>" alt="<?= $fetch_cart['name']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                     <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                     
                     <!-- Quick View Icon -->
                     <a href="quick_view.php?pid=<?= $fetch_cart['pid']; ?>" class="absolute top-3 right-3 w-8 h-8 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-gray-700 hover:bg-orange-500 hover:text-white transition-colors opacity-0 group-hover:opacity-100">
                        <i class="fas fa-eye text-sm"></i>
                     </a>
                  </div>
                  
                  <!-- Product Details -->
                  <div class="flex-1 p-6">
                     <div class="flex flex-col h-full">
                        <!-- Header with Delete Button -->
                        <div class="flex justify-between items-start mb-3">
                           <h3 class="text-xl font-bold text-gray-900"><?= $fetch_cart['name']; ?></h3>
                           <button type="submit" name="delete" class="text-gray-400 hover:text-red-500 transition-colors" onclick="return confirm('Delete this item?');">
                              <i class="fas fa-times-circle text-xl"></i>
                           </button>
                        </div>
                        
                        <!-- Price -->
                        <div class="text-2xl font-bold text-gray-900 mb-4">
                           <span class="text-sm text-gray-500">Rs.</span> <?= $fetch_cart['price']; ?>
                        </div>
                        
                        <!-- Quantity and Subtotal -->
                        <div class="flex flex-wrap items-center justify-between gap-4 mt-auto">
                           <div class="flex items-center">
                              <label class="text-sm text-gray-600 mr-3">Quantity:</label>
                              <div class="flex items-center border border-gray-300 rounded-xl overflow-hidden">
                                 <button type="button" class="qty-decrease px-3 py-2 bg-gray-100 hover:bg-gray-200 transition-colors">
                                    <i class="fas fa-minus text-xs"></i>
                                 </button>
                                 <input type="number" name="qty" value="<?= $fetch_cart['quantity']; ?>" min="1" max="99" class="w-16 px-2 py-2 text-center border-x border-gray-300 focus:outline-none" readonly>
                                 <button type="button" class="qty-increase px-3 py-2 bg-gray-100 hover:bg-gray-200 transition-colors">
                                    <i class="fas fa-plus text-xs"></i>
                                 </button>
                              </div>
                              <button type="submit" name="update_qty" class="ml-2 px-4 py-2 bg-orange-500 text-white text-sm font-semibold rounded-xl hover:bg-orange-600 transition-colors">
                                 <i class="fas fa-sync-alt mr-1"></i> Update
                              </button>
                           </div>
                           
                           <div class="text-right">
                              <span class="text-sm text-gray-500">Subtotal:</span>
                              <div class="text-xl font-bold text-orange-600">Rs. <?= $sub_total; ?></div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </form>
            <?php } ?>
         </div>
         
         <!-- Order Summary - Right Column -->
         <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-24">
               <h3 class="text-2xl font-bold text-gray-900 mb-6 pb-4 border-b border-gray-200">
                  <i class="fas fa-receipt text-orange-500 mr-2"></i>
                  Order Summary
               </h3>
               
               <!-- Summary Details -->
               <div class="space-y-4 mb-6">
                  <div class="flex justify-between text-gray-600">
                     <span>Subtotal</span>
                     <span class="font-semibold">Rs. <?= number_format($grand_total); ?></span>
                  </div>
                  <div class="flex justify-between text-gray-600">
                     <span>Delivery Fee</span>
                     <span class="font-semibold text-green-600">Free</span>
                  </div>
                  <div class="flex justify-between text-gray-600">
                     <span>Tax (10%)</span>
                     <span class="font-semibold">Rs. <?= number_format($grand_total * 0.1); ?></span>
                  </div>
                  <div class="border-t border-gray-200 pt-4">
                     <div class="flex justify-between text-xl font-bold text-gray-900">
                        <span>Total</span>
                        <span class="text-orange-600">Rs. <?= number_format($grand_total + ($grand_total * 0.1)); ?></span>
                     </div>
                     <p class="text-xs text-gray-500 mt-1">Including all taxes</p>
                  </div>
               </div>
               
               <!-- Promo Code -->
               <div class="mb-6">
                  <label class="text-sm font-semibold text-gray-700 mb-2 block">Promo Code</label>
                  <div class="flex gap-2">
                     <input type="text" placeholder="Enter code" class="flex-1 px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500">
                     <button class="px-4 py-3 bg-gray-200 text-gray-700 font-semibold rounded-xl hover:bg-gray-300 transition-colors">
                        Apply
                     </button>
                  </div>
               </div>
               
               <!-- Checkout Button -->
               <a href="checkout.php" class="block w-full px-6 py-4 bg-gradient-to-r from-orange-500 to-red-600 text-white text-center font-bold text-lg rounded-xl hover:from-orange-600 hover:to-red-700 transition-all transform hover:scale-105 shadow-lg mb-4">
                  <i class="fas fa-lock mr-2"></i>
                  Proceed to Checkout
               </a>
               
               <!-- Payment Methods -->
               <div class="text-center">
                  <p class="text-sm text-gray-500 mb-3">We Accept</p>
                  <div class="flex justify-center space-x-4">
                     <i class="fab fa-cc-visa text-2xl text-gray-400 hover:text-blue-600 transition-colors"></i>
                     <i class="fab fa-cc-mastercard text-2xl text-gray-400 hover:text-orange-600 transition-colors"></i>
                     <i class="fab fa-cc-paypal text-2xl text-gray-400 hover:text-blue-800 transition-colors"></i>
                     <i class="fab fa-cc-amex text-2xl text-gray-400 hover:text-blue-500 transition-colors"></i>
                  </div>
               </div>
               
               <!-- Trust Badges -->
               <div class="mt-6 pt-6 border-t border-gray-200">
                  <div class="flex items-center justify-center space-x-4 text-sm text-gray-500">
                     <span><i class="fas fa-shield-alt text-green-500 mr-1"></i> Secure</span>
                     <span><i class="fas fa-truck text-orange-500 mr-1"></i> Free Delivery</span>
                     <span><i class="fas fa-undo-alt text-blue-500 mr-1"></i> Easy Returns</span>
                  </div>
               </div>
            </div>
         </div>
      </div>
      
      <?php } else { ?>
      
      <!-- Empty Cart State -->
      <div class="text-center py-16">
         <div class="empty-cart-animation max-w-md mx-auto">
            <div class="bg-white rounded-3xl shadow-2xl p-12">
               <div class="w-32 h-32 mx-auto mb-6 bg-gradient-to-br from-orange-400 to-red-500 rounded-full flex items-center justify-center">
                  <i class="fas fa-shopping-cart text-5xl text-white"></i>
               </div>
               <h2 class="text-3xl font-bold text-gray-900 mb-4">Your cart is empty</h2>
               <p class="text-gray-600 mb-8">Looks like you haven't added any items to your cart yet.</p>
               
               <div class="space-y-4">
                  <a href="menu.php" class="inline-block px-8 py-4 bg-gradient-to-r from-orange-500 to-red-600 text-white font-bold rounded-xl hover:from-orange-600 hover:to-red-700 transition-all transform hover:scale-105 shadow-lg">
                     <i class="fas fa-utensils mr-2"></i>
                     Browse Our Menu
                  </a>
                  
                  <!-- Popular Categories -->
                  <div class="mt-8">
                     <p class="text-sm text-gray-500 mb-3">Popular Categories</p>
                     <div class="flex flex-wrap justify-center gap-2">
                        <a href="category.php?category=fast food" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-orange-500 hover:text-white transition-colors">
                           Fast Food
                        </a>
                        <a href="category.php?category=main dish" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-orange-500 hover:text-white transition-colors">
                           Main Dishes
                        </a>
                        <a href="category.php?category=drinks" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-orange-500 hover:text-white transition-colors">
                           Drinks
                        </a>
                        <a href="category.php?category=desserts" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-orange-500 hover:text-white transition-colors">
                           Desserts
                        </a>
                     </div>
                  </div>
                  
                  <!-- Recently Viewed (You can add this functionality later) -->
                  <div class="mt-8 pt-8 border-t border-gray-200">
                     <p class="text-sm text-gray-500">Or <a href="home.php" class="text-orange-500 font-semibold hover:underline">continue shopping</a></p>
                  </div>
               </div>
            </div>
         </div>
      </div>
      
      <?php } ?>
      
   </div>
</section>

<!-- Related Products Section (Optional) -->
<?php if($select_cart->rowCount() > 0): ?>
<section class="py-16 px-4 bg-white">
   <div class="max-w-7xl mx-auto">
      <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">
         <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-500 to-red-600">You Might Also Like</span>
      </h2>
      
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
         <?php
         // Fetch random products excluding items already in cart
         $get_cart_items = $conn->prepare("SELECT pid FROM `cart` WHERE user_id = ?");
         $get_cart_items->execute([$user_id]);
         $cart_items = $get_cart_items->fetchAll(PDO::FETCH_COLUMN);
         
         $placeholders = str_repeat('?,', count($cart_items) - 1) . '?';
         $query = "SELECT * FROM `products`";
         if(!empty($cart_items)) {
            $query .= " WHERE id NOT IN ($placeholders)";
         }
         $query .= " ORDER BY RAND() LIMIT 4";
         
         $related_products = $conn->prepare($query);
         if(!empty($cart_items)) {
            $related_products->execute($cart_items);
         } else {
            $related_products->execute();
         }
         
         if($related_products->rowCount() > 0){
            while($product = $related_products->fetch(PDO::FETCH_ASSOC)){
         ?>
         <a href="quick_view.php?pid=<?= $product['id']; ?>" class="group">
            <div class="bg-gray-50 rounded-xl overflow-hidden hover:shadow-lg transition-all duration-300">
               <div class="relative h-40 overflow-hidden">
                  <img src="uploaded_img/<?= $product['image']; ?>" alt="<?= $product['name']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
               </div>
               <div class="p-4">
                  <h3 class="font-semibold text-gray-900 mb-2"><?= $product['name']; ?></h3>
                  <div class="text-lg font-bold text-orange-600">Rs. <?= $product['price']; ?></div>
               </div>
            </div>
         </a>
         <?php } } ?>
      </div>
   </div>
</section>
<?php endif; ?>

<?php include 'components/footer.php'; ?>

<!-- Custom JavaScript -->
<script src="js/script.js"></script>

<script>
// Quantity increment/decrement
document.querySelectorAll('.qty-decrease').forEach(button => {
   button.addEventListener('click', function() {
      const input = this.parentElement.querySelector('input[name="qty"]');
      let value = parseInt(input.value);
      if(value > 1) {
         input.value = value - 1;
      }
   });
});

document.querySelectorAll('.qty-increase').forEach(button => {
   button.addEventListener('click', function() {
      const input = this.parentElement.querySelector('input[name="qty"]');
      let value = parseInt(input.value);
      if(value < 99) {
         input.value = value + 1;
      }
   });
});

// Update quantity confirmation
document.querySelectorAll('button[name="update_qty"]').forEach(button => {
   button.addEventListener('click', function(e) {
      const form = this.closest('form');
      const newQty = form.querySelector('input[name="qty"]').value;
      
      // Show updating toast
      const toast = document.createElement('div');
      toast.className = 'fixed bottom-4 right-4 bg-blue-500 text-white px-6 py-3 rounded-xl shadow-lg z-50 animate-slideIn';
      toast.innerHTML = '<i class="fas fa-sync-alt fa-spin mr-2"></i> Updating quantity...';
      document.body.appendChild(toast);
      
      setTimeout(() => {
         toast.remove();
      }, 2000);
   });
});

// Delete item confirmation
document.querySelectorAll('button[name="delete"]').forEach(button => {
   button.addEventListener('click', function(e) {
      if(!confirm('Remove this item from your cart?')) {
         e.preventDefault();
      }
   });
});

// Clear all confirmation
document.querySelector('button[name="delete_all"]')?.addEventListener('click', function(e) {
   if(!confirm('Are you sure you want to remove all items from your cart?')) {
      e.preventDefault();
   }
});

// Animation for cart items
document.querySelectorAll('.cart-item').forEach((item, index) => {
   item.style.animationDelay = `${index * 0.1}s`;
});

// Slide-in animation style
const style = document.createElement('style');
style.textContent = `
   .animate-slideIn {
      animation: slideIn 0.3s ease-out;
   }
   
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
`;
document.head.appendChild(style);
</script>

</body>
</html>