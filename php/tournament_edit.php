<?php
session_start();
include __DIR__ . '/../Private/Connection.php';

// Check submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Data ophalen
    $tournamentid = (int) $_POST['tournamentid'];
    $name = trim($_POST['tournamentname']);
    $sportid = (int) $_POST['sportid'];
    $startdate = $_POST['startdate'];
    $enddate = $_POST['enddate'];
    $teamids = $_POST['teamid'] ?? [];

    // =========================
    // VALIDATIE
    // =========================

    if (empty($name) || empty($startdate) || empty($enddate)) {
        $_SESSION['message'] = "Please fill in all required fields.";
        header("Location: ../index.php?page=general/tournament_edit&tournamentid=$tournamentid");
        exit();
    }

    if ($enddate < $startdate) {
        $_SESSION['message'] = "End date cannot be before start date.";
        header("Location: ../index.php?page=general/tournament_edit&tournamentid=$tournamentid");
        exit();
    }

    try {
        $pdo->beginTransaction();

        // =========================
        // 1. UPDATE TOURNAMENT
        // =========================
        $stmt = $pdo->prepare("
            UPDATE tournament 
            SET tournamentname = :name,
                startdate = :startdate,
                enddate = :enddate
            WHERE tournamentid = :id
        ");

        $stmt->execute([
            'name' => $name,
            'startdate' => $startdate,
            'enddate' => $enddate,
            'id' => $tournamentid
        ]);

        // =========================
        // 2. FILTER TEAMS (BELANGRIJK)
        // Alleen teams met juiste sportid toestaan
        // =========================
        if (!empty($teamids)) {

            $placeholders = implode(',', array_fill(0, count($teamids), '?'));

            $validStmt = $pdo->prepare("
                SELECT teamid FROM team 
                WHERE sportid = ? 
                AND teamid IN ($placeholders)
            ");

            $validStmt->execute(array_merge([$sportid], $teamids));
            $validTeams = $validStmt->fetchAll(PDO::FETCH_COLUMN);

        } else {
            $validTeams = [];
        }

        // =========================
        // 3. HUIDIGE TEAMS OPHALEN
        // =========================
        $currentStmt = $pdo->prepare("
            SELECT teamid FROM tournament_team 
            WHERE tournamentid = ?
        ");
        $currentStmt->execute([$tournamentid]);
        $currentTeams = $currentStmt->fetchAll(PDO::FETCH_COLUMN);

        // =========================
        // 4. BEREKEN VERSCHIL
        // =========================
        $teamsToAdd = array_diff($validTeams, $currentTeams);
        $teamsToRemove = array_diff($currentTeams, $validTeams);

        // =========================
        // 5. TOEVOEGEN
        // =========================
        if (!empty($teamsToAdd)) {
            $insertStmt = $pdo->prepare("
                INSERT INTO tournament_team (tournamentid, teamid)
                VALUES (?, ?)
            ");

            foreach ($teamsToAdd as $teamid) {
                $insertStmt->execute([$tournamentid, $teamid]);
            }
        }

        // =========================
        // 6. VERWIJDEREN
        // =========================
        if (!empty($teamsToRemove)) {
            $placeholders = implode(',', array_fill(0, count($teamsToRemove), '?'));

            $deleteStmt = $pdo->prepare("
                DELETE FROM tournament_team 
                WHERE tournamentid = ? 
                AND teamid IN ($placeholders)
            ");

            $deleteStmt->execute(array_merge([$tournamentid], $teamsToRemove));
        }

        $pdo->commit();

        $_SESSION['message'] = "You have successfully updated the tournament.";
        header("Location: ../index.php?page=general/tournament_overview");
        exit();

    } catch (PDOException $e) {
        $pdo->rollBack();

        $_SESSION['message'] = "Error: " . $e->getMessage();
        header("Location: ../index.php?page=general/tournament_edit&tournamentid=$tournamentid");
        exit();
    }

} else {
    echo "Invalid request.";
    exit();
}