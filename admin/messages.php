<?php
include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'] ?? '';

if(!isset($admin_id)){
   header('location:admin_login.php');
   exit();
}

if(isset($_POST['delete'])){
   $delete_id = $_POST['delete_id'];
   $delete_id = filter_var($delete_id, FILTER_SANITIZE_STRING);
   $delete_message = $conn->prepare("DELETE FROM `messages` WHERE id = ?");
   $delete_message->execute([$delete_id]);
   header('location:messages.php');
   exit();
}

// Get message statistics
$total_messages = $conn->query("SELECT COUNT(*) as count FROM `messages`")->fetch(PDO::FETCH_ASSOC);
$unread_messages = $conn->query("SELECT COUNT(*) as count FROM `messages` WHERE admin_reply IS NULL")->fetch(PDO::FETCH_ASSOC);
$replied_messages = $conn->query("SELECT COUNT(*) as count FROM `messages` WHERE admin_reply IS NOT NULL")->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Messages | Admin</title>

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
      
      .message-card {
         animation: slideIn 0.5s ease forwards;
         transition: all 0.3s ease;
      }
      
      .message-card:hover {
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
      
      .status-unread {
         background: #fee2e2;
         color: #991b1b;
      }
      
      .status-replied {
         background: #d1fae5;
         color: #065f46;
      }
      
      /* Message content truncation */
      .message-content {
         display: -webkit-box;
         -webkit-line-clamp: 3;
         -webkit-box-orient: vertical;
         overflow: hidden;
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
            <h1 class="text-3xl font-bold text-white mb-2">Messages</h1>
            <p class="text-indigo-100">Manage customer inquiries and feedback</p>
         </div>
         <div class="mt-4 md:mt-0 flex gap-3">
            <span class="px-4 py-2 bg-white/20 backdrop-blur-sm text-white rounded-xl text-sm flex items-center">
               <i class="fas fa-envelope mr-2"></i>
               Total: <?= $total_messages['count']; ?>
            </span>
            <span class="px-4 py-2 bg-white/20 backdrop-blur-sm text-white rounded-xl text-sm flex items-center">
               <i class="fas fa-clock mr-2"></i>
               Unread: <?= $unread_messages['count']; ?>
            </span>
            <span class="px-4 py-2 bg-white/20 backdrop-blur-sm text-white rounded-xl text-sm flex items-center">
               <i class="fas fa-check-circle mr-2"></i>
               Replied: <?= $replied_messages['count']; ?>
            </span>
         </div>
      </div>
   </div>
</div>

<!-- Stats Cards -->
<div class="max-w-7xl mx-auto px-4 -mt-6">
   <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
      <div class="bg-white rounded-xl shadow-lg p-6 animate__animated animate__fadeInUp">
         <div class="flex items-center">
            <div class="p-3 bg-indigo-100 rounded-xl">
               <i class="fas fa-envelope text-2xl text-indigo-600"></i>
            </div>
            <div class="ml-4">
               <p class="text-sm text-gray-500">Total Messages</p>
               <h3 class="text-2xl font-bold text-gray-900"><?= $total_messages['count']; ?></h3>
            </div>
         </div>
      </div>
      
      <div class="bg-white rounded-xl shadow-lg p-6 animate__animated animate__fadeInUp animate__delay-1s">
         <div class="flex items-center">
            <div class="p-3 bg-yellow-100 rounded-xl">
               <i class="fas fa-clock text-2xl text-yellow-600"></i>
            </div>
            <div class="ml-4">
               <p class="text-sm text-gray-500">Unread Messages</p>
               <h3 class="text-2xl font-bold text-gray-900"><?= $unread_messages['count']; ?></h3>
            </div>
         </div>
      </div>
      
      <div class="bg-white rounded-xl shadow-lg p-6 animate__animated animate__fadeInUp animate__delay-2s">
         <div class="flex items-center">
            <div class="p-3 bg-green-100 rounded-xl">
               <i class="fas fa-check-circle text-2xl text-green-600"></i>
            </div>
            <div class="ml-4">
               <p class="text-sm text-gray-500">Replied</p>
               <h3 class="text-2xl font-bold text-gray-900"><?= $replied_messages['count']; ?></h3>
            </div>
         </div>
      </div>
   </div>
</div>

<!-- Filter and Search -->
<div class="max-w-7xl mx-auto px-4 mb-6">
   <div class="flex flex-wrap items-center justify-between gap-4">
      <div class="flex flex-wrap gap-2">
         <button class="filter-btn active px-6 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold rounded-xl hover:shadow-lg transition-all" data-filter="all">
            All Messages
         </button>
         <button class="filter-btn px-6 py-2 bg-white text-gray-700 font-semibold rounded-xl hover:bg-gray-100 transition-all border border-gray-200" data-filter="unread">
            Unread
         </button>
         <button class="filter-btn px-6 py-2 bg-white text-gray-700 font-semibold rounded-xl hover:bg-gray-100 transition-all border border-gray-200" data-filter="replied">
            Replied
         </button>
      </div>
      
      <div class="relative">
         <input type="text" 
                id="searchInput"
                placeholder="Search messages..." 
                class="pl-10 pr-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500">
         <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
      </div>
   </div>
</div>

<!-- Messages Grid -->
<section class="px-4 pb-8">
   <div class="max-w-7xl mx-auto">
      
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6" id="messagesGrid">
         
         <?php
         // FIXED: Removed created_at from ORDER BY clause
         $select_messages = $conn->prepare("SELECT * FROM `messages` ORDER BY 
            CASE WHEN admin_reply IS NULL THEN 0 ELSE 1 END, 
            id DESC");
         $select_messages->execute();
         
         if($select_messages->rowCount() > 0){
            while($fetch_messages = $select_messages->fetch(PDO::FETCH_ASSOC)){
               $has_reply = !empty($fetch_messages['admin_reply']);
               $status_class = $has_reply ? 'status-replied' : 'status-unread';
               $status_text = $has_reply ? 'Replied' : 'Unread';
               $status_icon = $has_reply ? 'fa-check-circle' : 'fa-clock';
         ?>
         <div class="message-card bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all" data-status="<?= $has_reply ? 'replied' : 'unread'; ?>">
            <!-- Message Header -->
            <div class="bg-gradient-to-r from-indigo-50 to-purple-50 px-6 py-4 border-b border-gray-200">
               <div class="flex items-center justify-between">
                  <div class="flex items-center space-x-3">
                     <div class="w-10 h-10 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full flex items-center justify-center">
                        <span class="text-white font-bold text-lg">
                           <?= strtoupper(substr($fetch_messages['name'], 0, 1)); ?>
                        </span>
                     </div>
                     <div>
                        <h3 class="font-bold text-gray-900"><?= htmlspecialchars($fetch_messages['name']); ?></h3>
                        <p class="text-xs text-gray-500">ID: #<?= $fetch_messages['id']; ?></p>
                     </div>
                  </div>
                  <span class="status-badge <?= $status_class; ?>">
                     <i class="fas <?= $status_icon; ?> mr-1"></i>
                     <?= $status_text; ?>
                  </span>
               </div>
            </div>
            
            <!-- Message Content -->
            <div class="p-6">
               <!-- Contact Info -->
               <div class="grid grid-cols-2 gap-3 mb-4">
                  <div class="flex items-center text-sm text-gray-600">
                     <i class="fas fa-envelope text-indigo-500 w-4 mr-2"></i>
                     <span class="truncate"><?= htmlspecialchars($fetch_messages['email']); ?></span>
                  </div>
                  <div class="flex items-center text-sm text-gray-600">
                     <i class="fas fa-phone text-indigo-500 w-4 mr-2"></i>
                     <span><?= htmlspecialchars($fetch_messages['number']); ?></span>
                  </div>
               </div>
               
               <!-- Message -->
               <div class="mb-4 p-4 bg-gray-50 rounded-xl">
                  <p class="text-sm text-gray-700 message-content">
                     <?= nl2br(htmlspecialchars($fetch_messages['message'])); ?>
                  </p>
               </div>
               
               <!-- Reply Section (if exists) -->
               <?php if($has_reply): ?>
               <div class="mb-4 p-4 bg-green-50 rounded-xl border border-green-200">
                  <div class="flex items-center mb-2">
                     <i class="fas fa-reply text-green-600 mr-2"></i>
                     <span class="text-xs font-semibold text-green-800">Your Reply</span>
                     <?php if(!empty($fetch_messages['replied_at'])): ?>
                     <span class="text-xs text-green-600 ml-2">
                        (<?= date('M d, Y', strtotime($fetch_messages['replied_at'])); ?>)
                     </span>
                     <?php endif; ?>
                  </div>
                  <p class="text-sm text-gray-700"><?= nl2br(htmlspecialchars($fetch_messages['admin_reply'])); ?></p>
               </div>
               <?php endif; ?>
               
               <!-- Action Buttons -->
               <div class="flex gap-3 mt-4">
                  <a href="reply_message.php?id=<?= $fetch_messages['id']; ?>" 
                     class="flex-1 px-4 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-semibold rounded-xl hover:from-indigo-600 hover:to-purple-700 transition-all text-center">
                     <i class="fas <?= $has_reply ? 'fa-edit' : 'fa-reply'; ?> mr-2"></i>
                     <?= $has_reply ? 'Edit Reply' : 'Reply'; ?>
                  </a>
                  
                  <form action="" method="POST" class="flex-1" onsubmit="return confirm('Delete this message? This action cannot be undone.');">
                     <input type="hidden" name="delete_id" value="<?= $fetch_messages['id']; ?>">
                     <button type="submit" name="delete" class="w-full px-4 py-3 bg-red-500 text-white font-semibold rounded-xl hover:bg-red-600 transition-all">
                        <i class="fas fa-trash-alt mr-2"></i>
                        Delete
                     </button>
                  </form>
               </div>
            </div>
            
            <!-- Message Footer -->
            <div class="px-6 py-3 bg-gray-50 border-t border-gray-200">
               <div class="flex items-center justify-between text-xs text-gray-500">
                  <span><i class="fas fa-hashtag mr-1"></i> ID: <?= $fetch_messages['id']; ?></span>
                  <?php if(!$has_reply): ?>
                  <span class="text-yellow-600"><i class="fas fa-exclamation-circle mr-1"></i> Awaiting reply</span>
                  <?php endif; ?>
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
                     <i class="fas fa-envelope-open-text text-5xl text-white"></i>
                  </div>
                  <h2 class="text-3xl font-bold text-gray-900 mb-4">No Messages Yet</h2>
                  <p class="text-gray-600 mb-8">When customers send you messages, they will appear here.</p>
                  <a href="dashboard.php" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-semibold rounded-xl hover:from-indigo-600 hover:to-purple-700 transition-all">
                     <i class="fas fa-tachometer-alt mr-2"></i>
                     Back to Dashboard
                  </a>
               </div>
            </div>';
         }
         ?>
         
      </div>
      
      <!-- Export Button (if messages exist) -->
      <?php if($select_messages->rowCount() > 0): ?>
      <div class="flex justify-end mt-8">
         <button onclick="exportMessages()" class="px-6 py-3 bg-green-500 text-white font-semibold rounded-xl hover:bg-green-600 transition-all transform hover:scale-105 flex items-center">
            <i class="fas fa-file-export mr-2"></i>
            Export Messages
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

// Search functionality
const searchInput = document.getElementById('searchInput');
if(searchInput) {
   searchInput.addEventListener('input', function() {
      const searchTerm = this.value.toLowerCase();
      
      messageCards.forEach(card => {
         const name = card.querySelector('h3').textContent.toLowerCase();
         const email = card.querySelector('.fa-envelope + span').textContent.toLowerCase();
         const message = card.querySelector('.message-content').textContent.toLowerCase();
         
         if(name.includes(searchTerm) || email.includes(searchTerm) || message.includes(searchTerm)) {
            card.style.display = 'block';
         } else {
            card.style.display = 'none';
         }
      });
   });
}

// Export function (mock)
function exportMessages() {
   const toast = document.createElement('div');
   toast.className = 'fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-xl shadow-lg z-50 animate-slideIn';
   toast.innerHTML = '<i class="fas fa-check-circle mr-2"></i> Messages exported successfully!';
   document.body.appendChild(toast);
   
   setTimeout(() => {
      toast.remove();
   }, 3000);
}

// Confirm delete with better UI
document.querySelectorAll('button[name="delete"]').forEach(button => {
   button.addEventListener('click', function(e) {
      if(!confirm('⚠️ Delete this message?\n\nThis action cannot be undone!')) {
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