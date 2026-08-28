<?php

$page_name = "Groups";

require 'header.php';
require 'functions.php';

$groups = getMyGroups();
?>

<main>
    <h1><?= $page_name ?></h1>

    <?php foreach ($groups as $group): ?>
        <p><?= $group["name"] ?></p>
    <?php endforeach; ?>

</main>

<?php require 'footer.php'; ?>