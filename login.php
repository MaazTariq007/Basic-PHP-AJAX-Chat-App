<?php
session_start();

if (isset($_SESSION["name"]) && !empty($_SESSION["name"])) {
    header("Location: chat.php");
    exit();
}

$database_error = "";
$login_error = "";

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['login'])) {
    $useremail = $_POST['email'];
    $userpassword = $_POST['password'];

    if (!empty($useremail) && !empty($userpassword)) {
        include 'connection/connect_to_db.php';

        $sql = "SELECT * FROM `users` WHERE useremail = '$useremail'";
        try {
            $result = mysqli_query($conn, $sql);
            if (mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);

                if (password_verify($userpassword, $row["userpassword"])) {
                    $_SESSION["name"] = $row["username"];
                    $_SESSION["user_id"] = $row["id"];
                    header("Location: chat.php");
                    exit();
                } else {
                    $login_error = "Invalid email or password.";
                }
            } else {
                $login_error = "User not found.";
            }
        } catch (mysqli_sql_exception $e) {
            $database_error = $e->getMessage();
        }
    } else {
        $login_error = "All fields are required.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post"
        class="bg-white p-8 rounded-lg shadow-md w-full max-w-sm">

        <?= !empty($database_error) ? "<p class='bg-red-100 text-red-700 p-1 text-center font-semibold rounded-sm'>$database_error</p>" : "" ?>
        <?= !empty($login_error) ? "<p class='bg-red-100 text-red-700 p-1 text-center font-semibold rounded-sm'>$login_error</p>" : "" ?>


        <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Login</h2>

        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email:</label>
            <input type="email" id="email" name="email" placeholder="Enter your email..." required
                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400" />
        </div>

        <div class="mb-6">
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password:</label>
            <input type="password" id="password" name="password" placeholder="Enter your password..." required
                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400" />
        </div>

        <button type="submit" name="login"
            class="w-full bg-blue-500 text-white py-2 rounded-md hover:bg-blue-600 transition duration-200">
            Login
        </button>
        <p class="mt-4 text-center text-sm text-gray-600">
            Don’t have an account?
            <a href="register.php" class="text-blue-500 hover:underline">Register</a>
        </p>

    </form>
</body>

</html>