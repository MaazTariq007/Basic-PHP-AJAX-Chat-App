<?php
session_start();

include 'connection/connect_to_db.php';

if (!isset($_SESSION["name"]) || empty($_SESSION["name"])) {
    header("location:login.php");
    exit();
}

if (isset($_POST['logout'])) {
    session_reset();
    session_unset();
    session_destroy();
    header("location:login.php");
    exit();
}

$username = $_SESSION["name"];
$userid = $_SESSION["user_id"];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Chat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-gray-50 via-white to-gray-100 h-screen flex font-sans">

    <aside class="w-64 bg-gradient-to-b from-indigo-600 to-indigo-700 text-white p-6 hidden md:block shadow-xl">
        <div class="flex items-center mb-10">
            <span class="text-3xl mr-3">💬</span>
            <h2 class="text-lg font-semibold"><?= htmlspecialchars($username) ?></h2>
        </div>

        <ul class="space-y-4">
            <li>
                <a href="chat.php" class="flex items-center space-x-3 bg-white bg-opacity-10 hover:bg-opacity-20 p-3 rounded-lg transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h8m-4 4h4m-6-6H7a4 4 0 00-4 4v5a4 4 0 004 4h10a4 4 0 004-4v-5a4 4 0 00-4-4h-3"></path>
                    </svg>
                    <span class="text-white">Chat</span>
                </a>
            </li>

            <li>
                <form method="post" class="flex items-center space-x-3 bg-white bg-opacity-10 hover:bg-opacity-20 p-3 rounded-lg transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 3H4a2 2 0 00-2 2v14a2 2 0 002 2h6m4-12l4 4m0 0l-4 4m4-4H14"></path>
                    </svg>
                    <input type="submit" value="Logout" name="logout" class="cursor-pointer bg-transparent text-white" />
                </form>
            </li>
        </ul>
    </aside>

    <main class="flex-1 flex flex-col bg-white shadow-lg rounded-xl m-4 overflow-hidden border border-gray-200">

        <header class="bg-gradient-to-r from-indigo-500 to-indigo-600 text-white px-6 py-4 font-semibold text-lg flex justify-between items-center">
            Chat Room
            <span class="text-sm opacity-75"><?= date("l, F j, Y") ?></span>
        </header>

        <div class="flex-1 overflow-y-auto p-6 space-y-4 bg-gray-50" id="chat-box">

        </div>

        <form id="sendMessage" class="p-4 border-t flex space-x-2 bg-white">
            <input type="text" id="msgbox" name="message" placeholder="Type your message..." required
                class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400" />
            <button type="submit"
                class="bg-gradient-to-r from-indigo-500 to-indigo-600 text-white px-5 py-2 rounded-lg hover:from-indigo-600 hover:to-indigo-700 transition-all shadow">
                Send
            </button>
        </form>

    </main>
    <script>
        const chatBox = document.getElementById('chat-box');
        chatBox.scrollTop = chatBox.scrollHeight;
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        $(document).ready(() => {
            fetchMessages();
            setInterval(fetchMessages, 1000);

            function fetchMessages() {
                $.ajax({
                    method: "GET",
                    url: "fetch.php",
                    dataType: "json",
                    success: function(data) {
                        $("#chat-box").html(data);
                    },
                    error: function() {
                        console.log("something went wrong");
                    }
                })
            }

            $("#sendMessage").submit((e) => {
                e.preventDefault();
                message = $("#msgbox").val();
                $.ajax({
                    method: "POST",
                    url: "send.php",
                    dataType: "json",
                    data: {
                        message: message
                    },
                    success: function(data) {
                        console.log("message send successfully");
                        fetchMessages();
                        $("#msgbox").val("");
                    },
                    error: function() {
                        console.log("Something went wrong");

                    }
                })
            })

        })
    </script>
</body>

</html>