<?php
require_once __DIR__ . '/../Private/Connection.php';

try {

    /* =========================
       INPUT
    ========================= */
    $matchid = $_POST['matchid'] ?? null;
    $score1  = $_POST['score1'] ?? null;
    $score2  = $_POST['score2'] ?? null;

    /* =========================
       VALIDATIE
    ========================= */
    if ($matchid === null || $score1 === null || $score2 === null) {
        throw new Exception("Ontbrekende gegevens!");
    }

    if ($score1 < 0 || $score2 < 0) {
        throw new Exception("Score kan niet negatief zijn!");
    }

    if ($score1 == $score2) {
        throw new Exception("Gelijke score niet toegestaan!");
    }

    /* =========================
       TEAMS OPHALEN
    ========================= */
    $stmt = $pdo->prepare("
        SELECT matchteamid, teamid 
        FROM matchteam 
        WHERE matchid = :matchid 
        ORDER BY matchteamid ASC
    ");
    $stmt->execute(['matchid' => $matchid]);
    $teams = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($teams) < 2) {
        throw new Exception("Wedstrijd heeft geen 2 teams!");
    }

    /* =========================
       TRANSACTION START
    ========================= */
    $pdo->beginTransaction();

    /* =========================
       SCORES OPSLAAN
    ========================= */
    $pdo->prepare("UPDATE matchteam SET score = ? WHERE matchteamid = ?")
        ->execute([$score1, $teams[0]['matchteamid']]);

    $pdo->prepare("UPDATE matchteam SET score = ? WHERE matchteamid = ?")
        ->execute([$score2, $teams[1]['matchteamid']]);

    /* =========================
       WINNAAR BEPALEN
    ========================= */
    $winner = ($score1 > $score2)
        ? $teams[0]['teamid']
        : $teams[1]['teamid'];

    /* =========================
       WINNAAR OPSLAAN IN MATCH
    ========================= */
    $stmt = $pdo->prepare("
        UPDATE `matches`
        SET winner_teamid = ?
        WHERE matchid = ?
    ");
    $stmt->execute([$winner, $matchid]);

    /* =========================
       VOLGENDE MATCH OPHALEN
    ========================= */
    $stmt = $pdo->prepare("
        SELECT next_matchid 
        FROM `matches` 
        WHERE matchid = ?
    ");
    $stmt->execute([$matchid]);
    $nextMatch = $stmt->fetchColumn();

    /* =========================
       DOORZETTEN NAAR VOLGENDE RONDE
    ========================= */
    if ($nextMatch) {

        // check of winnaar al bestaat
        $stmt = $pdo->prepare("
            SELECT COUNT(*) 
            FROM matchteam 
            WHERE matchid = ? AND teamid = ?
        ");
        $stmt->execute([$nextMatch, $winner]);
        $exists = $stmt->fetchColumn();

        // check hoeveel teams al in match zitten
        $stmt = $pdo->prepare("
            SELECT COUNT(*) 
            FROM matchteam 
            WHERE matchid = ?
        ");
        $stmt->execute([$nextMatch]);
        $count = $stmt->fetchColumn();

        if ($exists == 0 && $count < 2) {
            $stmt = $pdo->prepare("
                INSERT INTO matchteam (matchid, teamid, score)
                VALUES (?, ?, 0)
            ");
            $stmt->execute([$nextMatch, $winner]);
        }
    }

    /* =========================
       COMMIT
    ========================= */
    $pdo->commit();

    $_SESSION['message'] = "Uitslag opgeslagen + winnaar doorgestuurd!";

} catch (Exception $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $_SESSION['message'] = "Fout: " . $e->getMessage();
}

/* =========================
   REDIRECT
========================= */
header("Location: ../index.php?page=general/insert_score");
exit;