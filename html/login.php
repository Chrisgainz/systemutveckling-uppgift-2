<?php
session_start();

$page_name = "Login";

require 'header.php'; 
require 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $username = $_POST['username'];
    $password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username = :username";

$stmt = $pdo->prepare($sql);

$stmt->execute([':username' => $username]);

$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {

$_SESSION['user_id'] = $user['id'];


echo "<p>Login successful! Welcome</p>";
    }

    else {
        echo "<p>Invalid username or password.</p>";
    }
}

?>

<main>

    <h1><?= $page_name ?></h1>

    <form action="login.php" method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Login</button>
    </form>

</main>


<?php require 'footer.php'; ?>
