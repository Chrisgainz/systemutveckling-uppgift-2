<nav>

    <a href="index.php">Home</a>

    <?php if (isset($_SESSION['user_id'])) : ?>

    <a href="create-group.php">Create Group</a>
    <a href="all-groups.php">All Groups</a>
    <a href="groups.php">My Groups</a>
    <a href="logout.php">Logout</a>

    <?php else : ?>

    <a href="login.php">Login</a>
    <a href="register.php">Register</a>
    
    <?php endif; ?>

</nav>