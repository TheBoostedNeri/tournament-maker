<?php
session_start();
require_once __DIR__ . '/../Private/Connection.php';

$_SESSION['teamname'] = $_POST['teamname'];
$_SESSION['sportid'] = $_POST['sportid'];

if (!isset($_SESSION['roleid']) || (int) $_SESSION['roleid'] !== 1) {
    $_SESSION['message'] = 'Access denied.';
    header('Location: ../index.php?page=general/login');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php?page=general/team_create');
    exit();
}

$teamname = trim($_POST['teamname'] ?? '');
$sportid = (int) ($_POST['sportid'] ?? 0);
$playercount = (int) ($_POST['playercount'] ?? 0);

if ($teamname === '' || $sportid <= 0 || $playercount < 0) {
    $_SESSION['message'] = 'Please fill in all fields correctly.';
    header('Location: ../index.php?page=general/team_create');
    exit();
}

$sportStmt = $pdo->prepare('SELECT sportid, minimumplayercount FROM sport WHERE sportid = :sportid LIMIT 1');
$sportStmt->execute(['sportid' => $sportid]);
$sport = $sportStmt->fetch(PDO::FETCH_ASSOC);

if (!$sport) {
    $_SESSION['message'] = 'Selected sport does not exist.';
    header('Location: ../index.php?page=general/team_create');
    exit();
}

$minimumPlayerCount = (int) ($sport['minimumplayercount'] ?? 0);

if ($playercount < $minimumPlayerCount) {
    $_SESSION['message'] = 'Player count cannot be lower than the selected sport minimum (' . $minimumPlayerCount . ').';
    header('Location: ../index.php?page=general/team_create');
    exit();
}

try {
    $insertStmt = $pdo->prepare(
        'INSERT INTO team (teamname, sportid, playercount) VALUES (:teamname, :sportid, :playercount)'
    );

    $insertStmt->execute([
        'teamname' => $teamname,
        'sportid' => $sportid,
        'playercount' => $playercount,
    ]);

    $_SESSION['highlight_teamid'] = (int) $pdo->lastInsertId();
    $_SESSION['highlight_team_action'] = 'created';
    $_SESSION['message'] = 'Team created successfully.';
    header('Location: ../index.php?page=general/team_overview');
    exit();
} catch (PDOException $e) {
    $_SESSION['message'] = 'Error creating team.' . $e->getMessage();
    header('Location: ../index.php?page=general/team_create');
    exit();
}
