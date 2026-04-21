<?php
session_start();
require_once __DIR__ . '/../Private/Connection.php';

if (!isset($_SESSION['roleid']) || (int) $_SESSION['roleid'] !== 1) {
    $_SESSION['message'] = 'Access denied.';
    $_SESSION['message_type'] = 'error';
    header('Location: ../index.php?page=general/login');
    exit();
}

$matchId = (int) ($_GET['matchid'] ?? 0);

if ($matchId <= 0) {
    $_SESSION['message'] = 'Invalid match id.';
    $_SESSION['message_type'] = 'error';
    header('Location: ../index.php?page=general/match_overview');
    exit();
}

try {
    $pdo->beginTransaction();

    $deleteLinksStmt = $pdo->prepare("DELETE FROM matchteam WHERE matchid = :matchid");
    $deleteLinksStmt->execute(['matchid' => $matchId]);

    $deleteMatchStmt = $pdo->prepare("DELETE FROM `matches` WHERE matchid = :matchid");
    $deleteMatchStmt->execute(['matchid' => $matchId]);

    $pdo->commit();

    $_SESSION['message'] = $deleteMatchStmt->rowCount() > 0 ? 'Match deleted successfully.' : 'Match not found.';
    $_SESSION['message_type'] = $deleteMatchStmt->rowCount() > 0 ? 'success' : 'error';
    header('Location: ../index.php?page=general/match_overview');
    exit();
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $_SESSION['message'] = 'Error deleting match.';
    $_SESSION['message_type'] = 'error';
    header('Location: ../index.php?page=general/match_overview');
    exit();
}
