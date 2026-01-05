<?php
// Initialize variables that are needed
$errors = [];
$name = "";
$email = "";
$password = "";
$about = "";
$success = "";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Preserving submitted data
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $password = htmlspecialchars($_POST["password"]);
    $about = htmlspecialchars($_POST["about"]);

    // Validation
    if (empty($name)) {
        $errors['name'] = "Name is required.";
    }

    if (empty($email)) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    if (empty($password)) {
        $errors['password'] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Password must be at least 6 characters.";
    }

    if (empty($about)) {
        $errors['about'] = "Please write something about yourself.";
    }

    // Check if no errors -> success
    if (count($errors) == 0) {
        $success = "Registration successful! Thank you for submitting the form.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Registration Form</title>
</head>
<body>

<h2>Registration Form</h2>

<!-- Success Message -->
<?php if ($success): ?>
    <p class="success"><?= $success ?></p>
<?php endif; ?>

<form action="" method="POST">

    <label>Name:</label>
    <input type="text" name="name" value="<?= $name ?>">
    <div class="error"><?= $errors['name'] ?? '' ?></div>

    <label>Email:</label>
    <input type="email" name="email" value="<?= $email ?>">
    <div class="error"><?= $errors['email'] ?? '' ?></div>

    <label>Password:</label>
    <input type="password" name="password" value="<?= $password ?>">
    <div class="error"><?= $errors['password'] ?? '' ?></div>

    <label>About You:</label>
    <textarea name="about"><?= $about ?></textarea>
    <div class="error"><?= $errors['about'] ?? '' ?></div>

    <button type="submit">Register</button>
</form>

</body>
</html>
