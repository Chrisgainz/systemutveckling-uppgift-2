<?php
$page_name = "Register";

require 'header.php'; 

require 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $email = $_POST['email'];
    $password = $_POST['password'];

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$sql = "SELECT id FROM users WHERE username = :username OR email = :email";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':username' => $username,
    ':email' => $email
]);

$existingUser = $stmt->fetch();

if ($existingUser) {

    echo "<p>Username or email already exists. Please choose a different one.</p>";
} else {


$sql = "INSERT INTO users (username, first_name, last_name, email, password) 
        VALUES (:username, :first_name, :last_name, :email, :password)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':username' => $username,
    ':first_name' => $firstName,
    ':last_name' => $lastName,
    ':email' => $email,
    ':password' => $passwordHash
]);

}
}
?>

<main class="register-page">
    <h1><?= $page_name ?></h1>

    <form  method="POST" action="register.php">

        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>

        <label for="firstName">First name:</label>
        <input type="text" id="firstName" name="firstName" required>

        <label for="lastName">Last name:</label>
        <input type="text" id="lastName" name="lastName" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Register</button>

    </form>

</main>


<?php require 'footer.php'; ?> 
