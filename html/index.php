<?php
session_start();

$page_name = "Come get some!";
?>

<?php require 'header.php'; ?>

    <main class="hero">

        <div class="hero-content">

            <h1>Welcome to the gaming den!</h1>

            <p>Join the forum and discuss your favorite games with fellow gamers. 
                Share your experiences, tips, and tricks, and connect with a community 
                of passionate gamers.</p>

             <p> Register now and get access to exclusive content, giveaways, and more! </p>

             <a href="register.php" class="button">Register</a>

             <p>Already have an account? <a href="login.php">Login here</a></p>

        </div>

    </main>

 <?php require 'footer.php'; ?>

  