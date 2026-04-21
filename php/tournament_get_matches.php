<?php
// Fetches all matches for the selected tournament.

$stmt = $pdo->prepare("
    SELECT
        m.matchid,
        m.match_name,
        m.round,
        m.startdatetime,
        m.enddatetime,
        m.score1,
        m.score2,
        t1.teamname  AS team1_name,
        t2.teamname  AS team2_name,
        tw.teamname  AS winner_name,
        m.team1_id,
        m.team2_id,
        m.winner_id,
        CONCAT(u.firstname, ' ', COALESCE(u.middlename, ''), ' ', u.lastname) AS referee_name
    FROM matches m
    LEFT JOIN team  t1 ON t1.teamid = m.team1_id
    LEFT JOIN team  t2 ON t2.teamid = m.team2_id
    LEFT JOIN team  tw ON tw.teamid = m.winner_id
    LEFT JOIN users u  ON u.userid  = m.refereeid
    WHERE m.tournamentid = :tid
    ORDER BY m.round ASC, m.startdatetime ASC
");
$stmt->execute([':tid' => $selectedId]);
$matches = $stmt->fetchAll(PDO::FETCH_ASSOC);