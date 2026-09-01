<?php
$page_name = "Group";

require 'header.php';
require 'functions.php';

$groups = getMyGroups();

$groupId = $_GET['id'] ?? null;

$group = null;

foreach ($groups as $item) {
    if ($item['id'] == $groupId) {
        $group = $item;
        break;
    }
}
?>

<main>

<?php if ($group) : ?>

    <h1><?= $group['name'] ?></h1>

        <h2>Welcome to <?= $group['name'] ?></h2>

    <?php else : ?>
        <h1>Group not found.</h1>
    <?php endif; ?>
 </main>   

 <?php require 'footer.php'; ?>