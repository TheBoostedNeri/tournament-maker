<?php
session_start();
require_once __DIR__ . '/../Private/Connection.php';

if (!isset($_SESSION['roleid']) || (int) $_SESSION['roleid'] !== 1) {
    $_SESSION['message'] = 'Access denied.';
    $_SESSION['message_type'] = 'error';
    header('Location: ../index.php?page=general/login');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php?page=general/match_overview');
    exit();
}

$matchId = (int) ($_POST['matchid'] ?? 0);
$matchName = trim($_POST['match_name'] ?? '');
$tournamentId = (int) ($_POST['tournamentid'] ?? 0);
$teamOneId = (int) ($_POST['team1id'] ?? 0);
$teamTwoId = (int) ($_POST['team2id'] ?? 0);
$refereeId = (int) ($_POST['refereeid'] ?? 0);
$startDateTime = trim($_POST['startdatetime'] ?? '');
$endDateTime = trim($_POST['enddatetime'] ?? '');
$status = trim($_POST['status'] ?? '');

if ($matchId <= 0 || $matchName === '' || $tournamentId <= 0 || $teamOneId <= 0 || $teamTwoId <= 0 || $refereeId <= 0 || $startDateTime === '' || $endDateTime === '' || $status === '') {
    $_SESSION['message'] = 'Please fill in all required fields.';
    $_SESSION['message_type'] = 'error';
    header('Location: ../index.php?page=general/match_edit&matchid=' . $matchId);
    exit();
}

$duplicateStmt = $pdo->prepare("
    SELECT *
    FROM matches
    WHERE match_name = :match_name
");

$duplicateStmt->execute([
    'match_name' => $matchName,
]);

if ($duplicateStmt->fetch()) {
    $_SESSION['message'] = 'Match name already exists.';
    $_SESSION['message_type'] = 'error';
    header('Location: ../index.php?page=general/match_edit&matchid=' . $matchId);
    exit();
}

if (!in_array($status, ['Gepland', 'Bezig', 'Afgelopen'], true)) {
    $_SESSION['message'] = 'Invalid status selected.';
    $_SESSION['message_type'] = 'error';
    header('Location: ../index.php?page=general/match_edit&matchid=' . $matchId);
    exit();
}

if ($teamOneId === $teamTwoId) {
    $_SESSION['message'] = 'A match requires two different teams.';
    $_SESSION['message_type'] = 'error';
    header('Location: ../index.php?page=general/match_edit&matchid=' . $matchId);
    exit();
}

$startTimestamp = strtotime($startDateTime);
$endTimestamp = strtotime($endDateTime);

if ($startTimestamp === false || $endTimestamp === false || $endTimestamp <= $startTimestamp) {
    $_SESSION['message'] = 'End time must be after the start time.';
    $_SESSION['message_type'] = 'error';
    header('Location: ../index.php?page=general/match_edit&matchid=' . $matchId);
    exit();
}

$teamCheckStmt = $pdo->prepare("
    SELECT COUNT(DISTINCT teamid)
    FROM tournament_team
    WHERE tournamentid = :tournamentid
      AND teamid IN (:teamone, :teamtwo)
");
$teamCheckStmt->execute([
    'tournamentid' => $tournamentId,
    'teamone' => $teamOneId,
    'teamtwo' => $teamTwoId,
]);

if ((int) $teamCheckStmt->fetchColumn() !== 2) {
    $_SESSION['message'] = 'Selected teams must belong to the chosen tournament.';
    $_SESSION['message_type'] = 'error';
    header('Location: ../index.php?page=general/match_edit&matchid=' . $matchId);
    exit();
}

$resultIdsStmt = $pdo->prepare("
    SELECT resultid
    FROM matchteam
    WHERE matchid = :matchid
    ORDER BY matchteamid ASC
");
$resultIdsStmt->execute(['matchid' => $matchId]);
$existingResultIds = $resultIdsStmt->fetchAll(PDO::FETCH_COLUMN);

try {
    $pdo->beginTransaction();

    $updateMatchStmt = $pdo->prepare("
        UPDATE `matches`
        SET tournamentid = :tournamentid,
            refereeid = :refereeid,
            startdatetime = :startdatetime,
            enddatetime = :enddatetime,
            status = :status,
            match_name = :match_name
        WHERE matchid = :matchid
    ");
    $updateMatchStmt->execute([
        'matchid' => $matchId,
        'tournamentid' => $tournamentId,
        'refereeid' => $refereeId,
        'startdatetime' => date('Y-m-d H:i:s', $startTimestamp),
        'enddatetime' => date('Y-m-d H:i:s', $endTimestamp),
        'status' => $status,
        'match_name' => $matchName,
    ]);

    $deleteMatchTeamsStmt = $pdo->prepare("DELETE FROM matchteam WHERE matchid = :matchid");
    $deleteMatchTeamsStmt->execute(['matchid' => $matchId]);

    $insertMatchTeamStmt = $pdo->prepare("
        INSERT INTO matchteam (matchid, teamid, resultid)
        VALUES (:matchid, :teamid, :resultid)
    ");

    $insertMatchTeamStmt->execute([
        'matchid' => $matchId,
        'teamid' => $teamOneId,
        'resultid' => $existingResultIds[0] ?? null,
    ]);

    $insertMatchTeamStmt->execute([
        'matchid' => $matchId,
        'teamid' => $teamTwoId,
        'resultid' => $existingResultIds[1] ?? null,
    ]);

    $pdo->commit();

    $_SESSION['highlight_matchid'] = $matchId;
    $_SESSION['highlight_match_action'] = 'updated';
    $_SESSION['message'] = 'Match updated successfully.';
    $_SESSION['message_type'] = 'success';
    header('Location: ../index.php?page=general/match_overview');
    exit();
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $_SESSION['message'] = 'Error updating match.';
    $_SESSION['message_type'] = 'error';
    header('Location: ../index.php?page=general/match_edit&matchid=' . $matchId);
    exit();
}
