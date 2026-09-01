<?php

$page_name = "Groups";

require 'header.php';
require 'functions.php';

$groups = getMyGroups();
?>

<main>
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
