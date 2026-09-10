<?php 
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$page_name = "All Groups";

require 'header.php';
require 'database.php';

$sql = "SELECT id, group_name 
        FROM groups";

$stmt = $pdo->prepare($sql);

$stmt->execute();


$groups = $stmt->fetchAll();
?>

<main class="all-groups-page">

    <h1><?= $page_name ?></h1>

    <ul>
        <?php foreach ($groups as $group) : ?>
            <li>
                <a href="group.php?id=<?= $group['id'] ?>"><?= $group['group_name'] ?></a>
            </li>
        <?php endforeach; ?>
    </ul>

</main>

<?php require 'footer.php'; ?>