<?php
session_start();
header("Content-Type: application/json");
include 'connection/connect_to_db.php';

if (!isset($_SESSION["name"]) || empty($_SESSION["name"])) {
    header("location:login.php");
    exit();
}


$username = $_SESSION["name"];
$userid = $_SESSION["user_id"];

if ($_SERVER['REQUEST_METHOD'] == "GET" && isset($userid)) {
    $sql_all_messages = "SELECT messages.*, users.username 
                        FROM messages 
                        INNER JOIN users ON messages.sender_id = users.id 
                        ORDER BY messages.id ASC";

    $result = mysqli_query($conn, $sql_all_messages);

    if (mysqli_num_rows($result) > 0) {

        $chat = "";

        while ($row = mysqli_fetch_assoc($result)) {
            $is_me = $row['sender_id'] == $userid;
            $chat .= '
                        <div class="flex ' . ($is_me ? 'justify-end' : 'justify-start') . '">
                            <div class="' . ($is_me
                                        ? 'bg-gradient-to-r from-indigo-400 to-indigo-500 text-white'
                                        : 'bg-white text-gray-800 border border-gray-200 shadow-sm') . ' 
                                rounded-2xl overflow-hidden max-w-xs sm:max-w-md mb-2 shadow-lg">

                                <!-- Username -->
                                <span class="text-xs font-semibold px-3 py-1 ' . ($is_me
                                        ? 'bg-indigo-500 bg-opacity-90 text-white'
                                        : 'bg-gray-100 text-gray-700') . ' rounded-t-2xl block">
                                    ' . htmlspecialchars($row['username']) . '
                                </span>

                                <!-- Message -->
                                <p class="px-3 py-2 leading-relaxed">' . nl2br(htmlspecialchars($row['message'])) . '</p>

                                <!-- Time -->
                                <span class="text-[10px] block text-right px-3 pb-1 opacity-70">' . $row['created_at'] . '</span>
                            </div>
                        </div>';
        }
        echo json_encode($chat);
    }
}
