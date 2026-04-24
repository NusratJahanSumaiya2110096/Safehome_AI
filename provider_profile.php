<!-------Nusrat Jahan Sumaya, ID:2110096, section 03-->

<?php
$conn = new mysqli("localhost", "root", "", "safehom_ai");

$id = $_GET['id'];

// Fetch provider
$providerQuery = "SELECT * FROM providers WHERE id = '$id'";
$providerResult = $conn->query($providerQuery);
$provider = $providerResult->fetch_assoc();

// Fetch reviews
$reviewQuery = "SELECT * FROM reviews WHERE providerId = '$id'";
$reviews = $conn->query($reviewQuery);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Provider Profile</title>
  <style>
    body { font-family: Arial; background:#f5f5f5; }
    .card { max-width:600px; margin:30px auto; background:white; padding:20px; border-radius:10px; }
    .review { border-top:1px solid #ddd; padding:10px 0; }
  </style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">Safehome-AI</div>

    <script>
    function logout() {
        localStorage.removeItem("role");
    }
    </script>

    <div class="nav-right">
        <a href="home.html"><button class="pay">Home</button></a>
        <a href="allServices.html">All Services</a>
        <a href="login.html" onclick="logout()">Logout</a>
        <a href="login.html">Register</a>
        <span>🛒</span>
    </div>
</div>

<div class="card">
  <h2>👨‍🔧 <?= $provider['name'] ?></h2>
  <p style="color:green;">✔ Verified & Trusted Provider</p>
  <img src="<?= $provider['image'] ?>" width="100" style="border-radius:50%;">

  <p><strong>Contact:</strong> <?= $provider['contact'] ?></p>
  <p><strong>Experience:</strong> <?= $provider['experience'] ?></p>
  <?php
$avgQuery = "SELECT AVG(rating) as avgRating, COUNT(*) as total FROM reviews WHERE providerId = '$id'";
$avgResult = $conn->query($avgQuery);
$avgData = $avgResult->fetch_assoc();

$avgRating = round($avgData['avgRating'], 1);
$totalReviews = $avgData['total'];
?>

<p><strong>Rating:</strong> ⭐ <?= $avgRating ?: 0 ?> / 5 (<?= $totalReviews ?> reviews)</p>

  <h3>💬 Customer Reviews</h3>

  <?php while($row = $reviews->fetch_assoc()) { ?>
    <div class="review">
      <strong><?= $row['customerName'] ?></strong> ⭐ <?= $row['rating'] ?>/5
      <p><?= $row['comment'] ?></p>
    </div>
  <?php } ?>

</div>

</body>
</html>