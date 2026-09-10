<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$page_name = "My Groups";

require 'header.php';
require 'functions.php';

$groups = getMyGroups();
?>

<main class="my-groups-page">
    <h1><?= $page_name ?></h1>

    <ul>
        <?php foreach ($groups as $group) : ?>
            <li>
                <a href="group.php?id=<?= $group['id'] ?>"><?= $group['name'] ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</main>

<?php require 'footer.php'; ?>
