<?php
include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:admin_login.php');
   exit();
};

// Get all active categories for dropdown
$categories = $conn->prepare("SELECT * FROM `categories` WHERE status = 1 ORDER BY name");
$categories->execute();
$all_categories = $categories->fetchAll(PDO::FETCH_ASSOC);

if(isset($_POST['update'])){

   $pid = $_POST['pid'];
   $pid = filter_var($pid, FILTER_SANITIZE_STRING);
   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $price = $_POST['price'];
   $price = filter_var($price, FILTER_SANITIZE_STRING);
   $category_id = $_POST['category_id']; // Changed from category to category_id
   $category_id = filter_var($category_id, FILTER_SANITIZE_NUMBER_INT);

   // Update product with category_id
   $update_product = $conn->prepare("UPDATE `products` SET name = ?, category_id = ?, price = ? WHERE id = ?");
   $update_product->execute([$name, $category_id, $price, $pid]);

   $message[] = 'product updated successfully!';

   $old_image = $_POST['old_image'];
   $image = $_FILES['image']['name'];
   $image = filter_var($image, FILTER_SANITIZE_STRING);
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = '../uploaded_img/'.$image;

   if(!empty($image)){
      if($image_size > 2000000){
         $message[] = 'image size is too large!';
      }else{
         $update_image = $conn->prepare("UPDATE `products` SET image = ? WHERE id = ?");
         $update_image->execute([$image, $pid]);
         move_uploaded_file($image_tmp_name, $image_folder);
         unlink('../uploaded_img/'.$old_image);
         $message[] = 'image updated successfully!';
      }
   }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Update Product | Admin</title>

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
      
      /* Form animations */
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
      
      .update-container {
         animation: slideIn 0.5s ease forwards;
      }
      
      /* Image preview */
      .image-preview {
         transition: all 0.3s ease;
         border: 4px solid white;
         box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
      }
      
      .image-preview:hover {
         transform: scale(1.02);
         box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
      }
      
      /* Input focus effects */
      .input-group:focus-within {
         transform: translateY(-2px);
      }
   </style>
</head>
<body class="bg-gray-50">

<?php include '../components/admin_header.php' ?>

<!-- Page Header -->
<div class="bg-gradient-to-r from-indigo-600 to-purple-600 py-8 px-4">
   <div class="max-w-4xl mx-auto">
      <div class="flex flex-col md:flex-row md:items-center md:justify-between">
         <div>
            <h1 class="text-3xl font-bold text-white mb-2">Update Product</h1>
            <p class="text-indigo-100">Modify product details and information</p>
         </div>
         <div class="mt-4 md:mt-0">
            <a href="products.php" class="inline-flex items-center px-4 py-2 bg-white/20 backdrop-blur-sm text-white rounded-xl hover:bg-white/30 transition-all">
               <i class="fas fa-arrow-left mr-2"></i>
               Back to Products
            </a>
         </div>
      </div>
   </div>
</div>

<!-- Update Product Section -->
<section class="py-12 px-4">
   <div class="max-w-3xl mx-auto">
      
      <?php
         $update_id = $_GET['update'];
         // Updated query to join with categories table
         $show_products = $conn->prepare("
            SELECT p.*, c.name as category_name, c.icon as category_icon 
            FROM `products` p 
            LEFT JOIN `categories` c ON p.category_id = c.id 
            WHERE p.id = ?
         ");
         $show_products->execute([$update_id]);
         if($show_products->rowCount() > 0){
            while($fetch_products = $show_products->fetch(PDO::FETCH_ASSOC)){  
      ?>
      
      <!-- Update Form Card -->
      <div class="update-container bg-white rounded-3xl shadow-2xl overflow-hidden">
         
         <!-- Card Header -->
         <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-8 py-6">
            <div class="flex items-center space-x-4">
               <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center">
                  <i class="fas fa-edit text-3xl text-white"></i>
               </div>
               <div>
                  <h2 class="text-2xl font-bold text-white">Edit Product</h2>
                  <p class="text-indigo-100 text-sm mt-1">Update the product information below</p>
               </div>
            </div>
         </div>
         
         <!-- Form Body -->
         <div class="p-8">
            
            <form action="" method="POST" enctype="multipart/form-data" class="space-y-8">
               <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">
               <input type="hidden" name="old_image" value="<?= $fetch_products['image']; ?>">
               
               <!-- Current Image Preview -->
               <div class="text-center">
                  <div class="relative inline-block">
                     <img src="../uploaded_img/<?= $fetch_products['image']; ?>" 
                          alt="Current Product" 
                          class="image-preview w-48 h-48 object-cover rounded-2xl mx-auto">
                     <div class="absolute -top-2 -right-2 bg-green-500 text-white text-xs px-3 py-1 rounded-full">
                        Current
                     </div>
                  </div>
                  <p class="text-sm text-gray-500 mt-3">Current Product Image</p>
               </div>
               
               <!-- Product Name -->
               <div class="space-y-2 input-group transition-all duration-300">
                  <label class="block text-sm font-semibold text-gray-700">
                     <i class="fas fa-tag text-indigo-500 mr-2"></i>
                     Product Name
                  </label>
                  <input type="text" 
                         name="name" 
                         required 
                         maxlength="100" 
                         value="<?= htmlspecialchars($fetch_products['name']); ?>"
                         placeholder="Enter product name"
                         class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all outline-none">
               </div>
               
               <!-- Price and Category Grid -->
               <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                  
                  <!-- Price -->
                  <div class="space-y-2 input-group transition-all duration-300">
                     <label class="block text-sm font-semibold text-gray-700">
                        <i class="fas fa-rupee-sign text-indigo-500 mr-2"></i>
                        Price (Rs.)
                     </label>
                     <input type="number" 
                            name="price" 
                            required 
                            min="0" 
                            max="9999999999" 
                            value="<?= $fetch_products['price']; ?>"
                            placeholder="0.00"
                            onkeypress="if(this.value.length == 10) return false;"
                            class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all outline-none">
                  </div>
                  
                  <!-- Category - Dynamic from Database -->
                  <div class="space-y-2 input-group transition-all duration-300">
                     <label class="block text-sm font-semibold text-gray-700">
                        <i class="fas fa-list text-indigo-500 mr-2"></i>
                        Category
                     </label>
                     <select name="category_id" class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all outline-none" required>
                        <option value="" disabled>-- Select Category --</option>
                        <?php foreach($all_categories as $category): ?>
                           <option value="<?= $category['id']; ?>" 
                                   <?= ($category['id'] == $fetch_products['category_id']) ? 'selected' : ''; ?>>
                              <i class="fas <?= $category['icon']; ?>"></i>
                              <?= htmlspecialchars($category['name']); ?>
                           </option>
                        <?php endforeach; ?>
                     </select>
                     <p class="text-xs text-gray-500 mt-1">Current: <?= htmlspecialchars($fetch_products['category_name'] ?? 'Uncategorized'); ?></p>
                  </div>
               </div>
               
               <!-- Image Upload -->
               <div class="space-y-2">
                  <label class="block text-sm font-semibold text-gray-700">
                     <i class="fas fa-image text-indigo-500 mr-2"></i>
                     Update Image (Optional)
                  </label>
                  <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-indigo-500 transition-all cursor-pointer" id="dropzone">
                     <input type="file" 
                            name="image" 
                            id="imageInput"
                            class="hidden" 
                            accept="image/jpg, image/jpeg, image/png, image/webp">
                     <div id="uploadPrompt">
                        <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-3"></i>
                        <p class="text-gray-600">Click or drag & drop to upload new image</p>
                        <p class="text-xs text-gray-500 mt-2">PNG, JPG, JPEG, WEBP (Max 2MB)</p>
                     </div>
                     <div id="imagePreview" class="hidden">
                        <img src="#" alt="Preview" class="max-h-48 mx-auto rounded-lg">
                        <p class="text-sm text-green-600 mt-2"><i class="fas fa-check-circle"></i> New image selected</p>
                     </div>
                  </div>
               </div>
               
               <!-- Action Buttons -->
               <div class="flex flex-col sm:flex-row gap-4 pt-4">
                  <button type="submit" 
                          name="update" 
                          class="flex-1 px-6 py-4 bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-bold text-lg rounded-xl hover:from-indigo-600 hover:to-purple-700 transition-all transform hover:scale-105 shadow-lg flex items-center justify-center group">
                     <i class="fas fa-save mr-2 group-hover:scale-110 transition-transform"></i>
                     Update Product
                  </button>
                  
                  <a href="products.php" 
                     class="flex-1 px-6 py-4 bg-gray-200 text-gray-700 font-bold text-lg rounded-xl hover:bg-gray-300 transition-all flex items-center justify-center">
                     <i class="fas fa-times mr-2"></i>
                     Cancel
                  </a>
               </div>
            </form>
            
         </div>
         
         <!-- Card Footer -->
         <div class="px-8 py-4 bg-gray-50 border-t border-gray-200">
            <div class="flex items-center justify-between text-sm text-gray-500">
               <span><i class="fas fa-info-circle text-blue-500 mr-1"></i> Product ID: #<?= $fetch_products['id']; ?></span>
               <span><i class="fas fa-clock text-gray-400 mr-1"></i> Last updated: Just now</span>
            </div>
         </div>
      </div>
      
      <?php
         }
      } else {
         echo '
         <div class="text-center py-16">
            <div class="bg-white rounded-3xl shadow-2xl p-12 max-w-md mx-auto">
               <div class="w-32 h-32 mx-auto mb-6 bg-gradient-to-br from-indigo-400 to-purple-500 rounded-full flex items-center justify-center">
                  <i class="fas fa-exclamation-circle text-5xl text-white"></i>
               </div>
               <h2 class="text-3xl font-bold text-gray-900 mb-4">Product Not Found</h2>
               <p class="text-gray-600 mb-8">The product you\'re trying to update doesn\'t exist.</p>
               <a href="products.php" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-semibold rounded-xl hover:from-indigo-600 hover:to-purple-700 transition-all">
                  <i class="fas fa-arrow-left mr-2"></i>
                  Back to Products
               </a>
            </div>
         </div>';
      }
      ?>
      
   </div>
</section>

<!-- custom js file link  -->
<script src="../js/admin_script.js"></script>

<script>
// Image upload preview
const dropzone = document.getElementById('dropzone');
const imageInput = document.getElementById('imageInput');
const uploadPrompt = document.getElementById('uploadPrompt');
const imagePreview = document.getElementById('imagePreview');
const previewImg = imagePreview ? imagePreview.querySelector('img') : null;

if(dropzone && imageInput) {
   dropzone.addEventListener('click', () => imageInput.click());

   dropzone.addEventListener('dragover', (e) => {
      e.preventDefault();
      dropzone.classList.add('border-indigo-500', 'bg-indigo-50');
   });

   dropzone.addEventListener('dragleave', () => {
      dropzone.classList.remove('border-indigo-500', 'bg-indigo-50');
   });

   dropzone.addEventListener('drop', (e) => {
      e.preventDefault();
      dropzone.classList.remove('border-indigo-500', 'bg-indigo-50');
      
      const file = e.dataTransfer.files[0];
      if(file && file.type.startsWith('image/')) {
         imageInput.files = e.dataTransfer.files;
         showPreview(file);
      }
   });

   imageInput.addEventListener('change', function() {
      if(this.files[0]) {
         showPreview(this.files[0]);
      }
   });
}

function showPreview(file) {
   if(!previewImg) return;
   
   const reader = new FileReader();
   reader.onload = function(e) {
      previewImg.src = e.target.result;
      uploadPrompt.classList.add('hidden');
      imagePreview.classList.remove('hidden');
   }
   reader.readAsDataURL(file);
}

// Form validation
document.querySelector('form')?.addEventListener('submit', function(e) {
   const name = this.querySelector('input[name="name"]').value.trim();
   const price = this.querySelector('input[name="price"]').value;
   
   if(name.length < 3) {
      e.preventDefault();
      alert('Product name must be at least 3 characters long');
   } else if(price <= 0) {
      e.preventDefault();
      alert('Price must be greater than 0');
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
`;
document.head.appendChild(style);
</script>

</body>
</html>