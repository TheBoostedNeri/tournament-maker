<?php
// Fetches all tournaments with their sport name.

$stmt = $pdo->prepare("
    SELECT t.tournamentid, t.tournamentname, t.startdate, t.enddate,
           s.sportname
    FROM tournament t
    JOIN sport s ON s.sportid = t.sportid
    ORDER BY t.startdate DESC
");
$stmt->execute();
$tournaments = $stmt->fetchAll(PDO::FETCH_ASSOC);