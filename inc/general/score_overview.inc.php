<?php
include __DIR__ . '/../../Private/Connection.php';

$matchesStmt = $pdo->query("
    SELECT
        m.matchid,
        m.match_name,
        m.startdatetime,
        m.enddatetime,
        m.status,
        m.score1,
        m.score2,
        m.team1_id,
        m.team2_id,
        t.tournamentname,
        team_one.teamname AS direct_team_one,
        team_two.teamname AS direct_team_two
    FROM `matches` m
    INNER JOIN tournament t ON t.tournamentid = m.tournamentid
    LEFT JOIN team team_one ON team_one.teamid = m.team1_id
    LEFT JOIN team team_two ON team_two.teamid = m.team2_id
    WHERE t.active = 1
    ORDER BY FIELD(m.status, 'Bezig', 'Gepland', 'Afgelopen'), m.startdatetime ASC, m.matchid ASC
");
$matches = $matchesStmt->fetchAll(PDO::FETCH_ASSOC);

$teamsByMatch = [];
if ($matches) {
    $matchIds = array_map(static function ($match) {
        return (int) $match['matchid'];
    }, $matches);

    $placeholders = implode(',', array_fill(0, count($matchIds), '?'));
    $teamsStmt = $pdo->prepare("
        SELECT
            mt.matchid,
            mt.teamid,
            mt.score,
            mt.teamposition,
            tm.teamname
        FROM matchteam mt
        INNER JOIN team tm ON tm.teamid = mt.teamid
        WHERE mt.matchid IN ($placeholders)
        ORDER BY mt.matchid ASC, mt.teamposition ASC, mt.matchteamid ASC
    ");
    $teamsStmt->execute($matchIds);

    foreach ($teamsStmt->fetchAll(PDO::FETCH_ASSOC) as $teamRow) {
        $teamsByMatch[(int) $teamRow['matchid']][] = $teamRow;
    }
}

function liveScoreValue($matchScore, $teamScore, $otherMatchScore, $otherTeamScore)
{
    if ($teamScore !== null) {
        $teamScoreInt = (int) $teamScore;
        $otherTeamScoreInt = ($otherTeamScore !== null) ? (int) $otherTeamScore : 0;

        if ($teamScoreInt !== 0 || $otherTeamScoreInt !== 0 || ($matchScore === null && $otherMatchScore === null)) {
            return $teamScoreInt;
        }
    }

    if ($matchScore !== null) {
        return (int) $matchScore;
    }

    return ($teamScore !== null) ? (int) $teamScore : 0;
}
?>

<div class="referee-container live-score-container">
    <div class="referee-header live-score-header">
        <div>
            <h1>Live score</h1>
            <p class="referee-subtitle">Current match results and status.</p>
        </div>
    </div>

    <div class="referee-table-wrap live-score-table-wrap">
        <table class="referee-table live-score-table">
            <thead>
                <tr>
                    <th>Tournament</th>
                    <th>Team 1</th>
                    <th>Score</th>
                    <th>Team 2</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($matches): ?>
                    <?php foreach ($matches as $match): ?>
                        <?php
                        $linkedTeams = $teamsByMatch[(int) $match['matchid']] ?? [];
                        $linkedTeamOne = $linkedTeams[0] ?? [];
                        $linkedTeamTwo = $linkedTeams[1] ?? [];

                        $teamOne = $match['direct_team_one'] ?: ($linkedTeamOne['teamname'] ?? 'TBD');
                        $teamTwo = $match['direct_team_two'] ?: ($linkedTeamTwo['teamname'] ?? 'TBD');

                        $scoreOne = liveScoreValue(
                            $match['score1'],
                            $linkedTeamOne['score'] ?? null,
                            $match['score2'],
                            $linkedTeamTwo['score'] ?? null
                        );
                        $scoreTwo = liveScoreValue(
                            $match['score2'],
                            $linkedTeamTwo['score'] ?? null,
                            $match['score1'],
                            $linkedTeamOne['score'] ?? null
                        );

                        $status = (string) ($match['status'] ?? 'Gepland');
                        $statusClass = strtolower($status);
                        $startTime = strtotime($match['startdatetime']);
                        $endTime = strtotime($match['enddatetime']);
                        $dateLabel = ($startTime !== false)
                            ? date('d-m-Y H:i', $startTime) . (($endTime !== false) ? ' - ' . date('H:i', $endTime) : '')
                            : '-';
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($match['tournamentname'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="live-score-team"><?php echo htmlspecialchars($teamOne, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>
                                <span class="live-score-score">
                                    <?php echo htmlspecialchars((string) $scoreOne, ENT_QUOTES, 'UTF-8'); ?>
                                    <span aria-hidden="true">-</span>
                                    <?php echo htmlspecialchars((string) $scoreTwo, ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            </td>
                            <td class="live-score-team"><?php echo htmlspecialchars($teamTwo, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($dateLabel, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>
                                <span class="live-score-status live-score-status-<?php echo htmlspecialchars($statusClass, ENT_QUOTES, 'UTF-8'); ?>">
                                    <?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="referee-empty">No matches found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
