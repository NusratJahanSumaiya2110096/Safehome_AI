<!-------Nusrat Jahan Sumaya, ID:2110096, section 03-->

<?php
$providerId = $_GET['providerId'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Give Review</title>
    <link rel="stylesheet" href="review.css">

    <script>
        function logout() {
            localStorage.removeItem("role");
        }
    </script>
</head>

<body>

<!-- ✅ NAVBAR (ADD HERE) -->
<div class="navbar">
    <div class="logo">Safehome-AI</div>

    <script>
    function logout() {
        localStorage.removeItem("role");
    }
    </script>

    <div class="nav-right">
        <a href="home.html">Home</a>
        <a href="request_form.html">All Services</a>
        <a href="login.html" onclick="logout()">Logout</a>
        <a href="register.html">Register</a>
        <span>🛒</span>
    </div>
</div>

<!-- ✅ REVIEW FORM -->
<h2>⭐ Give Review</h2>

<form method="POST" action="submit_review.php">
  <input type="hidden" name="providerId" value="<?= $providerId ?>">

  <label>Your Name:</label>
  <input type="text" name="name" required><br><br>

  <label>Rating:</label>
  <select name="rating" required>
    <option value="5">5 ⭐</option>
    <option value="4">4 ⭐</option>
    <option value="3">3 ⭐</option>
    <option value="2">2 ⭐</option>
    <option value="1">1 ⭐</option>
  </select><br><br>

  <label>Comment:</label>
  <textarea name="comment"></textarea><br><br>

  <button type="submit">Submit Review</button>
</form>

</body>
</html>