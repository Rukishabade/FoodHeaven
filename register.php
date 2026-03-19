<?php
include 'components/connect.php';
session_start();

if(isset($_SESSION['user_id'])){
   header('location:home.php');
}

if(isset($_POST['submit'])){

    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $number = filter_var($_POST['number'], FILTER_SANITIZE_STRING);

    $pass = sha1($_POST['pass']);  // SHA-1 hash
    $cpass = sha1($_POST['cpass']); // SHA-1 hash

    // Check existing user
    $select_user = $conn->prepare("SELECT * FROM `users` WHERE email = ? OR number = ?");
    $select_user->execute([$email, $number]);

    if($select_user->rowCount() > 0){
        $message[] = 'Email or number already exists!';
    } else {
        if($pass != $cpass){
            $message[] = 'Passwords do not match!';
        } else {
            // Insert user
            $insert_user = $conn->prepare("INSERT INTO `users`(name, email, number, password) VALUES(?,?,?,?)");
            $insert_user->execute([$name, $email, $number, $pass]);

            // Auto login
            $_SESSION['user_id'] = $conn->lastInsertId();
            header('location:home.php');
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | Home Plate</title>

<!-- Tailwind -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

<style>
.input-group {
   transition: 0.3s;
}
.input-group:focus-within {
   transform: translateY(-2px);
   box-shadow: 0 10px 20px rgba(255,115,0,0.2);
}
</style>

</head>

<body class="bg-gray-100">

<?php include 'components/user_header.php'; ?>

<!-- Header -->
<section class="bg-gradient-to-r from-orange-500 to-red-600 py-16 text-center text-white">
   <h1 class="text-5xl font-bold mb-2">Join Us 🚀</h1>
   <p>Create your account and start ordering delicious food</p>
</section>

<!-- Register -->
<section class="py-16 px-4">
<div class="max-w-2xl mx-auto">

<div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

<!-- Top -->
<div class="bg-gradient-to-r from-orange-500 to-red-600 p-8 text-center text-white">
   <div class="w-20 h-20 mx-auto mb-4 bg-white/20 rounded-full flex items-center justify-center">
      <i class="fas fa-user-plus text-3xl"></i>
   </div>
   <h2 class="text-3xl font-bold">Create Account</h2>
   <p class="text-white/80 mt-2">It's quick and easy</p>
</div>

<!-- Form -->
<form action="" method="post" class="p-8 space-y-5">

   <div class="input-group">
      <label class="text-sm font-semibold text-gray-600">Name</label>
      <input type="text" name="name" required class="w-full px-4 py-3 mt-1 border rounded-xl focus:ring-2 focus:ring-orange-400 outline-none">
   </div>

   <div class="input-group">
      <label class="text-sm font-semibold text-gray-600">Email</label>
      <input type="email" name="email" required class="w-full px-4 py-3 mt-1 border rounded-xl focus:ring-2 focus:ring-orange-400 outline-none">
   </div>

   <div class="input-group">
      <label class="text-sm font-semibold text-gray-600">Phone</label>
      <input type="number" name="number" required class="w-full px-4 py-3 mt-1 border rounded-xl focus:ring-2 focus:ring-orange-400 outline-none">
   </div>

   <div class="input-group">
      <label class="text-sm font-semibold text-gray-600">Password</label>
      <input type="password" name="pass" id="pass" required class="w-full px-4 py-3 mt-1 border rounded-xl focus:ring-2 focus:ring-orange-400 outline-none">
   </div>

   <div class="input-group">
      <label class="text-sm font-semibold text-gray-600">Confirm Password</label>
      <input type="password" name="cpass" id="cpass" required class="w-full px-4 py-3 mt-1 border rounded-xl focus:ring-2 focus:ring-orange-400 outline-none">
   </div>

   <button type="submit" name="submit"
      class="w-full py-3 bg-gradient-to-r from-orange-500 to-red-600 text-white font-bold rounded-xl hover:scale-105 transition">
      Register Now
   </button>

   <p class="text-center text-gray-600 text-sm">
      Already have an account?
      <a href="login.php" class="text-orange-500 font-semibold hover:underline">Login</a>
   </p>

</form>

<div class="bg-gray-50 p-4 text-center text-sm text-gray-500">
   🔒 Secure Registration
</div>

</div>
</div>
</section>

<?php include 'components/footer.php'; ?>

<!-- JS Validation -->
<script>
const pass = document.getElementById("pass");
const cpass = document.getElementById("cpass");

cpass.addEventListener("keyup", () => {
   if(pass.value !== cpass.value){
      cpass.style.borderColor = "red";
   } else {
      cpass.style.borderColor = "green";
   }
});
</script>

</body>
</html>