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


$sql = "SELECT * 
        FROM groups 
        WHERE id = :group_id";

$stmt = $pdo->prepare($sql);

$stmt->execute([':group_id' => $groupId]);

$group = $stmt->fetch();

$isCreator = $group && $group['created_by'] == $_SESSION['user_id'];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $sql = "INSERT INTO group_applications (group_id, user_id)
            VALUES (:group_id, :user_id)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([':group_id' => $groupId, 
    ':user_id' => $_SESSION['user_id']
    ]);

}




$sql = "SELECT id
       FROM group_members
       WHERE group_id = :group_id AND user_id = :user_id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':group_id' => $groupId,
    ':user_id' => $_SESSION['user_id']

]);

$isMember = $stmt->fetch();    


$sql = "SELECT id
       FROM group_applications
       WHERE group_id = :group_id AND user_id = :user_id
       AND status = 'pending'";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':group_id' => $groupId,
    ':user_id' => $_SESSION['user_id']

]);

$application = $stmt->fetch();


$applications = [];

if ($isCreator) {

    $sql = "SELECT group_applications.id, users.username
            FROM group_applications
            INNER JOIN users ON group_applications.user_id = users.id
            WHERE group_applications.group_id = :group_id 
            AND group_applications.status = 'pending'";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([':group_id' => $groupId]);

    $applications = $stmt->fetchAll();
} 

$sql = "SELECT discussions.id, discussions.subject, users.username
        FROM discussions
        INNER JOIN users ON discussions.user_id = users.id
        WHERE discussions.group_id = :group_id";

$stmt = $pdo->prepare($sql);

$stmt->execute([':group_id' => $groupId]);

$discussions = $stmt->fetchAll();


?>

<main>

<?php if ($group) : ?>

    <h1><?= $group['group_name'] ?></h1>

        <h2>Welcome to <?= $group['group_name'] ?></h2>

        <a href="create-discussion.php?group_id=<?= $groupId ?>" class="button">Create Topic</a>

  <h3>Topics</h3>

    <?php if (count($discussions) > 0) : ?>
        
        <ul>
            <?php foreach ($discussions as $discussion) : ?>
                <li>
                    <a href="discussion.php?id=<?= $discussion['id'] ?>"><?= $discussion['subject'] ?></a>
                    by <?= $discussion['username'] ?>
                </li>
            <?php endforeach; ?>
        </ul>

    <?php else : ?>
        <p>No discussions yet.</p>
    <?php endif; ?>



<?php if ($isCreator) : ?>

        <h3>Pending Applications</h3>

        <?php if (count($applications) > 0) : ?>
            <ul>
                <?php foreach ($applications as $app) : ?>
                    <li>
                        <?= $app['username'] ?>
                        <form action="approve.php" method="POST" style="display:inline;">
                            <input type="hidden" name="application_id" value="<?= $app['id'] ?>">
                            <button type="submit">Approve</button>
                        </form>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else : ?>
            <p>No pending applications.</p>
        <?php endif; ?>

    <?php endif; ?>


    <?php if (!$isMember && !$application) : ?>

        <p>You must join group to participate.</p>

        <form action="group.php?id=<?= $groupId ?>" method="POST" onsubmit="this.querySelector('#joinGroupBtn').style.display = 'none';">

            <input type="hidden" name="group_id" value="<?= $groupId ?>">

            <button type="submit" id="joinGroupBtn" class="button">Join Group</button>

        </form>


        <?php elseif (!$isMember && $application) : ?>

        <p>Your application is pending.</p>


    <?php endif; ?>    

    <?php else : ?>

        <h1>Group not found.</h1>

    <?php endif; ?>

 </main>   

 <?php require 'footer.php'; ?>