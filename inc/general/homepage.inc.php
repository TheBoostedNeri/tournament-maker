<?php
require_once __DIR__ . '/../../Private/Connection.php';

$homeScoresStmt = $pdo->query("
    SELECT
        m.matchid,
        m.startdatetime,
        m.status,
        t.tournamentname,
        COALESCE(team_one.teamname, linked_team_one.teamname, 'TBD') AS team_one_name,
        COALESCE(team_two.teamname, linked_team_two.teamname, 'TBD') AS team_two_name,
        CASE
            WHEN COALESCE(m.score1, 0) <> 0 OR COALESCE(m.score2, 0) <> 0 THEN COALESCE(m.score1, 0)
            ELSE COALESCE(mt_one.score, 0)
        END AS score_one,
        CASE
            WHEN COALESCE(m.score1, 0) <> 0 OR COALESCE(m.score2, 0) <> 0 THEN COALESCE(m.score2, 0)
            ELSE COALESCE(mt_two.score, 0)
        END AS score_two
    FROM `matches` m
    INNER JOIN tournament t ON t.tournamentid = m.tournamentid
    LEFT JOIN team team_one ON team_one.teamid = m.team1_id
    LEFT JOIN team team_two ON team_two.teamid = m.team2_id
    LEFT JOIN matchteam mt_one ON mt_one.matchid = m.matchid AND mt_one.teamposition = 1
    LEFT JOIN matchteam mt_two ON mt_two.matchid = m.matchid AND mt_two.teamposition = 2
    LEFT JOIN team linked_team_one ON linked_team_one.teamid = mt_one.teamid
    LEFT JOIN team linked_team_two ON linked_team_two.teamid = mt_two.teamid
    WHERE t.active = 1
    ORDER BY FIELD(m.status, 'Bezig', 'Gepland', 'Afgelopen'), m.startdatetime ASC, m.matchid ASC
    LIMIT 4
");
$homeScores = $homeScoresStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="home-container">

    <div class="left-panel">
        <h2>Live Scores</h2>

        <?php if ($homeScores): ?>
            <?php foreach ($homeScores as $score): ?>
                <?php
                $startTime = strtotime($score['startdatetime']);
                $dateLabel = ($startTime !== false) ? date('d-m-Y H:i', $startTime) : '-';
                $status = (string) ($score['status'] ?? 'Gepland');
                ?>
                <div class="score-box home-score-box">
                    <div class="home-score-meta">
                        <span><?php echo htmlspecialchars($score['tournamentname'], ENT_QUOTES, 'UTF-8'); ?></span>
                        <span class="live-score-status live-score-status-<?php echo htmlspecialchars(strtolower($status), ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                    </div>

                    <div class="home-score-line">
                        <span><?php echo htmlspecialchars($score['team_one_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                        <strong>
                            <?php echo (int) $score['score_one']; ?>
                            -
                            <?php echo (int) $score['score_two']; ?>
                        </strong>
                        <span><?php echo htmlspecialchars($score['team_two_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>

                    <p class="home-score-time"><?php echo htmlspecialchars($dateLabel, ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="score-box home-score-box">
                No matches found.
            </div>
        <?php endif; ?>

        <a class="home-score-link" href="index.php?page=general/score_overview">View all live scores</a>

    </div>

    <div class="right-panel">
        <h1>Welcome</h1>

        <p>
            Sports info and latest news here.
        </p>

        <p>
            Announcements and latest match info here.
        </p>
    </div>

</div>


<footer class="footer">
    <a href="index.php?page=general/contactpage">Contact Us</a>
    <a href="index.php?page=general/aboutpage">About Us</a>
</footer>
