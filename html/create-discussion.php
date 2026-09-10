<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$page_name = "Create Topic";


require 'database.php'; 


$groupId = $_GET['group_id'] ?? null;

$sql = "SELECT id 
        FROM group_members 
        WHERE group_id = :group_id 
        AND user_id = :user_id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':group_id' => $groupId,
    ':user_id' => $_SESSION['user_id']
]);

$isMember = $stmt->fetch();

if (!$isMember) {
   header("Location: group.php?id=$groupId");
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $topic = $_POST['topic'];
    $content = $_POST['content'];
    $userId = $_SESSION['user_id'];

    $sql = "INSERT INTO discussions (group_id, user_id, subject)
            VALUES (:group_id, :user_id, :subject)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':group_id' => $groupId,
        ':user_id' => $userId,
        ':subject' => $topic

    ]);

    $discussionId = $pdo->lastInsertId();

    $sql = "INSERT INTO posts (discussion_id, user_id, content)
            VALUES (:discussion_id, :user_id, :content)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':discussion_id' => $discussionId,
        ':user_id' => $userId,
        ':content' => $content
    ]);

    header("Location: group.php?id=$groupId");
    exit();
}

require 'header.php'; 
?>

<main class="create-topic-page">

    <h1><?= $page_name ?></h1>

    <form action="create-discussion.php?group_id=<?= $groupId?>" method="post">

        
        <label for="topic">Topic:</label>
        <input type="text" id="topic" class="input" name="topic" required>

        <label for="content">Text:</label>
        <textarea id="content" class="input" name="content" rows="8" required></textarea>

        <button type="submit">Post</button>

    </form>

 </main>   

<?php require 'footer.php'; ?>
