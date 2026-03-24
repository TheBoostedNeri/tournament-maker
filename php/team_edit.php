<?php
session_start();
require_once __DIR__ . '/../Private/Connection.php';

if (!isset($_SESSION['roleid']) || (int) $_SESSION['roleid'] !== 1) {
    $_SESSION['message'] = 'Access denied.';
    header('Location: ../index.php?page=general/login');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php?page=general/team_overview');
    exit();
}

$teamid = (int) ($_POST['teamid'] ?? 0);
$teamname = trim($_POST['teamname'] ?? '');
$sportid = (int) ($_POST['sportid'] ?? 0);
$playercount = (int) ($_POST['playercount'] ?? 0);

if ($teamid <= 0 || $teamname === '' || $sportid <= 0 || $playercount < 0) {
    $_SESSION['message'] = 'Please fill in all fields correctly.';
    header('Location: ../index.php?page=general/team_edit&teamid=' . $teamid);
    exit();
}

$sportStmt = $pdo->prepare('SELECT sportid, minimumplayercount FROM sport WHERE sportid = :sportid LIMIT 1');
$sportStmt->execute(['sportid' => $sportid]);
$sport = $sportStmt->fetch(PDO::FETCH_ASSOC);

if (!$sport) {
    $_SESSION['message'] = 'Selected sport does not exist.';
    header('Location: ../index.php?page=general/team_edit&teamid=' . $teamid);
    exit();
}

$minimumPlayerCount = (int) ($sport['minimumplayercount'] ?? 0);

if ($playercount < $minimumPlayerCount) {
    $_SESSION['message'] = 'Player count cannot be lower than the selected sport minimum (' . $minimumPlayerCount . ').';
    header('Location: ../index.php?page=general/team_edit&teamid=' . $teamid);
    exit();
}

try {
    $updateStmt = $pdo->prepare(
        'UPDATE team SET teamname = :teamname, sportid = :sportid, playercount = :playercount WHERE teamid = :teamid'
    );

    $updateStmt->execute([
        'teamname' => $teamname,
        'sportid' => $sportid,
        'playercount' => $playercount,
        'teamid' => $teamid,
    ]);

    $_SESSION['highlight_teamid'] = $teamid;
    $_SESSION['highlight_team_action'] = 'updated';
    $_SESSION['message'] = 'Team updated successfully.';
    header('Location: ../index.php?page=general/team_overview');
    exit();
} catch (PDOException $e) {
    $_SESSION['message'] = 'Error updating team.';
    header('Location: ../index.php?page=general/team_edit&teamid=' . $teamid);
    exit();
}
