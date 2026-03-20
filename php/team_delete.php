<?php
session_start();
require_once __DIR__ . '/../Private/Connection.php';

if (!isset($_SESSION['roleid']) || (int) $_SESSION['roleid'] !== 1) {
    $_SESSION['message'] = 'Access denied.';
    header('Location: ../index.php?page=general/login');
    exit();
}

$teamid = (int) ($_GET['teamid'] ?? 0);

if ($teamid <= 0) {
    $_SESSION['message'] = 'Invalid team id.';
    header('Location: ../index.php?page=general/team_overview');
    exit();
}

$linkedStmt = $pdo->prepare('SELECT COUNT(*) FROM matchteam WHERE teamid = :teamid');
$linkedStmt->execute(['teamid' => $teamid]);
$linkedCount = (int) $linkedStmt->fetchColumn();

if ($linkedCount > 0) {
    $_SESSION['message'] = 'Team cannot be deleted because matches are linked to it.';
    header('Location: ../index.php?page=general/team_overview');
    exit();
}

try {
    $deleteStmt = $pdo->prepare('DELETE FROM team WHERE teamid = :teamid');
    $deleteStmt->execute(['teamid' => $teamid]);

    if ($deleteStmt->rowCount() > 0) {
        $_SESSION['message'] = 'Team deleted successfully.';
    } else {
        $_SESSION['message'] = 'Team not found.';
    }

    header('Location: ../index.php?page=general/team_overview');
    exit();
} catch (PDOException $e) {
    $_SESSION['message'] = 'Error deleting team.';
    header('Location: ../index.php?page=general/team_overview');
    exit();
}
