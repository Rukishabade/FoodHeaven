<?php
include 'components/connect.php';
session_start();

if (isset($_SESSION['user_id'])) {
   $user_id = $_SESSION['user_id'];
} else {
   $user_id = '';
   header('location:home.php');
   exit;
}

// Fetch user profile
$select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
$select_profile->execute([$user_id]);
$fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);

if (isset($_POST['submit'])) {
   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $number = $_POST['number'];
   $number = filter_var($number, FILTER_SANITIZE_STRING);
   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $method = $_POST['method'];
   $method = filter_var($method, FILTER_SANITIZE_STRING);
   $address = $_POST['address'];
   $address = filter_var($address, FILTER_SANITIZE_STRING);
   $total_products = $_POST['total_products'];
   $total_price = $_POST['total_price'];

   $check_cart = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
   $check_cart->execute([$user_id]);

   if ($check_cart->rowCount() > 0) {
      if ($address == '') {
         $message[] = 'Please add your address!';
      } else {
         if ($method == 'stripe') {
            header("Location: stripe_payment.php?total_products=" . urlencode($total_products) . "&total_price=" . urlencode($total_price));
            exit;
         }

         $insert_order = $conn->prepare("INSERT INTO orders (user_id, name, number, email, method, address, total_products, total_price) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
         $insert_order->execute([$user_id, $name, $number, $email, $method, $address, $total_products, $total_price]);

         $delete_cart = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
         $delete_cart->execute([$user_id]);

         $message[] = 'Order placed successfully!';
      }
   } else {
      $message[] = 'Your cart is empty!';
   }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Checkout | Home Plate</title>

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
            transform: translateY(20px);
            opacity: 0;
         }
         to {
            transform: translateY(0);
            opacity: 1;
         }
      }
      
      .checkout-item {
         animation: slideIn 0.5s ease forwards;
      }
      
      /* Stepper animation */
      .step-active {
         background: linear-gradient(135deg, #f97316, #ef4444);
         color: white;
      }
      
      /* Payment method hover effect */
      .payment-method {
         transition: all 0.3s ease;
      }
      
      .payment-method:hover {
         transform: translateY(-5px);
         box-shadow: 0 10px 25px -5px rgba(249, 115, 22, 0.3);
      }
      
      .payment-method.selected {
         border: 2px solid #f97316;
         background: linear-gradient(135deg, #fff7ed, #ffedd5);
      }
   </style>
</head>

<body class="bg-gray-50">

   <?php include 'components/user_header.php'; ?>

   <!-- Checkout Header -->
   <section class="relative bg-gradient-to-r from-orange-500 to-red-600 py-16 overflow-hidden">
      <!-- Animated Background -->
      <div class="absolute inset-0 opacity-10">
         <div class="absolute top-0 left-0 w-64 h-64 bg-white rounded-full -translate-x-1/2 -translate-y-1/2 animate-pulse"></div>
         <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full translate-x-1/3 translate-y-1/3 animate-pulse delay-1000"></div>
      </div>
      
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
         <!-- Breadcrumb -->
         <div class="flex items-center justify-center space-x-2 text-sm mb-4 text-white/90">
            <a href="home.php" class="hover:text-white transition-colors">
               <i class="fas fa-home mr-1"></i>Home
            </a>
            <i class="fas fa-chevron-right text-xs"></i>
            <a href="cart.php" class="hover:text-white transition-colors">Cart</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <span class="text-white font-semibold">Checkout</span>
         </div>
         
         <!-- Title -->
         <h1 class="text-5xl md:text-6xl font-extrabold text-white mb-4 animate__animated animate__fadeInDown">
            Secure <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-white">Checkout</span>
         </h1>
         
         <p class="text-xl text-white/90 max-w-2xl mx-auto">
            Almost there! Complete your order in just a few steps
         </p>
      </div>
      
      <!-- Wave Separator -->
      <div class="absolute bottom-0 left-0 right-0">
         <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 100" class="w-full h-auto">
            <path fill="#f9fafb" fill-opacity="1" d="M0,32L48,37.3C96,43,192,53,288,58.7C384,64,480,64,576,58.7C672,53,768,43,864,42.7C960,43,1056,53,1152,58.7C1248,64,1344,64,1392,64L1440,64L1440,100L1392,100C1344,100,1248,100,1152,100C1056,100,960,100,864,100C768,100,672,100,576,100C480,100,384,100,288,100C192,100,96,100,48,100L0,100Z"></path>
         </svg>
      </div>
   </section>

   <!-- Checkout Progress Steps -->
   <section class="bg-white border-b border-gray-200 py-6">
      <div class="max-w-4xl mx-auto px-4">
         <div class="flex items-center justify-between">
            <div class="flex-1 text-center">
               <div class="w-10 h-10 mx-auto bg-orange-500 text-white rounded-full flex items-center justify-center font-bold">1</div>
               <p class="text-sm font-semibold text-orange-500 mt-2">Cart Review</p>
            </div>
            <div class="flex-1 h-1 bg-orange-200"></div>
            <div class="flex-1 text-center">
               <div class="w-10 h-10 mx-auto bg-orange-500 text-white rounded-full flex items-center justify-center font-bold">2</div>
               <p class="text-sm font-semibold text-orange-500 mt-2">Checkout</p>
            </div>
            <div class="flex-1 h-1 bg-gray-200"></div>
            <div class="flex-1 text-center">
               <div class="w-10 h-10 mx-auto bg-gray-200 text-gray-400 rounded-full flex items-center justify-center font-bold">3</div>
               <p class="text-sm font-semibold text-gray-400 mt-2">Payment</p>
            </div>
         </div>
      </div>
   </section>

   <!-- Main Checkout Section -->
   <section class="py-16 px-4">
      <div class="max-w-7xl mx-auto">
         
         <?php
         $grand_total = 0;
         $cart_items = [];
         $select_cart = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
         $select_cart->execute([$user_id]);
         
         if ($select_cart->rowCount() > 0) {
         ?>
         
         <form action="" method="post" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column - Order Summary -->
            <div class="lg:col-span-2 space-y-6">
               <!-- Cart Items Card -->
               <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                  <div class="bg-gradient-to-r from-orange-500 to-red-600 px-6 py-4">
                     <h2 class="text-xl font-bold text-white flex items-center">
                        <i class="fas fa-shopping-cart mr-3"></i>
                        Order Summary
                     </h2>
                  </div>
                  
                  <div class="p-6">
                     <div class="space-y-4 mb-6">
                        <?php
                        while ($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)) {
                           $cart_items[] = $fetch_cart['name'] . ' (' . $fetch_cart['price'] . ' x ' . $fetch_cart['quantity'] . ')';
                           $sub_total = ($fetch_cart['price'] * $fetch_cart['quantity']);
                           $grand_total += $sub_total;
                        ?>
                        <div class="checkout-item flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:shadow-md transition-all">
                           <div class="flex items-center space-x-4">
                              <div class="w-16 h-16 rounded-lg overflow-hidden">
                                 <img src="uploaded_img/<?= $fetch_cart['image']; ?>" alt="<?= $fetch_cart['name']; ?>" class="w-full h-full object-cover">
                              </div>
                              <div>
                                 <h3 class="font-semibold text-gray-900"><?= $fetch_cart['name']; ?></h3>
                                 <p class="text-sm text-gray-500">Qty: <?= $fetch_cart['quantity']; ?></p>
                              </div>
                           </div>
                           <div class="text-right">
                              <div class="font-bold text-orange-600">Rs. <?= $sub_total; ?></div>
                              <div class="text-xs text-gray-500">Rs. <?= $fetch_cart['price']; ?> each</div>
                           </div>
                        </div>
                        <?php } ?>
                     </div>
                     
                     <!-- Price Breakdown -->
                     <div class="border-t border-gray-200 pt-4 space-y-3">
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
                        <div class="flex justify-between text-xl font-bold text-gray-900 pt-3 border-t border-gray-200">
                           <span>Grand Total</span>
                           <span class="text-orange-600">Rs. <?= number_format($grand_total + ($grand_total * 0.1)); ?></span>
                        </div>
                     </div>
                  </div>
               </div>
               
               <!-- Delivery Address Card -->
               <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                  <div class="bg-gradient-to-r from-orange-500 to-red-600 px-6 py-4">
                     <h2 class="text-xl font-bold text-white flex items-center">
                        <i class="fas fa-map-marker-alt mr-3"></i>
                        Delivery Address
                     </h2>
                  </div>
                  
                  <div class="p-6">
                     <?php if($fetch_profile['address'] == ''): ?>
                     <div class="text-center py-6">
                        <div class="w-20 h-20 mx-auto mb-4 bg-yellow-100 rounded-full flex items-center justify-center">
                           <i class="fas fa-exclamation-triangle text-3xl text-yellow-600"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">No Address Added</h3>
                        <p class="text-gray-600 mb-4">Please add your delivery address to continue</p>
                        <a href="update_address.php" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-orange-500 to-red-600 text-white font-semibold rounded-xl hover:from-orange-600 hover:to-red-700 transition-all">
                           <i class="fas fa-plus-circle mr-2"></i>
                           Add Address
                        </a>
                     </div>
                     <?php else: ?>
                     <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                           <i class="fas fa-check-circle text-2xl text-green-600"></i>
                        </div>
                        <div class="flex-1">
                           <div class="flex justify-between items-start">
                              <div>
                                 <p class="text-gray-900 font-medium"><?= $fetch_profile['address']; ?></p>
                                 <p class="text-sm text-gray-500 mt-1"><?= $fetch_profile['name']; ?>, <?= $fetch_profile['number']; ?></p>
                              </div>
                              <a href="update_address.php" class="text-orange-500 hover:text-orange-600 font-semibold text-sm">
                                 <i class="fas fa-edit mr-1"></i>Change
                              </a>
                           </div>
                        </div>
                     </div>
                     <?php endif; ?>
                  </div>
               </div>
            </div>
            
            <!-- Right Column - Payment & Checkout -->
            <div class="lg:col-span-1">
               <div class="bg-white rounded-2xl shadow-lg sticky top-24">
                  <div class="bg-gradient-to-r from-orange-500 to-red-600 px-6 py-4">
                     <h2 class="text-xl font-bold text-white flex items-center">
                        <i class="fas fa-credit-card mr-3"></i>
                        Payment Method
                     </h2>
                  </div>
                  
                  <div class="p-6">
                     <!-- User Info Summary -->
                     <div class="mb-6 pb-6 border-b border-gray-200">
                        <h3 class="text-sm font-semibold text-gray-700 mb-3">Contact Information</h3>
                        <div class="space-y-2">
                           <p class="flex items-center text-sm text-gray-600">
                              <i class="fas fa-user w-5 text-orange-500"></i>
                              <span class="ml-2"><?= $fetch_profile['name']; ?></span>
                           </p>
                           <p class="flex items-center text-sm text-gray-600">
                              <i class="fas fa-phone w-5 text-orange-500"></i>
                              <span class="ml-2"><?= $fetch_profile['number']; ?></span>
                           </p>
                           <p class="flex items-center text-sm text-gray-600">
                              <i class="fas fa-envelope w-5 text-orange-500"></i>
                              <span class="ml-2"><?= $fetch_profile['email']; ?></span>
                           </p>
                        </div>
                        <a href="update_profile.php" class="inline-block mt-3 text-sm text-orange-500 hover:text-orange-600 font-semibold">
                           <i class="fas fa-edit mr-1"></i>Update Info
                        </a>
                     </div>
                     
                     <!-- Hidden Inputs -->
                     <input type="hidden" name="total_products" value="<?= implode(', ', $cart_items); ?>">
                     <input type="hidden" name="total_price" value="<?= $grand_total; ?>">
                     <input type="hidden" name="name" value="<?= $fetch_profile['name']; ?>">
                     <input type="hidden" name="number" value="<?= $fetch_profile['number']; ?>">
                     <input type="hidden" name="email" value="<?= $fetch_profile['email']; ?>">
                     <input type="hidden" name="address" value="<?= $fetch_profile['address']; ?>">
                     
                     <!-- Payment Methods -->
                     <div class="mb-6">
                        <h3 class="text-sm font-semibold text-gray-700 mb-3">Select Payment Method</h3>
                        <div class="space-y-3">
                           <label class="payment-method relative block">
                              <input type="radio" name="method" value="cash on delivery" class="sr-only" required>
                              <div class="flex items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-orange-500 transition-all">
                                 <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-money-bill-wave text-green-600"></i>
                                 </div>
                                 <div class="ml-3 flex-1">
                                    <span class="block font-semibold text-gray-900">Cash on Delivery</span>
                                    <span class="text-xs text-gray-500">Pay when you receive</span>
                                 </div>
                                 <div class="w-5 h-5 border-2 border-gray-300 rounded-full"></div>
                              </div>
                           </label>
                           
                           
                        </div>
                     </div>
                     
                     <!-- Place Order Button -->
                     <button type="submit" name="submit" class="w-full px-6 py-4 bg-gradient-to-r from-orange-500 to-red-600 text-white font-bold text-lg rounded-xl hover:from-orange-600 hover:to-red-700 transition-all transform hover:scale-105 shadow-lg <?php if($fetch_profile['address'] == '') echo 'opacity-50 cursor-not-allowed'; ?>" <?php if($fetch_profile['address'] == '') echo 'disabled'; ?>>
                        <i class="fas fa-lock mr-2"></i>
                        Place Order Now
                     </button>
                     
                     <!-- Secure Payment Notice -->
                     <div class="mt-4 text-center">
                        <p class="text-xs text-gray-500">
                           <i class="fas fa-shield-alt text-green-500 mr-1"></i>
                           Your payment information is secure
                        </p>
                     </div>
                     
                     <!-- Trust Badges -->
                     <div class="mt-6 pt-6 border-t border-gray-200">
                        <div class="flex justify-center space-x-4">
                           <i class="fab fa-cc-visa text-2xl text-gray-400 hover:text-blue-600 transition-colors"></i>
                           <i class="fab fa-cc-mastercard text-2xl text-gray-400 hover:text-orange-600 transition-colors"></i>
                           <i class="fab fa-cc-paypal text-2xl text-gray-400 hover:text-blue-800 transition-colors"></i>
                           <i class="fab fa-cc-amex text-2xl text-gray-400 hover:text-blue-500 transition-colors"></i>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </form>
         
         <?php } else { ?>
         
         <!-- Empty Cart State -->
         <div class="text-center py-16 max-w-md mx-auto">
            <div class="bg-white rounded-3xl shadow-2xl p-12">
               <div class="w-32 h-32 mx-auto mb-6 bg-gradient-to-br from-orange-400 to-red-500 rounded-full flex items-center justify-center">
                  <i class="fas fa-shopping-cart text-5xl text-white"></i>
               </div>
               <h2 class="text-3xl font-bold text-gray-900 mb-4">Your cart is empty!</h2>
               <p class="text-gray-600 mb-8">Add some delicious items to your cart before checkout.</p>
               <a href="menu.php" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-orange-500 to-red-600 text-white font-bold rounded-xl hover:from-orange-600 hover:to-red-700 transition-all transform hover:scale-105 shadow-lg">
                  <i class="fas fa-utensils mr-2"></i>
                  Browse Menu
               </a>
            </div>
         </div>
         
         <?php } ?>
         
      </div>
   </section>

   <!-- Order Guarantee Section -->
   <section class="py-12 px-4 bg-white border-t border-gray-200">
      <div class="max-w-7xl mx-auto">
         <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="flex items-center space-x-4">
               <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                  <i class="fas fa-check-circle text-2xl text-green-600"></i>
               </div>
               <div>
                  <h4 class="font-semibold text-gray-900">Quality Guarantee</h4>
                  <p class="text-sm text-gray-500">100% satisfaction guaranteed</p>
               </div>
            </div>
            <div class="flex items-center space-x-4">
               <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                  <i class="fas fa-truck text-2xl text-blue-600"></i>
               </div>
               <div>
                  <h4 class="font-semibold text-gray-900">Free Delivery</h4>
                  <p class="text-sm text-gray-500">On orders above Rs. 500</p>
               </div>
            </div>
            <div class="flex items-center space-x-4">
               <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center flex-shrink-0">
                  <i class="fas fa-headset text-2xl text-purple-600"></i>
               </div>
               <div>
                  <h4 class="font-semibold text-gray-900">24/7 Support</h4>
                  <p class="text-sm text-gray-500">We're here to help</p>
               </div>
            </div>
         </div>
      </div>
   </section>

   <?php include 'components/footer.php'; ?>

   <!-- Custom JavaScript -->
   <script src="js/script.js"></script>
   
   <script>
   // Payment method selection styling
   document.querySelectorAll('input[name="method"]').forEach(radio => {
      radio.addEventListener('change', function() {
         // Remove selected class from all payment methods
         document.querySelectorAll('.payment-method').forEach(method => {
            method.classList.remove('selected');
         });
         
         // Add selected class to parent of checked radio
         if(this.checked) {
            this.closest('.payment-method').classList.add('selected');
         }
      });
   });
   
   // Form validation
   document.querySelector('form')?.addEventListener('submit', function(e) {
      const paymentMethod = document.querySelector('input[name="method"]:checked');
      
      if(!paymentMethod) {
         e.preventDefault();
         
         // Show error toast
         const toast = document.createElement('div');
         toast.className = 'fixed bottom-4 right-4 bg-red-500 text-white px-6 py-3 rounded-xl shadow-lg z-50 animate-slideIn';
         toast.innerHTML = '<i class="fas fa-exclamation-circle mr-2"></i> Please select a payment method';
         document.body.appendChild(toast);
         
         setTimeout(() => {
            toast.remove();
         }, 3000);
      }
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
      
      .payment-method.selected {
         border-color: #f97316;
         background: linear-gradient(135deg, #fff7ed, #ffedd5);
      }
   `;
   document.head.appendChild(style);
   </script>

</body>

</html>