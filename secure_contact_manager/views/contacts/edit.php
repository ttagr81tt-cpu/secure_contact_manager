<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . '/../../config/config.php';

$id = $_GET['id'] ?? null;

if (!$id || !filter_var($id, FILTER_VALIDATE_INT)) {
    die("Invalid contact ID.");
}

$stmt = $pdo->prepare("SELECT * FROM contacts WHERE id = ?");
$stmt->execute([$id]);
$contact = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$contact) {
    die("Contact not found.");
}

$error = "";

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
            "UPDATE contacts SET name = ?, email = ?, phone = ? WHERE id = ?"
        );

        $stmt->execute([$name, $email, $phone, $id]);

        header("Location: ../../index.php");
        exit;
    }
}
?>

<h1>Edit Contact</h1>

<p><?= htmlspecialchars($error) ?></p>

<form method="POST">
    <label>Name:</label>
    <input type="text" name="name" value="<?= htmlspecialchars($contact['name']) ?>" required>
    <br><br>

    <label>Email:</label>
    <input type="email" name="email" value="<?= htmlspecialchars($contact['email']) ?>" required>
    <br><br>

    <label>Phone:</label>
    <input type="text" name="phone" value="<?= htmlspecialchars($contact['phone']) ?>" required>
    <br><br>

    <button type="submit">Update Contact</button>
</form>