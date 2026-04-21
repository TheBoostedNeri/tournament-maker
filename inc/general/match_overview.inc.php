<?php
include __DIR__ . '/../../Private/Connection.php';

if (!isset($_SESSION['roleid']) || (int) $_SESSION['roleid'] !== 1) {
    echo 'Access denied';
    exit();
}

$selectedTournamentId = (int) ($_GET['tournamentid'] ?? 0);
$selectedStatus = trim($_GET['status'] ?? '');
$selectedDate = trim($_GET['matchdate'] ?? '');

$tournamentsStmt = $pdo->query("
    SELECT tournamentid, tournamentname
    FROM tournament
    WHERE active = 1
    ORDER BY tournamentname ASC
");
$tournaments = $tournamentsStmt->fetchAll(PDO::FETCH_ASSOC);

$where = [];
$params = [];

if ($selectedTournamentId > 0) {
    $where[] = 'm.tournamentid = :tournamentid';
    $params['tournamentid'] = $selectedTournamentId;
}

if ($selectedDate !== '') {
    $where[] = 'DATE(m.startdatetime) = :matchdate';
    $params['matchdate'] = $selectedDate;
}

if ($selectedStatus !== '') {
    $where[] = 'm.status = :status';
    $params['status'] = $selectedStatus;
}

$matchesSql = "
    SELECT
        m.matchid,
        m.match_name,
        m.startdatetime,
        m.enddatetime,
        m.status,
        t.tournamentname,
        CONCAT_WS(' ', u.firstname, NULLIF(u.middlename, ''), u.lastname) AS referee_name
    FROM `matches` m
    INNER JOIN tournament t ON t.tournamentid = m.tournamentid
    INNER JOIN users u ON u.userid = m.refereeid
    " . ($where ? 'WHERE ' . implode(' AND ', $where) : '') . "
    ORDER BY m.startdatetime DESC, m.matchid DESC
";

$matchesStmt = $pdo->prepare($matchesSql);
$matchesStmt->execute($params);
$matches = $matchesStmt->fetchAll(PDO::FETCH_ASSOC);

$teamStmt = $pdo->prepare("
    SELECT tm.teamname
    FROM matchteam mt
    INNER JOIN team tm ON tm.teamid = mt.teamid
    WHERE mt.matchid = :matchid
    ORDER BY mt.matchteamid ASC
");

$highlightMatchId = isset($_SESSION['highlight_matchid']) ? (int) $_SESSION['highlight_matchid'] : 0;
$highlightMatchAction = $_SESSION['highlight_match_action'] ?? '';
unset($_SESSION['highlight_matchid'], $_SESSION['highlight_match_action']);
?>

<div class="referee-container">
    <div class="referee-header">
        <div>
            <h1>Match Management</h1>
            <p class="referee-subtitle">Overview of all matches for admin control and scheduling.</p>
        </div>

        <a href="index.php?page=general/match_create" class="btn-create">Create New Match</a>
    </div>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert-box <?php echo (($_SESSION['message_type'] ?? '') === 'success') ? 'success' : ''; ?>">
            <?php echo htmlspecialchars($_SESSION['message'], ENT_QUOTES, 'UTF-8'); ?>
        </div>
        <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
    <?php endif; ?>

    <form class="crud-filters" method="get" action="index.php">
        <input type="hidden" name="page" value="general/match_overview">

        <div class="crud-filter-grid">
            <div class="field-group">
                <label for="match-filter-tournament">Tournament</label>
                <select id="match-filter-tournament" name="tournamentid">
                    <option value="">All tournaments</option>
                    <?php foreach ($tournaments as $tournament): ?>
                        <option value="<?php echo (int) $tournament['tournamentid']; ?>" <?php echo $selectedTournamentId === (int) $tournament['tournamentid'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($tournament['tournamentname'], ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field-group">
                <label for="match-filter-status">Status</label>
                <select id="match-filter-status" name="status">
                    <option value="">All statuses</option>
                    <?php foreach (['Gepland', 'Bezig', 'Afgelopen'] as $status): ?>
                        <option value="<?php echo $status; ?>" <?php echo $selectedStatus === $status ? 'selected' : ''; ?>>
                            <?php echo $status; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field-group">
                <label for="match-filter-date">Match Date</label>
                <input id="match-filter-date" type="date" name="matchdate" value="<?php echo htmlspecialchars($selectedDate, ENT_QUOTES, 'UTF-8'); ?>">
            </div>
        </div>

        <div class="crud-filter-actions">
            <button class="btn-submit" type="submit">Apply Filters</button>
            <a class="back-link filter-reset-link" href="index.php?page=general/match_overview">Reset</a>
        </div>
    </form>

    <div class="referee-table-wrap">
        <table class="referee-table">
            <thead>
                <tr>
                    <th>Match Name</th>
                    <th>Team 1</th>
                    <th>Team 2</th>
                    <th>Tournament</th>
                    <th>Date &amp; Time</th>
                    <th>Referee</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($matches): ?>
                <?php foreach ($matches as $match): ?>
                    <?php
                    $teamStmt->execute(['matchid' => (int) $match['matchid']]);
                    $teamNames = $teamStmt->fetchAll(PDO::FETCH_COLUMN);
                    $teamOne = $teamNames[0] ?? '-';
                    $teamTwo = $teamNames[1] ?? '-';
                    $status = (string) ($match['status'] ?? '');

                    $rowClass = '';
                    if ($highlightMatchId === (int) $match['matchid']) {
                        $rowClass = 'team-row-highlight ' . ($highlightMatchAction === 'created' ? 'team-row-created' : 'team-row-updated');
                    }
                    ?>
                    <tr class="<?php echo htmlspecialchars($rowClass, ENT_QUOTES, 'UTF-8'); ?>">
                        <td><?php echo htmlspecialchars($match['match_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($teamOne, ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($teamTwo, ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($match['tournamentname'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars(date('d-m-Y H:i', strtotime($match['startdatetime'])) . ' - ' . date('d-m-Y H:i', strtotime($match['enddatetime'])), ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($match['referee_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><span class="status-badge status-badge-<?php echo strtolower($status); ?>"><?php echo $status; ?></span></td>
                        <td class="referee-actions">
                            <a class="btn-edit" href="index.php?page=general/match_edit&matchid=<?php echo (int) $match['matchid']; ?>">Edit</a>
                            <a class="btn-delete" href="php/match_delete.php?matchid=<?php echo (int) $match['matchid']; ?>" onclick="return confirm('Delete this match?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="referee-empty">No matches found.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
