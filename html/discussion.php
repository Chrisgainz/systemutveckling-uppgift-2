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

<main>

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
        <form method="POST" action="add-post.php">
            <input type="hidden" name="discussion_id" value="<?= $discussionId ?>">
            <textarea name="content" required></textarea>
            <button type="submit">Submit</button>
        </form>
    </section>



<?php require 'footer.php'; ?>
