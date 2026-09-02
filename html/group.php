<?php
$page_name = "Group";

require 'header.php';
require 'database.php';



$groupId = $_GET['id'] ?? null;

$sql = "SELECT id, group_name FROM groups WHERE id = :group_id";

$stmt = $pdo->prepare($sql);

$stmt->execute([':group_id' => $groupId]);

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