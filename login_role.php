<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   header('location:home.php');
}

if(isset($_SESSION['admin_id'])){
   header('location:admin/dashboard.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login - Select Role</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

   <style>
      .role-container {
         display: flex;
         align-items: center;
         justify-content: center;
         min-height: 100vh;
         background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
         padding: 2rem;
      }

      .role-box {
         background: var(--white);
         border-radius: 1rem;
         box-shadow: 0 15px 40px rgba(0,0,0,0.2);
         padding: 3rem;
         max-width: 500px;
         width: 100%;
         text-align: center;
      }

      .role-title {
         font-size: 3rem;
         color: var(--black);
         margin-bottom: 1rem;
         font-weight: 700;
      }

      .role-subtitle {
         font-size: 1.6rem;
         color: var(--light-color);
         margin-bottom: 3rem;
      }

      .role-buttons {
         display: grid;
         grid-template-columns: 1fr 1fr;
         gap: 1.5rem;
         margin-bottom: 2rem;
      }

      .role-btn {
         display: flex;
         flex-direction: column;
         align-items: center;
         justify-content: center;
         padding: 2rem;
         gap: 1rem;
         border: 2px solid #ddd;
         border-radius: 1rem;
         background-color: #f9f9f9;
         cursor: pointer;
         transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
         text-decoration: none;
         color: var(--black);
      }

      .role-btn:hover {
         border-color: var(--yellow);
         background: linear-gradient(135deg, rgba(254, 211, 48, 0.1) 0%, rgba(254, 211, 48, 0.05) 100%);
         transform: translateY(-8px);
         box-shadow: 0 12px 30px rgba(254, 211, 48, 0.3);
      }

      .role-btn i {
         font-size: 3rem;
         color: var(--yellow);
      }

      .role-btn.admin:hover {
         border-color: #4834d4;
         background: linear-gradient(135deg, rgba(72, 52, 212, 0.1) 0%, rgba(72, 52, 212, 0.05) 100%);
         box-shadow: 0 12px 30px rgba(72, 52, 212, 0.3);
      }

      .role-btn.admin:hover i {
         color: #4834d4;
      }

      .role-btn-title {
         font-size: 1.8rem;
         font-weight: 600;
         color: var(--black);
      }

      .role-btn-text {
         font-size: 1.4rem;
         color: var(--light-color);
      }

      .role-divider {
         display: flex;
         align-items: center;
         gap: 1rem;
         margin: 2rem 0;
         color: var(--light-color);
      }

      .role-divider::before,
      .role-divider::after {
         content: '';
         flex: 1;
         height: 2px;
         background-color: #ddd;
      }

      .back-link {
         display: inline-block;
         margin-top: 1rem;
         color: var(--yellow);
         text-decoration: none;
         font-size: 1.5rem;
         transition: all 0.3s ease;
      }

      .back-link:hover {
         color: var(--black);
         text-decoration: underline;
      }

      @media (max-width: 600px) {
         .role-box {
            padding: 2rem;
         }

         .role-title {
            font-size: 2.5rem;
         }

         .role-subtitle {
            font-size: 1.4rem;
         }

         .role-buttons {
            grid-template-columns: 1fr;
            gap: 1rem;
         }

         .role-btn {
            padding: 1.5rem;
         }

         .role-btn i {
            font-size: 2.5rem;
         }

         .role-btn-title {
            font-size: 1.6rem;
         }

         .role-btn-text {
            font-size: 1.2rem;
         }
      }
   </style>

</head>
<body>

<div class="role-container">
   <div class="role-box">
      <h1 class="role-title">Welcome</h1>
      <p class="role-subtitle">Choose your login type</p>

      <div class="role-buttons">
         <a href="login.php" class="role-btn">
            <i class="fas fa-user"></i>
            <div class="role-btn-title">User Login</div>
            <div class="role-btn-text">Customer Account</div>
         </a>

         <a href="admin/admin_login.php" class="role-btn admin">
            <i class="fas fa-lock"></i>
            <div class="role-btn-title">Admin Login</div>
            <div class="role-btn-text">Administrator</div>
         </a>
      </div>

      <div class="role-divider">or</div>

      <p style="font-size: 1.5rem; color: var(--light-color); margin-bottom: 1rem;">
         Don't have an account?
      </p>
      <a href="register.php" class="btn" style="display: inline-block; margin: 0;">Register Now</a>

      <br>
      <a href="home.php" class="back-link">← Back to Home</a>
   </div>
</div>

</body>
</html>
