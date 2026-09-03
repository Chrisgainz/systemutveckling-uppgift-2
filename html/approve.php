<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'database.php';

$applicationId = $_POST['application_id'] ?? null;


$sql = "SELECT *
        FROM group_applications
        WHERE id = :application_id";

$stmt = $pdo->prepare($sql);

$stmt->execute([':application_id' => $applicationId]);


$application = $stmt->fetch();

if (!$application) {
    exit("Application not found.");
    
}


$sql = "SELECT created_by
        FROM groups
        WHERE id = :group_id";

$stmt = $pdo->prepare($sql);

$stmt->execute([':group_id' => $application['group_id']]);

$group = $stmt->fetch();

if (!$group || $group['created_by'] != $_SESSION['user_id']) {
    exit("You are not allowed to approve this application.");    
    
}


$sql = "INSERT INTO group_members (group_id, user_id)
        VALUES (:group_id, :user_id)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':group_id' => $application['group_id'],
    ':user_id' => $application['user_id']
]);


$sql = "UPDATE group_applications
        SET status = 'approved'
        WHERE id = :application_id";

$stmt = $pdo->prepare($sql);

$stmt->execute([':application_id' => $applicationId]);

header("Location: group.php?id=" . $application['group_id']);
exit();