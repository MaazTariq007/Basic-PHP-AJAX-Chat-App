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

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($userid)) {

    $message = $_POST['message'];
    $message = trim($message);

    if (!empty($message)) {
        $sql_send_message = "INSERT INTO `messages` (sender_id , message) VALUES ('$userid' ,'$message')";
        mysqli_query($conn, $sql_send_message);

        echo json_encode(["status" => "success"]);
    }

    exit();
}
