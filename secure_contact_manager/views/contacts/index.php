<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Manager</title>
<link rel="stylesheet" href="/Secure_Contact_Manager/public/style.css">
</head>
<body>

<h1>Secure Contact Manager</h1>
<a href="../auth/logout.php">Logout</a>

<h2>My Contacts</h2>
<a href="views/contacts/create.php">Add New Contact</a>
<?php if (empty($contacts)): ?>
    <p>No contacts found.</p>
<?php else: ?>
    <?php foreach ($contacts as $contact): ?>
        <p>
            <?= htmlspecialchars($contact['name']) ?> -
            <?= htmlspecialchars($contact['email']) ?> -
            <?= htmlspecialchars($contact['phone']) ?>

            <a href="views/contacts/edit.php?id=<?= $contact['id'] ?>">Edit</a>

            <a href="views/contacts/delete.php?id=<?= $contact['id'] ?>"
               onclick="return confirm('Are you sure?')">Delete</a>
        </p>
    <?php endforeach; ?>
<?php endif; ?>

</body>
</html>