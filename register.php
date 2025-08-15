<?php
$database_error = "";
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['register'])) {
    $name =  $_POST['name'];
    $email =  $_POST['email'];
    $password =  $_POST['password'];
    $password_hash = password_hash($password, PASSWORD_DEFAULT);



    if (!empty($name) && !empty($email) && !empty($password)) {
        include 'connection/connect_to_db.php';

        $sql = "INSERT INTO `users` (username, useremail , userpassword ) VALUES ('$name','$email','$password_hash')";
        try {
            mysqli_query($conn, $sql);
            header("location: login.php");
        } catch (mysqli_sql_exception $e) {
            $database_error = $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" class="bg-white p-8 rounded-lg shadow-md w-full max-w-sm">
        <?= $database_error ? "<p class='bg-red-100 text-red-700 p-1 font-semibold text-center rounded'>$database_error</p>" : ''; ?>
        <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Register</h2>

        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name:</label>
            <input type="text" id="name" name="name" placeholder="Enter your name..." required
                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400" />
        </div>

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

        <button type="submit" name="register"
            class="w-full bg-blue-500 text-white py-2 rounded-md hover:bg-blue-600 transition duration-200">
            Register
        </button>
        <p class="mt-4 text-center text-sm text-gray-600">
            Don’t have an account?
            <a href="login.php" class="text-blue-500 hover:underline">login</a>
        </p>

    </form>

</body>

</html>