<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$page_name = "Discussion";

require 'database.php';



$discussionId = $_GET['id'] ?? null;



$sql = "SELECT discussions.id, discussions.group_id, discussions.subject, users.username
        FROM discussions 
        INNER JOIN users ON discussions.user_id = users.id 
        WHERE discussions.id = :discussion_id";

        

$stmt = $pdo->prepare($sql);

$stmt->execute([':discussion_id' => $discussionId]);

$discussion = $stmt->fetch();


if (!$discussion) {
    exit("Topic not found.");
}

$userId = $_SESSION['user_id'];
$groupId = $discussion['group_id'];



$sql = "SELECT id 
        FROM group_members 
        WHERE group_id = :group_id 
        AND user_id = :user_id";



$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':group_id' => $groupId,
    ':user_id' => $userId
]);

$isMember = $stmt->fetch();

if (!$isMember) {
    header("Location: group.php?id=$groupId");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = $_POST['content'];



    $sql = "INSERT INTO posts (discussion_id, user_id, content)
            VALUES (:discussion_id, :user_id, :content)";



    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':discussion_id' => $discussionId,
        ':user_id' => $userId,
        ':content' => $content
    ]);

    header("Location: discussion.php?id=$discussionId");
    exit();
}


$sql = "SELECT posts.content, posts.created_at, users.username
        FROM posts 
        INNER JOIN users ON posts.user_id = users.id 
        WHERE posts.discussion_id = :discussion_id
        ORDER BY posts.created_at ASC";



$stmt = $pdo->prepare($sql);

$stmt->execute([':discussion_id' => $discussionId]);

$posts = $stmt->fetchAll();


require 'header.php'; 
?>

<main class= "discussion-page">

    <h1><?= $discussion['subject'] ?></h1>
    <p>Made by: <?= $discussion['username'] ?></p>

    <section>

        <h2>Posts</h2>
        <?php foreach ($posts as $post) : ?>
            <div class="post">
                <p><?= htmlspecialchars($post['content']) ?></p>
                <small>By <?= $post['username'] ?> on <?= $post['created_at'] ?></small>
            </div>
        <?php endforeach; ?>
        
    </section>

    <section>
        <h2>Add a Post</h2>
        <form method="POST" action="discussion.php?id=<?= $discussionId ?>">

            <textarea name="content" required></textarea>
            <button type="submit">Submit</button>

        </form>
    </section>

</main>

<?php require 'footer.php'; ?>
