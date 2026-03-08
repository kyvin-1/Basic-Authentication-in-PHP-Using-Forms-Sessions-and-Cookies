<?php
session_start();

// Access restriction
if (!isset($_SESSION['name']) || !isset($_SESSION['email'])) {
    header("Location: form2.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style1.css">
</head>
<body>
<div class="container">
<h2>Dashboard</h2>

<div class="welcome-box">
        <h3>👋 Welcome im glad ur log in, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h3>
        <p>You are now logged in. Here are your details:</p>
    </div>

<p><strong>Welcome:</strong> <?php echo $_SESSION['name']; ?></p>
<p><strong>Email:</strong> <?php echo $_SESSION['email']; ?></p>

<hr>

<h3>Cookie Data</h3>
<?php
if (isset($_COOKIE['user_name'])) {
    echo "Cookie Name: " . $_COOKIE['user_name'];
} else {
    echo "No cookie found.";
}
?>

<br><br>
<a href="logout2.php">Logout</a>
</div>
</body>
</html>