<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$page_name = "Group";

require 'header.php';
require 'database.php';



$groupId = $_GET['id'] ?? null;


$sql = "SELECT groups.id, groups.group_name
        FROM groups
        INNER JOIN group_members ON groups.id = group_members.group_id
        WHERE groups.id = :group_id AND group_members.user_id = :user_id";


$stmt = $pdo->prepare($sql);

$stmt->execute([':group_id' => $groupId
, ':user_id' => $_SESSION['user_id']]);


$group = $stmt->fetch();

?>

<main>

<?php if ($group) : ?>

    <h1><?= $group['group_name'] ?></h1>

        <h2>Welcome to <?= $group['group_name'] ?></h2>

    <?php else : ?>
        <h1>Group not found.</h1>
    <?php endif; ?>
 </main>   

 <?php require 'footer.php'; ?>