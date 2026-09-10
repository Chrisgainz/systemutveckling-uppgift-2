<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$page_name = "Group";

require 'database.php';



$userId = $_SESSION['user_id'];

$groupId = $_GET['id'] ?? null;



$sql = "SELECT * 
        FROM groups 
        WHERE id = :group_id";

$stmt = $pdo->prepare($sql);

$stmt->execute([':group_id' => $groupId]);

$group = $stmt->fetch();

if (!$group) {
    exit("Group not found.");
}

$isCreator = $group['created_by'] == $userId;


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

$sql = "SELECT id 
        FROM group_applications 
        WHERE group_id = :group_id 
        AND user_id = :user_id
        AND status = 'pending'";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':group_id' => $groupId,
    ':user_id' => $userId
]);

$application = $stmt->fetch();


if (!$isMember && !$isCreator) {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    
         if  (!$application) {
    
            $sql = "INSERT INTO group_applications (group_id, user_id)
                    VALUES (:group_id, :user_id)";
    
            $stmt = $pdo->prepare($sql);
    
            $stmt->execute([
                ':group_id' => $groupId,
                ':user_id' => $userId
            ]);

            $application = true;
}
    }

     require 'header.php';
?>

<main class= "group-page">

<h1><?= $group['group_name'] ?></h1>

  <?php if ($application) : ?>

        <p>Your application is pending.</p>


    <?php else : ?>

        <p>You must join the group to participate.</p>

        <form action="group.php?id=<?= $groupId ?>" method="POST">

            <button type="submit" id="joinGroupBtn" class="button">Join Group</button>

        </form>

        <?php endif; ?>

        </main>

        <?php 
        require 'footer.php'; 
         exit();
    }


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


require 'header.php';
 ?>


<main class="group-page"> 

<?php if  ($group) : ?>

    <h1><?= $group['group_name'] ?></h1>

    <a href="create-discussion.php?group_id=<?= $groupId ?>" class="button">Create Topic</a>

    <h3>Topics</h3>

    <?php if (count($discussions) > 0) : ?>

        <ul>
            <?php foreach ($discussions as $discussion) : ?>
                <li>
                    <a href="discussion.php?id=<?= $discussion['id'] ?>"><?= $discussion['subject'] ?></a>
                    <span>by: <?= $discussion['username'] ?></span>
                </li>
            <?php endforeach; ?>
        </ul>

        <?php else : ?>

            <p id="user-page-info">No topics yet.</p>

        <?php endif; ?>


        <?php if ($isCreator) : ?>

            <h3>Pending Applications</h3>

            <?php if (count($applications) > 0) : ?>

                <ul>
                    <?php foreach ($applications as $application) : ?>
                        <li>
                            <span class="applicant-span">by:<?= $application['username'] ?></span>
                            <form action="handle-application.php" method="POST" class="application-form">
                                <input type="hidden" name="application_id" value="<?= $application['id'] ?>">
                                <input type="hidden" name="group_id" value="<?= $groupId ?>">
                                <button type="submit" name="action" value="approve">Approve</button>
                                <button type="submit" name="action" value="reject">Reject</button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>

            <?php else : ?>

                <p>No pending applications.</p>

            <?php endif; ?>

        <?php endif; ?>

    <?php endif; ?>    

     </main>
     
     <?php require 'footer.php'; ?>