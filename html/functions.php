<?php

require 'database.php';

function getMyGroups()
{
    global $pdo;

    $userId = $_SESSION['user_id'];

    $sql = "SELECT groups.id, groups.group_name AS name
            FROM groups
            INNER JOIN group_members 
            ON groups.id = group_members.group_id
            WHERE group_members.user_id = :user_id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':user_id' => $userId]);

    return $stmt->fetchAll();
}