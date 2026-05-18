<?php
session_start();
include '../configuration/config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["role"] = $user["role"];

        // Redirect users based on their role using if-else
        if ($user["role"] == "admin") {
            header("Location: ../admin_panel/admin_dashboard.php");
            exit();
        } else if ($user["role"] == "customer") {
            header("Location: ../customer_dashboard/customer_home.php");
            exit();
        } else if ($user["role"] == "staff") {
            header("Location: ../staff_dashboard/staf_dashboard.php");
            exit();
        } else {
            echo "Invalid role!";
            exit();
        }
    } else {
        echo "Invalid credentials!";
    }
}
?>
