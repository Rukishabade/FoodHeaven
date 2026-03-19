<?php
include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:admin_login.php');
   exit();
}

$message_id = $_GET['id'];

if(isset($_POST['send_reply'])){
   $reply_message = $_POST['reply_message'];
   $reply_message = filter_var($reply_message, FILTER_SANITIZE_STRING);
   
   // Get message details
   $select_message = $conn->prepare("SELECT * FROM `messages` WHERE id = ?");
   $select_message->execute([$message_id]);
   $fetch_message = $select_message->fetch(PDO::FETCH_ASSOC);
   
   // Save reply
   $update_reply = $conn->prepare("UPDATE `messages` SET admin_reply = ?, reply_read = 0, replied_at = NOW() WHERE id = ?");
   $update_reply->execute([$reply_message, $message_id]);
   
   // Send email
   $to = $fetch_message['email'];
   $subject = "Reply from Food Store";
   $message_body = $reply_message;
   $headers = "From: noreply@foodstore.com";
   
   mail($to, $subject, $message_body, $headers);
   $success_msg = 'Reply sent successfully!';
}

// Get message
$select_message = $conn->prepare("SELECT * FROM `messages` WHERE id = ?");
$select_message->execute([$message_id]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reply</title>

<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body{font-family:Poppins;background:linear-gradient(135deg,#667eea,#764ba2);min-height:100vh;}
.card{background:white;border-radius:20px;padding:30px;box-shadow:0 10px 30px rgba(0,0,0,0.2);}
textarea{resize:none;}
</style>

</head>
<body>

<?php include '../components/admin_header.php'; ?>

<section class="flex justify-center items-center min-h-screen p-6">

<div class="card w-full max-w-3xl">

<?php if($select_message->rowCount() > 0): 
$fetch_message = $select_message->fetch(PDO::FETCH_ASSOC);
?>

<!-- ✅ SINGLE FORM START -->
<form method="POST">

<h2 class="text-3xl font-bold mb-6 text-center text-orange-600">
Reply to Message
</h2>

<!-- Customer Info -->
<div class="mb-6 space-y-2">
<p><strong>Name:</strong> <?= htmlspecialchars($fetch_message['name']); ?></p>
<p><strong>Email:</strong> <?= htmlspecialchars($fetch_message['email']); ?></p>
<p><strong>Phone:</strong> <?= htmlspecialchars($fetch_message['number']); ?></p>
</div>

<!-- Message -->
<div class="bg-gray-100 p-4 rounded-lg mb-6">
<p><?= nl2br(htmlspecialchars($fetch_message['message'])); ?></p>
</div>

<!-- Previous Reply -->
<?php if(!empty($fetch_message['admin_reply'])): ?>
<div class="bg-green-100 p-4 rounded-lg mb-6">
<p><strong>Previous Reply:</strong></p>
<p><?= nl2br(htmlspecialchars($fetch_message['admin_reply'])); ?></p>
</div>
<?php endif; ?>

<!-- Reply Box -->
<textarea 
name="reply_message" 
required 
maxlength="1000"
class="w-full p-4 border rounded-lg mb-4"
placeholder="Type reply..."><?= htmlspecialchars($fetch_message['admin_reply'] ?? ''); ?></textarea>

<!-- Buttons -->
<div class="flex gap-4">
<button 
type="submit" 
name="send_reply"
class="flex-1 bg-orange-500 text-white py-3 rounded-lg hover:bg-orange-600">
<?= !empty($fetch_message['admin_reply']) ? 'Update Reply' : 'Send Reply'; ?>
</button>

<a href="messages.php" class="flex-1 bg-gray-300 text-center py-3 rounded-lg">
Cancel
</a>
</div>

</form>
<!-- ✅ SINGLE FORM END -->

<?php else: ?>

<p class="text-red-500 text-center">Message not found</p>

<?php endif; ?>

</div>
</section>

<?php
if(isset($success_msg)){
   echo '<script>alert("'.$success_msg.'"); window.location.href="messages.php";</script>';
}
?>

</body>
</html>