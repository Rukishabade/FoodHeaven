<?php
include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:admin_login.php');
   exit();
}

// Handle Add Category
if(isset($_POST['add_category'])){
   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $icon = $_POST['icon'];
   $icon = filter_var($icon, FILTER_SANITIZE_STRING);
   $description = $_POST['description'];
   $description = filter_var($description, FILTER_SANITIZE_STRING);
   
   $check_category = $conn->prepare("SELECT * FROM `categories` WHERE name = ?");
   $check_category->execute([$name]);
   
   if($check_category->rowCount() > 0){
      $message[] = 'Category name already exists!';
   }else{
      $insert_category = $conn->prepare("INSERT INTO `categories`(name, icon, description) VALUES(?,?,?)");
      $insert_category->execute([$name, $icon, $description]);
      $message[] = 'Category added successfully!';
   }
}

// Handle Update Category
if(isset($_POST['update_category'])){
   $cat_id = $_POST['cat_id'];
   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $icon = $_POST['icon'];
   $icon = filter_var($icon, FILTER_SANITIZE_STRING);
   $description = $_POST['description'];
   $description = filter_var($description, FILTER_SANITIZE_STRING);
   $status = isset($_POST['status']) ? 1 : 0;
   
   $update_category = $conn->prepare("UPDATE `categories` SET name = ?, icon = ?, description = ?, status = ? WHERE id = ?");
   $update_category->execute([$name, $icon, $description, $status, $cat_id]);
   $message[] = 'Category updated successfully!';
}

// Handle Delete Category
if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   
   // Check if category has products
   $check_products = $conn->prepare("SELECT COUNT(*) as count FROM `products` WHERE category_id = ?");
   $check_products->execute([$delete_id]);
   $product_count = $check_products->fetch(PDO::FETCH_ASSOC);
   
   if($product_count['count'] > 0){
      $message[] = 'Cannot delete category with existing products!';
   }else{
      $delete_category = $conn->prepare("DELETE FROM `categories` WHERE id = ?");
      $delete_category->execute([$delete_id]);
      $message[] = 'Category deleted successfully!';
   }
}

// Get all categories with product counts
$categories = $conn->prepare("
   SELECT c.*, COUNT(p.id) as product_count 
   FROM `categories` c 
   LEFT JOIN `products` p ON c.id = p.category_id 
   GROUP BY c.id 
   ORDER BY c.id DESC
");
$categories->execute();
$all_categories = $categories->fetchAll(PDO::FETCH_ASSOC);

// Font Awesome icon list for dropdown
$icons = [
   'fa-utensils', 'fa-hamburger', 'fa-pizza-slice', 'fa-coffee', 'fa-ice-cream',
   'fa-cocktail', 'fa-wine-glass-alt', 'fa-beer', 'fa-bread-slice', 'fa-cheese',
   'fa-egg', 'fa-fish', 'fa-drumstick-bite', 'fa-carrot', 'fa-apple-alt',
   'fa-cookie', 'fa-candy-cane', 'fa-cake-candles', 'fa-bowl-food', 'fa-mug-hot'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Manage Categories | Admin</title>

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
      
      .category-card {
         animation: slideIn 0.5s ease forwards;
         transition: all 0.3s ease;
      }
      
      .category-card:hover {
         transform: translateY(-5px);
         box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
      }
      
      .status-badge {
         padding: 0.25rem 0.75rem;
         border-radius: 9999px;
         font-size: 0.75rem;
         font-weight: 600;
      }
      
      .status-active {
         background: #d1fae5;
         color: #065f46;
      }
      
      .status-inactive {
         background: #fee2e2;
         color: #991b1b;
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
            <h1 class="text-3xl font-bold text-white mb-2">Manage Categories</h1>
            <p class="text-indigo-100">Add, edit, and remove product categories</p>
         </div>
         <div class="mt-4 md:mt-0 flex gap-3">
            <span class="px-4 py-2 bg-white/20 backdrop-blur-sm text-white rounded-xl text-sm flex items-center">
               <i class="fas fa-tags mr-2"></i>
               Total: <?= count($all_categories); ?> Categories
            </span>
         </div>
      </div>
   </div>
</div>

<!-- Add Category Form -->
<section class="px-4 py-8">
   <div class="max-w-3xl mx-auto">
      <div class="bg-white rounded-2xl shadow-xl overflow-hidden animate__animated animate__fadeInUp">
         <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-6 py-4">
            <h2 class="text-xl font-bold text-white flex items-center">
               <i class="fas fa-plus-circle mr-3"></i>
               Add New Category
            </h2>
         </div>
         
         <form action="" method="POST" class="p-6 space-y-6">
            <!-- Category Name -->
            <div class="space-y-2">
               <label class="block text-sm font-semibold text-gray-700">
                  <i class="fas fa-tag text-indigo-500 mr-2"></i>
                  Category Name
               </label>
               <input type="text" 
                      name="name" 
                      required 
                      placeholder="e.g., Fast Food, Main Dish, Drinks"
                      maxlength="100" 
                      class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all outline-none">
            </div>
            
            <!-- Category Icon -->
            <div class="space-y-2">
               <label class="block text-sm font-semibold text-gray-700">
                  <i class="fas fa-icons text-indigo-500 mr-2"></i>
                  Category Icon
               </label>
               <select name="icon" class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all outline-none" required>
                  <option value="" disabled selected>-- Select an Icon --</option>
                  <?php foreach($icons as $icon): ?>
                     <option value="<?= $icon; ?>">
                        <i class="fas <?= $icon; ?>"></i> <?= $icon; ?>
                     </option>
                  <?php endforeach; ?>
               </select>
            </div>
            
            <!-- Category Description -->
            <div class="space-y-2">
               <label class="block text-sm font-semibold text-gray-700">
                  <i class="fas fa-align-left text-indigo-500 mr-2"></i>
                  Description (Optional)
               </label>
               <textarea name="description" 
                         rows="3"
                         placeholder="Enter category description..."
                         class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all outline-none resize-none"></textarea>
            </div>
            
            <!-- Submit Button -->
            <button type="submit" 
                    name="add_category" 
                    class="w-full px-6 py-4 bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-bold text-lg rounded-xl hover:from-indigo-600 hover:to-purple-700 transition-all transform hover:scale-105 shadow-lg flex items-center justify-center group">
               <i class="fas fa-plus-circle mr-2 group-hover:rotate-90 transition-transform"></i>
               Add Category
            </button>
         </form>
      </div>
   </div>
</section>

<!-- Categories Grid -->
<section class="px-4 pb-8">
   <div class="max-w-7xl mx-auto">
      
      <!-- Section Header -->
      <div class="flex items-center justify-between mb-6">
         <h2 class="text-2xl font-bold text-gray-900 flex items-center">
            <i class="fas fa-tags text-indigo-600 mr-3"></i>
            All Categories (<?= count($all_categories); ?>)
         </h2>
         
         <!-- Search -->
         <div class="relative">
            <input type="text" 
                   id="searchInput"
                   placeholder="Search categories..." 
                   class="pl-10 pr-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
         </div>
      </div>
      
      <!-- Categories Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="categoriesGrid">
         
         <?php if(count($all_categories) > 0): ?>
            <?php foreach($all_categories as $category): ?>
            <div class="category-card bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all">
               <!-- Card Header -->
               <div class="bg-gradient-to-r from-indigo-50 to-purple-50 px-6 py-4 border-b border-gray-200">
                  <div class="flex items-center justify-between">
                     <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center">
                           <i class="fas <?= htmlspecialchars($category['icon']); ?> text-2xl text-white"></i>
                        </div>
                        <div>
                           <h3 class="font-bold text-gray-900"><?= htmlspecialchars($category['name']); ?></h3>
                           <p class="text-xs text-gray-500">ID: #<?= $category['id']; ?></p>
                        </div>
                     </div>
                     <span class="status-badge <?= $category['status'] ? 'status-active' : 'status-inactive'; ?>">
                        <?= $category['status'] ? 'Active' : 'Inactive'; ?>
                     </span>
                  </div>
               </div>
               
               <!-- Card Body -->
               <div class="p-6">
                  <!-- Description -->
                  <?php if(!empty($category['description'])): ?>
                  <p class="text-sm text-gray-600 mb-4 line-clamp-2">
                     <?= htmlspecialchars($category['description']); ?>
                  </p>
                  <?php endif; ?>
                  
                  <!-- Stats -->
                  <div class="grid grid-cols-2 gap-3 mb-4">
                     <div class="bg-gray-50 rounded-xl p-3 text-center">
                        <p class="text-xs text-gray-500">Products</p>
                        <p class="text-xl font-bold text-indigo-600"><?= $category['product_count']; ?></p>
                     </div>
                     <div class="bg-gray-50 rounded-xl p-3 text-center">
                        <p class="text-xs text-gray-500">Icon</p>
                        <p class="text-sm font-mono text-gray-600 truncate"><?= $category['icon']; ?></p>
                     </div>
                  </div>
                  
                  <!-- Action Buttons -->
                  <div class="flex gap-2">
                     <button onclick="openEditModal(<?= htmlspecialchars(json_encode($category)); ?>)" 
                             class="flex-1 px-4 py-3 bg-indigo-500 text-white font-semibold rounded-xl hover:bg-indigo-600 transition-all">
                        <i class="fas fa-edit mr-2"></i>Edit
                     </button>
                     
                     <?php if($category['product_count'] == 0): ?>
                     <a href="categories.php?delete=<?= $category['id']; ?>" 
                        onclick="return confirm('Delete this category? This action cannot be undone.');" 
                        class="px-4 py-3 bg-red-500 text-white font-semibold rounded-xl hover:bg-red-600 transition-all">
                        <i class="fas fa-trash-alt"></i>
                     </a>
                     <?php else: ?>
                     <button disabled 
                             class="px-4 py-3 bg-gray-300 text-gray-500 font-semibold rounded-xl cursor-not-allowed"
                             title="Cannot delete category with existing products">
                        <i class="fas fa-trash-alt"></i>
                     </button>
                     <?php endif; ?>
                  </div>
               </div>
            </div>
            <?php endforeach; ?>
         <?php else: ?>
            <div class="col-span-full text-center py-16">
               <div class="bg-white rounded-3xl shadow-2xl p-12 max-w-md mx-auto">
                  <div class="w-32 h-32 mx-auto mb-6 bg-gradient-to-br from-indigo-400 to-purple-500 rounded-full flex items-center justify-center">
                     <i class="fas fa-tags text-5xl text-white"></i>
                  </div>
                  <h2 class="text-3xl font-bold text-gray-900 mb-4">No Categories Yet</h2>
                  <p class="text-gray-600 mb-8">Start adding categories to organize your products.</p>
               </div>
            </div>
         <?php endif; ?>
      </div>
   </div>
</section>

<!-- Edit Category Modal -->
<div id="editModal" class="fixed inset-0 bg-black/50 flex items-center justify-center hidden z-50">
   <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg mx-4 animate__animated animate__fadeInUp">
      <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-6 py-4 rounded-t-2xl">
         <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-white flex items-center">
               <i class="fas fa-edit mr-3"></i>
               Edit Category
            </h2>
            <button onclick="closeEditModal()" class="text-white/80 hover:text-white transition-colors">
               <i class="fas fa-times text-2xl"></i>
            </button>
         </div>
      </div>
      
      <form action="" method="POST" class="p-6 space-y-6">
         <input type="hidden" name="cat_id" id="edit_cat_id">
         
         <div class="space-y-2">
            <label class="block text-sm font-semibold text-gray-700">Category Name</label>
            <input type="text" name="name" id="edit_name" required 
                   class="w-full px-5 py-3 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all outline-none">
         </div>
         
         <div class="space-y-2">
            <label class="block text-sm font-semibold text-gray-700">Category Icon</label>
            <select name="icon" id="edit_icon" class="w-full px-5 py-3 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all outline-none" required>
               <option value="" disabled>-- Select an Icon --</option>
               <?php foreach($icons as $icon): ?>
                  <option value="<?= $icon; ?>"><?= $icon; ?></option>
               <?php endforeach; ?>
            </select>
         </div>
         
         <div class="space-y-2">
            <label class="block text-sm font-semibold text-gray-700">Description</label>
            <textarea name="description" id="edit_description" rows="3"
                      class="w-full px-5 py-3 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all outline-none resize-none"></textarea>
         </div>
         
         <div class="flex items-center space-x-2">
            <input type="checkbox" name="status" id="edit_status" class="w-5 h-5 text-indigo-600 rounded focus:ring-indigo-500">
            <label class="text-sm font-semibold text-gray-700">Active</label>
         </div>
         
         <div class="flex gap-3 pt-4">
            <button type="submit" name="update_category" 
                    class="flex-1 px-6 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-semibold rounded-xl hover:from-indigo-600 hover:to-purple-700 transition-all">
               <i class="fas fa-save mr-2"></i>
               Update Category
            </button>
            <button type="button" onclick="closeEditModal()" 
                    class="px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-xl hover:bg-gray-300 transition-all">
               Cancel
            </button>
         </div>
      </form>
   </div>
</div>

<!-- Back to Products Button -->
<div class="fixed bottom-8 right-8">
   <a href="products.php" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-full shadow-lg hover:shadow-xl transition-all flex items-center gap-2">
      <i class="fas fa-arrow-left"></i>
      Back to Products
   </a>
</div>

<script>
// Search functionality
const searchInput = document.getElementById('searchInput');
const categoryCards = document.querySelectorAll('.category-card');

if(searchInput) {
   searchInput.addEventListener('input', function() {
      const searchTerm = this.value.toLowerCase();
      
      categoryCards.forEach(card => {
         const title = card.querySelector('h3').textContent.toLowerCase();
         if(title.includes(searchTerm)) {
            card.style.display = 'block';
         } else {
            card.style.display = 'none';
         }
      });
   });
}

// Edit Modal functions
function openEditModal(category) {
   document.getElementById('edit_cat_id').value = category.id;
   document.getElementById('edit_name').value = category.name;
   document.getElementById('edit_icon').value = category.icon;
   document.getElementById('edit_description').value = category.description || '';
   document.getElementById('edit_status').checked = category.status == 1;
   
   document.getElementById('editModal').classList.remove('hidden');
}

function closeEditModal() {
   document.getElementById('editModal').classList.add('hidden');
}

// Close modal when clicking outside
document.getElementById('editModal').addEventListener('click', function(e) {
   if(e.target === this) {
      closeEditModal();
   }
});

// Icon preview in dropdown (optional enhancement)
document.querySelectorAll('select[name="icon"] option').forEach(option => {
   if(option.value) {
      const iconClass = option.value;
      option.innerHTML = `<i class="fas ${iconClass}"></i> ${iconClass}`;
   }
});

// Add slideIn animation
const style = document.createElement('style');
style.textContent = `
   .line-clamp-2 {
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
   }
`;
document.head.appendChild(style);
</script>

</body>
</html>