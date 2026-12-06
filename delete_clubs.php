<?php
include "connect.php";
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] === 'user') {
    header("Location: Login.php");
    exit();
}

if (isset($_GET["id"])) {
    $id = $_GET["id"];

    $stmt = $conn->prepare("DELETE FROM `clubs` WHERE id = ?");
    $stmt->bind_param("i", $id); 

    if ($stmt->execute()) {
        
        header("Location: admin_clubs.php?msg=Data deleted successfully");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "No ID specified.";
}


$conn->close();
?>
