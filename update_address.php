<?php
include 'components/connect.php';
session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   header('location:home.php');
   exit();
};

if(isset($_POST['submit'])){

   $town = filter_var($_POST['town'], FILTER_SANITIZE_STRING);
   $city = filter_var($_POST['city'], FILTER_SANITIZE_STRING);
   $pin_code = filter_var($_POST['pin_code'], FILTER_SANITIZE_STRING);

   $latitude = $_POST['latitude'] ?? '';
   $longitude = $_POST['longitude'] ?? '';

   if(!preg_match('/^[A-Za-z\s]+$/', $town)){
      $message[] = 'Town must contain only letters!';
   }elseif(!preg_match('/^[A-Za-z\s]+$/', $city)){
      $message[] = 'City must contain only letters!';
   }elseif(strlen($pin_code) != 6){
      $message[] = 'PIN must be 6 digits!';
   }else{

      $address = $town.', '.$city.' - '.$pin_code;

      $update = $conn->prepare("
         UPDATE users 
         SET address=?, latitude=?, longitude=? 
         WHERE id=?
      ");
      $update->execute([$address, $latitude, $longitude, $user_id]);

      header('location:profile.php');
      exit();
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Update Address</title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.tailwindcss.com"></script>
   
   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   
   <!-- Google Fonts -->
   <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
   
   <!-- Animate.css -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
   
</head>

<body class="bg-gray-100">

<?php include 'components/user_header.php'; ?>

<section class="flex justify-center items-center min-h-screen">

<div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-xl">

<h2 class="text-2xl font-bold text-center mb-4">Update Address</h2>

<form method="POST" class="space-y-4">

<input type="text" name="town" placeholder="Town" required class="w-full p-3 border rounded">
<input type="text" name="city" placeholder="City" required class="w-full p-3 border rounded">
<input type="number" name="pin_code" placeholder="PIN Code" required class="w-full p-3 border rounded">

<!-- LOCATION BUTTON -->
<button type="button" onclick="getLocation()" class="bg-blue-500 text-white p-2 rounded w-full">
📍 Detect My Location
</button>

<input type="hidden" name="latitude" id="latitude">
<input type="hidden" name="longitude" id="longitude">

<div id="map" style="height:250px;"></div>

<button type="submit" name="submit" class="bg-orange-500 text-white p-3 w-full rounded">
Save Address
</button>

</form>

</div>
</section>

<?php include 'components/footer.php'; ?>

<!-- GOOGLE MAP -->
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDV4RusfME-LbLAqLzRRUVuTq8dXfuVCB4"></script>

<script>
function getLocation(){
   if(navigator.geolocation){
      navigator.geolocation.getCurrentPosition(showPosition);
   }else{
      alert("Location not supported");
   }
}

function showPosition(position){
   let lat = position.coords.latitude;
   let lng = position.coords.longitude;

   document.getElementById("latitude").value = lat;
   document.getElementById("longitude").value = lng;

   const map = new google.maps.Map(document.getElementById("map"), {
      center: {lat: lat, lng: lng},
      zoom: 15
   });

   new google.maps.Marker({
      position: {lat: lat, lng: lng},
      map: map
   });
}
</script>

</body>
</html>