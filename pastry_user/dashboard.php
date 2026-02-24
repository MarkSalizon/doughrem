<?php
require 'auth.php';
include 'header.php';
?>

<div class="card">
    <h2>Welcome, <?php echo $_SESSION['fullname']; ?> 👋</h2>
    <p>Explore our delicious pastries and enjoy shopping!</p>
</div>

<?php include 'footer.php'; ?>