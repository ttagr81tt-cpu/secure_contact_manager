<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . '/../../config/config.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");

    if ($name == "" || $email == "" || $phone == "") {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email.";
    } elseif (!preg_match("/^[0-9+\-\s]{7,20}$/", $phone)) {
        $error = "Please enter a valid phone number.";
    } else {

        $stmt = $pdo->prepare(
            "INSERT INTO contacts (name, email, phone) VALUES (?, ?, ?)"
        );

        $stmt->execute([$name, $email, $phone]);

        $success = "Contact added successfully!";
    }
}
?>

<h1>Add New Contact</h1>

<p><?= htmlspecialchars($error) ?></p>
<p><?= htmlspecialchars($success) ?></p>

<form method="POST">

    <label>Name:</label>
    <input type="text" name="name" required>
    <br><br>

    <label>Email:</label>
    <input type="email" name="email" required>
    <br><br>

    <label>Phone:</label>
    <input type="text" name="phone" required>
    <br><br>

    <button type="submit">Save Contact</button>

</form>