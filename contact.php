<?php
include 'components/connect.php';
session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
   header('location:login.php');
   exit();
};

if(isset($_POST['send'])){
   $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
   $email = filter_var($_POST['email'], FILTER_SANITIZE_STRING);
   $number = filter_var($_POST['number'], FILTER_SANITIZE_STRING);
   $msg = filter_var($_POST['msg'], FILTER_SANITIZE_STRING);

   $select_message = $conn->prepare("SELECT * FROM `messages` WHERE name = ? AND email = ? AND number = ? AND message = ?");
   $select_message->execute([$name, $email, $number, $msg]);

   if($select_message->rowCount() > 0){
      $message[] = 'already sent message!';
   }else{
      $insert_message = $conn->prepare("INSERT INTO `messages`(user_id, name, email, number, message) VALUES(?,?,?,?,?)");
      $insert_message->execute([$user_id, $name, $email, $number, $msg]);
      $message[] = 'sent message successfully!';
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact</title>

<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
   <script src="https://cdn.tailwindcss.com"></script>
   
   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   
   <!-- Google Fonts -->
   <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
   
<style>
body {
   font-family: 'Poppins', sans-serif;
   background: linear-gradient(-45deg,#667eea,#764ba2,#ff6a00,#ee0979);
   background-size: 400% 400%;
   animation: gradient 12s ease infinite;
}
@keyframes gradient {
   0%{background-position:0% 50%;}
   50%{background-position:100% 50%;}
   100%{background-position:0% 50%;}
}
.glass {
   background: rgba(255,255,255,0.95);
   backdrop-filter: blur(10px);
}
.error {
   color: red;
   font-size: 13px;
}
</style>
</head>

<body>

<?php include 'components/user_header.php'; ?>

<section class="min-h-screen flex items-center justify-center px-4 py-10">

<div class="max-w-5xl w-full grid md:grid-cols-2 gap-6 items-center">

<!-- LEFT SIDE IMAGE -->
<div class="hidden md:block">
   <img src="images/contact-img.svg" class="w-full animate-bounce" alt="">
</div>

<!-- FORM CARD -->
<div class="glass rounded-3xl shadow-2xl p-8">

<h2 class="text-3xl font-bold text-center text-orange-500 mb-6">
Contact Us
</h2>

<form action="" method="post" class="space-y-5">

<!-- NAME -->
<div>
   <label class="text-sm font-semibold">Name</label>
   <div class="flex items-center border rounded-lg px-3 mt-1">
      <i class="fa fa-user text-gray-400"></i>
      <input type="text" name="name" id="name" maxlength="50" class="w-full p-3 outline-none" placeholder="Enter your name" required>
   </div>
   <span id="name-error" class="error"></span>
</div>

<!-- PHONE -->
<div>
   <label class="text-sm font-semibold">Phone</label>
   <div class="flex items-center border rounded-lg px-3 mt-1">
      <i class="fa fa-phone text-gray-400"></i>
      <input type="number" name="number" id="number" maxlength="10" class="w-full p-3 outline-none" placeholder="Enter phone number" required>
   </div>
   <span id="number-error" class="error"></span>
</div>

<!-- EMAIL -->
<div>
   <label class="text-sm font-semibold">Email</label>
   <div class="flex items-center border rounded-lg px-3 mt-1">
      <i class="fa fa-envelope text-gray-400"></i>
      <input type="email" name="email" id="email" maxlength="50" class="w-full p-3 outline-none" placeholder="Enter your email" required>
   </div>
   <span id="email-error" class="error"></span>
</div>

<!-- MESSAGE -->
<div>
   <label class="text-sm font-semibold">Message</label>
   <textarea name="msg" id="msg" maxlength="500" rows="5"
   class="w-full border rounded-lg p-3 outline-none mt-1"
   placeholder="Write your message..." required></textarea>
   <span id="msg-error" class="error"></span>
</div>

<!-- BUTTON -->
<button type="submit" name="send"
class="w-full bg-gradient-to-r from-orange-500 to-red-600 text-white py-3 rounded-lg font-semibold hover:scale-105 transition">
   Send Message
</button>

</form>

</div>

</div>
</section>

<?php include 'components/footer.php'; ?>

<!-- VALIDATION SCRIPT (UNCHANGED) -->
<script>
const nameInput = document.getElementById("name");
const numberInput = document.getElementById("number");
const emailInput = document.getElementById("email");
const msgInput = document.getElementById("msg");

const nameErrorSpan = document.getElementById("name-error");
const numberErrorSpan = document.getElementById("number-error");
const emailErrorSpan = document.getElementById("email-error");
const msgErrorSpan = document.getElementById("msg-error");

nameInput.addEventListener("input", validateName);
numberInput.addEventListener("input", validateNumber);
emailInput.addEventListener("input", validateEmail);
msgInput.addEventListener("input", validateMsg);

function validateName() {
  const name = nameInput.value;
  nameErrorSpan.textContent = name.length < 4 ? "At least 4 characters required" : "";
}

function validateNumber() {
  const number = numberInput.value;
  if (number.length !== 10) {
    numberErrorSpan.textContent = "Enter 10-digit number";
  } else if (number[0] !== "9" || !["8","7","6"].includes(number[1])) {
    numberErrorSpan.textContent = "Invalid Nepali number";
  } else {
    numberErrorSpan.textContent = "";
  }
}

function validateEmail() {
  const email = emailInput.value;
  const regex = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
  emailErrorSpan.textContent = !regex.test(email) ? "Invalid email" : "";
}

function validateMsg() {
  msgErrorSpan.textContent = msgInput.value === "" ? "Enter message" : "";
}
</script>

</body>
</html>