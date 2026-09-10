<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$page_name = "Create Group";

require 'header.php';
require 'database.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $groupName = $_POST['groupName'];
    $userId = $_SESSION['user_id'];


    $sql = "INSERT INTO groups (group_name, created_by)
            VALUES (:group_name, :created_by)";


         $stmt = $pdo->prepare($sql);
         
         $stmt->execute([
             ':group_name' => $groupName,
             ':created_by' => $userId
         ]);

        $groupId = $pdo->lastInsertId();

        $sql = "INSERT INTO group_members (group_id, user_id)
                VALUES (:group_id, :user_id)";
                

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':group_id' => $groupId,
            ':user_id' => $userId
        ]);        

    }
    ?>


<main class="create-group-page">
    <h1><?= $page_name ?></h1>

    <form action="create-group.php" method="POST">

        <label for="groupName">Group Name:</label>
        <input type="text" id="groupName" name="groupName" required>

        <button type="submit">Create Group</button>

    </form>
</main>

<?php require 'footer.php'; ?>