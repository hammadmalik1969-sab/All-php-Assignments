<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "admin" && $password == "1234") {
        $_SESSION['user'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: url('https://images.unsplash.com/photo-1504674900247-0877df9cc836') no-repeat center center/cover;
        }
    </style>
</head>

<body class="flex justify-center items-center h-screen">

    <!-- Glass Card -->
    <div class="backdrop-blur-md bg-white/20 p-8 rounded-2xl shadow-xl w-80 border border-white/30">
        
        <h2 class="text-3xl font-bold text-center text-white mb-6">🍔 Foodpanda Login</h2>

        <?php if (isset($error)) { ?>
            <p class="text-red-300 text-center mb-3"><?php echo $error; ?></p>
        <?php } ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username"
                class="w-full p-2 mb-3 rounded bg-white/70 focus:outline-none" required>

            <input type="password" name="password" placeholder="Password"
                class="w-full p-2 mb-4 rounded bg-white/70 focus:outline-none" required>

            <button class="w-full bg-pink-500 text-white p-2 rounded-lg hover:bg-pink-600 transition">
                Login
            </button>
        </form>
    </div>

</body>
</html>