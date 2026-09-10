<?php

session_start();

require 'database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];

$applicationId = $_POST['application_id'] ?? null;

$groupId = $_POST['group_id'] ?? null;

$action = $_POST['action'] ?? null;

if (!$applicationId || !$groupId || !$action) {
    exit();

}

if ($action !== 'approve' && $action !== 'reject') {
    exit();
}

$sql = "SELECT id 
        FROM group_members
        WHERE group_id = :group_id
        AND user_id = :user_id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':group_id' => $groupId,
            ':user_id' => $userId
        ]);

        $member = $stmt->fetch();
        
        if (!$member) {
            exit();
        }


        $sql = "SELECT id, user_id
               FROM group_applications
               WHERE id = :application_id
               AND group_id = :group_id
               AND status = 'pending'";

               $stmt = $pdo->prepare($sql);

               $stmt->execute([

               ':application_id' => $applicationId,
               ':group_id' => $groupId
               ]);

               $application = $stmt->fetch();

               if (!$application) {
                exit();
               }


               if ($action === 'approve') {

               $sql = "INSERT INTO group_members (group_id, user_id)
                       VALUES (:group_id, :user_id)";

                       $stmt = $pdo->prepare($sql);
                       
                       $stmt->execute([
                        ':group_id' => $groupId,
                        ':user_id' => $application['user_id']
                       ]);

                       $sql = "UPDATE group_applications
                              SET status = 'approved'
                              WHERE id = :application_id";

                       $stmt = $pdo->prepare($sql);
                    
                        $stmt->execute([
                            ':application_id' => $applicationId
                        ]);

               }


                        if ($action === 'reject') {

                        $sql = "UPDATE group_applications
                               SET status = 'rejected'
                               WHERE id = :application_id";
                        

                        $stmt = $pdo->prepare($sql);

                        $stmt->execute([
                            ':application_id' => $applicationId
                        ]);
               }

               header("Location: group.php?id=" . $groupId);
               exit();



?>

<?php require 'header.php'; ?>




<?php require 'footer.php'; ?>
