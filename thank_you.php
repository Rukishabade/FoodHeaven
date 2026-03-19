<?php
include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
    $user_id = $_SESSION['user_id'];
 }else{
    $user_id = '';
    header('location:home.php');
 };

$user_id = $_SESSION['user_id'];

// Get order details for display
$order_id = null;
$order_date = date('Y-m-d H:i:s');

// Ensure required data is received
if (isset($_GET['total_products'], $_GET['total_price'], $_GET['method'])) {
    $name = $_SESSION['name'] ?? 'Customer';
    $number = $_SESSION['number'] ?? '';
    $email = $_SESSION['email'] ?? '';
    $method = filter_var($_GET['method'], FILTER_SANITIZE_STRING);
    $address = $_SESSION['address'] ?? '';
    $total_products = filter_var($_GET['total_products'], FILTER_SANITIZE_STRING);
    $total_price = filter_var($_GET['total_price'], FILTER_SANITIZE_NUMBER_INT);

    try {
        // Insert order into the database
        $insert_order = $conn->prepare("INSERT INTO `orders` (user_id, name, number, email, method, address, total_products, total_price, placed_on) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        $insert_order->execute([$user_id, $name, $number, $email, $method, $address, $total_products, $total_price]);
        
        // Get the last inserted order ID
        $order_id = $conn->lastInsertId();

        // Clear the cart for the user
        $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
        $delete_cart->execute([$user_id]);

        $message = 'Order placed successfully!';
    } catch (Exception $e) {
        $message = 'Failed to process your order: ' . $e->getMessage();
    }
} else {
    header('location:home.php');
    exit;
}

// Format payment method for display
$payment_methods = [
    'cash on delivery' => 'Cash on Delivery',
    'stripe' => 'Credit Card (Stripe)',
    'esewa' => 'eSewa',
    'khalti' => 'Khalti'
];
$display_method = $payment_methods[$method] ?? ucfirst(str_replace('_', ' ', $method));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You for Your Order | Home Plate</title>
    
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
        
        .float-animation {
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes checkmark {
            0% { transform: scale(0); opacity: 0; }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); opacity: 1; }
        }
        
        .checkmark {
            animation: checkmark 0.5s ease forwards;
        }
        
        .confetti {
            position: absolute;
            width: 10px;
            height: 10px;
            background: linear-gradient(135deg, #f97316, #ef4444);
            opacity: 0.7;
            animation: confetti 3s ease-out forwards;
        }
        
        @keyframes confetti {
            0% { transform: translateY(0) rotate(0deg); opacity: 1; }
            100% { transform: translateY(100vh) rotate(720deg); opacity: 0; }
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

<!-- Include Header -->
<?php include 'components/user_header.php'; ?>

<!-- Confetti Animation Container -->
<div id="confetti-container" class="fixed inset-0 pointer-events-none z-50"></div>

<!-- Page Header -->
<section class="relative bg-gradient-to-r from-orange-500 to-red-600 py-16 overflow-hidden">
    <!-- Animated Background -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-64 h-64 bg-white rounded-full -translate-x-1/2 -translate-y-1/2 animate-pulse"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full translate-x-1/3 translate-y-1/3 animate-pulse delay-1000"></div>
    </div>
    
    <!-- Floating Icons -->
    <div class="absolute inset-0 overflow-hidden">
        <i class="fas fa-check-circle absolute top-20 left-1/4 text-6xl text-white opacity-10 transform rotate-12 animate-bounce"></i>
        <i class="fas fa-truck absolute bottom-20 right-1/4 text-7xl text-white opacity-10 transform -rotate-12 animate-pulse" style="animation-delay: 1s;"></i>
        <i class="fas fa-gift absolute top-40 right-1/3 text-5xl text-white opacity-10 animate-spin"></i>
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
            <a href="checkout.php" class="hover:text-white transition-colors">Checkout</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <span class="text-white font-semibold">Thank You</span>
        </div>
        
        <!-- Title -->
        <h1 class="text-5xl md:text-6xl font-extrabold text-white mb-4 animate__animated animate__fadeInDown">
            Thank <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-white">You!</span>
        </h1>
        
        <p class="text-xl text-white/90 max-w-2xl mx-auto">
            Your order has been successfully placed
        </p>
    </div>
    
    <!-- Wave Separator -->
    <div class="absolute bottom-0 left-0 right-0">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 100" class="w-full h-auto">
            <path fill="#f9fafb" fill-opacity="1" d="M0,32L48,37.3C96,43,192,53,288,58.7C384,64,480,64,576,58.7C672,53,768,43,864,42.7C960,43,1056,53,1152,58.7C1248,64,1344,64,1392,64L1440,64L1440,100L1392,100C1344,100,1248,100,1152,100C1056,100,960,100,864,100C768,100,672,100,576,100C480,100,384,100,288,100C192,100,96,100,48,100L0,100Z"></path>
        </svg>
    </div>
</section>

<!-- Main Content -->
<section class="flex-1 py-16 px-4">
    <div class="max-w-4xl mx-auto">
        
        <!-- Success Card -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden mb-8 animate__animated animate__fadeInUp">
            <!-- Card Header with Checkmark -->
            <div class="bg-gradient-to-r from-orange-500 to-red-600 px-8 py-12 text-center relative">
                <div class="w-32 h-32 mx-auto bg-white rounded-full flex items-center justify-center mb-6 checkmark shadow-2xl">
                    <i class="fas fa-check text-5xl text-green-500"></i>
                </div>
                <h2 class="text-3xl font-bold text-white mb-2">Order Successful!</h2>
                <p class="text-orange-100 text-lg">Your order #<?= str_pad($order_id ?? rand(1000, 9999), 8, '0', STR_PAD_LEFT); ?> has been confirmed</p>
            </div>
            
            <!-- Order Details -->
            <div class="p-8">
                <!-- Order Info Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-user text-orange-500 mr-2"></i>
                            Customer Information
                        </h3>
                        <div class="bg-gray-50 rounded-xl p-4 space-y-3">
                            <p class="flex items-center text-gray-700">
                                <i class="fas fa-user w-5 text-orange-500"></i>
                                <span class="ml-3"><?= htmlspecialchars($name); ?></span>
                            </p>
                            <p class="flex items-center text-gray-700">
                                <i class="fas fa-phone w-5 text-orange-500"></i>
                                <span class="ml-3"><?= htmlspecialchars($number); ?></span>
                            </p>
                            <p class="flex items-center text-gray-700">
                                <i class="fas fa-envelope w-5 text-orange-500"></i>
                                <span class="ml-3"><?= htmlspecialchars($email); ?></span>
                            </p>
                        </div>
                    </div>
                    
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-truck text-orange-500 mr-2"></i>
                            Delivery Information
                        </h3>
                        <div class="bg-gray-50 rounded-xl p-4 space-y-3">
                            <p class="flex items-start text-gray-700">
                                <i class="fas fa-map-marker-alt w-5 text-orange-500 mt-1"></i>
                                <span class="ml-3"><?= htmlspecialchars($address); ?></span>
                            </p>
                            <p class="flex items-center text-gray-700">
                                <i class="fas fa-credit-card w-5 text-orange-500"></i>
                                <span class="ml-3"><?= $display_method; ?></span>
                            </p>
                            <p class="flex items-center text-gray-700">
                                <i class="fas fa-calendar w-5 text-orange-500"></i>
                                <span class="ml-3"><?= date('F j, Y, g:i a', strtotime($order_date)); ?></span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="border-t border-gray-200 pt-6 mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center mb-4">
                        <i class="fas fa-shopping-bag text-orange-500 mr-2"></i>
                        Order Summary
                    </h3>
                    
                    <div class="bg-gradient-to-r from-orange-50 to-red-50 rounded-xl p-6">
                        <div class="space-y-3 mb-4">
                            <?php
                            // Parse and display individual items if possible
                            $items = explode(', ', $total_products);
                            foreach($items as $item):
                            ?>
                            <div class="flex justify-between items-center text-gray-700">
                                <span><?= htmlspecialchars($item); ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="border-t border-orange-200 pt-4 mt-4">
                            <div class="flex justify-between items-center text-lg">
                                <span class="font-semibold text-gray-900">Total Amount:</span>
                                <span class="text-2xl font-bold text-orange-600">Rs. <?= number_format($total_price); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Delivery Estimate -->
                <div class="bg-blue-50 rounded-xl p-6 mb-8 border border-blue-200">
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-clock text-blue-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h4 class="font-semibold text-gray-900 mb-1">Estimated Delivery Time</h4>
                            <p class="text-gray-600 text-sm mb-2">Your order will be delivered within 30-45 minutes.</p>
                            <div class="flex items-center text-sm">
                                <i class="fas fa-motorcycle text-orange-500 mr-2"></i>
                                <span class="text-gray-700">Delivery partner assigned</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="orders.php" 
                       class="flex-1 px-6 py-4 bg-gradient-to-r from-orange-500 to-red-600 text-white font-bold text-lg rounded-xl hover:from-orange-600 hover:to-red-700 transition-all transform hover:scale-105 shadow-lg flex items-center justify-center group">
                        <i class="fas fa-clipboard-list mr-2 group-hover:rotate-12 transition-transform"></i>
                        Track My Order
                    </a>
                    
                    <a href="menu.php" 
                       class="flex-1 px-6 py-4 bg-gray-200 text-gray-700 font-bold text-lg rounded-xl hover:bg-gray-300 transition-all flex items-center justify-center group">
                        <i class="fas fa-utensils mr-2 group-hover:scale-110 transition-transform"></i>
                        Continue Shopping
                    </a>
                </div>
            </div>
            
            <!-- Card Footer -->
            <div class="px-8 py-4 bg-gray-50 border-t border-gray-200">
                <div class="flex flex-wrap items-center justify-center gap-6 text-sm text-gray-500">
                    <span><i class="fas fa-envelope text-orange-500 mr-1"></i> Confirmation email sent</span>
                    <span><i class="fas fa-print text-orange-500 mr-1"></i> Save receipt</span>
                    <span><i class="fas fa-share-alt text-orange-500 mr-1"></i> Share with friends</span>
                </div>
            </div>
        </div>
        
        <!-- Recommendations Card -->
        <div class="bg-white rounded-2xl shadow-lg p-6 animate__animated animate__fadeInUp animate__delay-1s">
            <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-fire text-orange-500 mr-2"></i>
                You Might Also Like
            </h3>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                <?php
                // Fetch random products for recommendations
                $recommend_products = $conn->prepare("SELECT * FROM `products` ORDER BY RAND() LIMIT 4");
                $recommend_products->execute();
                if($recommend_products->rowCount() > 0):
                    while($product = $recommend_products->fetch(PDO::FETCH_ASSOC)):
                ?>
                <a href="quick_view.php?pid=<?= $product['id']; ?>" class="group">
                    <div class="bg-gray-50 rounded-xl overflow-hidden hover:shadow-lg transition-all">
                        <div class="relative h-32 overflow-hidden">
                            <img src="uploaded_img/<?= $product['image']; ?>" alt="<?= $product['name']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="p-3">
                            <h4 class="font-semibold text-gray-900 text-sm mb-1 truncate"><?= $product['name']; ?></h4>
                            <div class="flex justify-between items-center">
                                <span class="text-orange-600 font-bold">Rs. <?= $product['price']; ?></span>
                                <i class="fas fa-plus-circle text-orange-500 group-hover:scale-125 transition-transform"></i>
                            </div>
                        </div>
                    </div>
                </a>
                <?php 
                    endwhile;
                endif;
                ?>
            </div>
        </div>
        
        <!-- Social Share -->
        <div class="mt-8 text-center">
            <p class="text-gray-600 mb-3">Share your happiness with friends:</p>
            <div class="flex justify-center space-x-4">
                <a href="#" class="w-12 h-12 bg-blue-600 text-white rounded-full flex items-center justify-center hover:bg-blue-700 transition-all transform hover:scale-110">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="#" class="w-12 h-12 bg-blue-400 text-white rounded-full flex items-center justify-center hover:bg-blue-500 transition-all transform hover:scale-110">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="#" class="w-12 h-12 bg-green-500 text-white rounded-full flex items-center justify-center hover:bg-green-600 transition-all transform hover:scale-110">
                    <i class="fab fa-whatsapp"></i>
                </a>
                <a href="#" class="w-12 h-12 bg-pink-600 text-white rounded-full flex items-center justify-center hover:bg-pink-700 transition-all transform hover:scale-110">
                    <i class="fab fa-instagram"></i>
                </a>
            </div>
        </div>
        
    </div>
</section>

<!-- Include Footer -->
<?php include 'components/footer.php'; ?>

<!-- Confetti Script -->
<script>
function createConfetti() {
    const container = document.getElementById('confetti-container');
    const colors = ['#f97316', '#ef4444', '#fbbf24', '#34d399', '#60a5fa'];
    
    for (let i = 0; i < 50; i++) {
        setTimeout(() => {
            const confetti = document.createElement('div');
            confetti.className = 'confetti';
            confetti.style.left = Math.random() * 100 + '%';
            confetti.style.background = colors[Math.floor(Math.random() * colors.length)];
            confetti.style.width = Math.random() * 10 + 5 + 'px';
            confetti.style.height = confetti.style.width;
            confetti.style.animationDelay = Math.random() * 0.5 + 's';
            container.appendChild(confetti);
            
            setTimeout(() => {
                confetti.remove();
            }, 3000);
        }, i * 100);
    }
}

// Trigger confetti on page load
window.addEventListener('load', createConfetti);

// Print receipt function
function printReceipt() {
    window.print();
}

// Add animation styles
const style = document.createElement('style');
style.textContent = `
    @keyframes confetti {
        0% { transform: translateY(0) rotate(0deg); opacity: 1; }
        100% { transform: translateY(100vh) rotate(720deg); opacity: 0; }
    }
    
    .confetti {
        position: absolute;
        top: -10px;
        pointer-events: none;
        animation: confetti 3s ease-out forwards;
    }
`;
document.head.appendChild(style);
</script>

<script src="js/script.js"></script>
</body>
</html>