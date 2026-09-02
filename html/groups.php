<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$page_name = "My Groups";

require 'header.php';
require 'database.php';

$userId = $_SESSION['user_id'];

$sql = "SELECT groups.id, groups.group_name 
        FROM groups
        INNER JOIN group_members 
        ON groups.id = group_members.group_id
        WHERE group_members.user_id = :user_id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([':user_id' => $userId]);

        $groups = $stmt->fetchAll();


?>

<main>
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
