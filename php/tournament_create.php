<?php
session_start();
include __DIR__ . '/../Private/Connection.php';

// Alleen POST requests accepteren
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize & haal input
    $tournamentname = trim($_POST['tournamentname'] ?? '');
    $sportid = (int) ($_POST['sportid'] ?? 0);
    $startdate = $_POST['startdate'] ?? '';
    $enddate = $_POST['enddate'] ?? '';
    $teamids = $_POST['teamid'] ?? [];

    // VALIDATIE
    if (empty($tournamentname) || empty($sportid) || empty($startdate) || empty($enddate)) {
        $_SESSION['message'] = "Please fill in all required fields.";
        header("Location: ../index.php?page=general/tournament_create");
        exit;
    }

    if ($enddate < $startdate) {
        $_SESSION['message'] = "End date cannot be before start date.";
        header("Location: ../index.php?page=general/tournament_create");
        exit;
    }

    if (empty($teamids)) {
        $_SESSION['message'] = "Please select at least one team.";
        header("Location: ../index.php?page=general/tournament_create");
        exit;
    }

    try {
        $pdo->beginTransaction();

        // 1️⃣ Insert tournament
        $stmt = $pdo->prepare("
            INSERT INTO tournament (sportid, tournamentname, startdate, enddate)
            VALUES (:sportid, :tournamentname, :startdate, :enddate)
        ");
        $stmt->execute([
            ':sportid' => $sportid,
            ':tournamentname' => $tournamentname,
            ':startdate' => $startdate,
            ':enddate' => $enddate
        ]);

        $tournamentid = $pdo->lastInsertId();

        // 2️⃣ Filter teams: alleen teams van deze sport
        $placeholders = implode(',', array_fill(0, count($teamids), '?'));
        $validStmt = $pdo->prepare("
            SELECT teamid FROM team 
            WHERE sportid = ? AND teamid IN ($placeholders)
        ");
        $validStmt->execute(array_merge([$sportid], $teamids));
        $validTeams = $validStmt->fetchAll(PDO::FETCH_COLUMN);

        if (empty($validTeams)) {
            throw new Exception("No valid teams selected for this sport.");
        }

        // 3️⃣ Voeg teams toe in koppeltabel
        $stmt = $pdo->prepare("
            INSERT INTO tournament_team (tournamentid, teamid) 
            VALUES (:tournamentid, :teamid)
        ");
        foreach ($validTeams as $teamid) {
            $stmt->execute([
                ':tournamentid' => $tournamentid,
                ':teamid' => $teamid
            ]);
        }

        $pdo->commit();

        $_SESSION['message'] = "You have successfully created the tournament.";
        header("Location: ../index.php?page=general/tournament_overview");
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['message'] = "Error creating tournament: " . $e->getMessage();
        header("Location: ../index.php?page=general/tournament_create");
        exit;
    }

} else {
    $_SESSION['message'] = "Invalid request.";
    header("Location: ../index.php?page=general/tournament_create");
    exit;
}