<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-r from-pink-400 to-red-500 flex justify-center items-center h-screen text-white">

    <div class="text-center">
        <h1 class="text-4xl font-bold mb-4">Welcome back, Admin! 🎉</h1>
        <p class="text-lg">You are successfully logged in.</p>
    </div>

</body>
</html>