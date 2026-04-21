<?php
include __DIR__ . '/../../Private/Connection.php';

if (!isset($_SESSION['roleid']) || (int) $_SESSION['roleid'] !== 1) {
    echo 'Access denied';
    exit();
}

if (!isset($_GET['matchid']) || empty($_GET['matchid'])) {
    echo 'No matchid provided.';
    exit();
}

$matchid = (int) $_GET['matchid'];

$matchStmt = $pdo->prepare("
    SELECT
        matchid,
        tournamentid,
        refereeid,
        startdatetime,
        enddatetime,
        status,
        match_name
    FROM `matches`
    WHERE matchid = :matchid
    LIMIT 1
");
$matchStmt->execute(['matchid' => $matchid]);
$match = $matchStmt->fetch(PDO::FETCH_ASSOC);

if (!$match) {
    echo 'No match found for the provided matchid.';
    exit();
}

$linkedTeamsStmt = $pdo->prepare("
    SELECT teamid
    FROM matchteam
    WHERE matchid = :matchid
    ORDER BY matchteamid ASC
");
$linkedTeamsStmt->execute(['matchid' => $matchid]);
$linkedTeams = array_map('intval', $linkedTeamsStmt->fetchAll(PDO::FETCH_COLUMN));

$tournaments = $pdo->query("
    SELECT tournamentid, tournamentname
    FROM tournament
    WHERE active = 1
    ORDER BY tournamentname ASC
")->fetchAll(PDO::FETCH_ASSOC);

$referees = $pdo->query("
    SELECT userid, firstname, middlename, lastname
    FROM users
    WHERE roleid = 2 AND active = 1
    ORDER BY firstname ASC, lastname ASC
")->fetchAll(PDO::FETCH_ASSOC);

$teams = $pdo->query("
    SELECT
        tt.tournamentid,
        tm.teamid,
        tm.teamname
    FROM tournament_team tt
    INNER JOIN team tm ON tm.teamid = tt.teamid
    ORDER BY tt.tournamentid ASC, tm.teamname ASC
")->fetchAll(PDO::FETCH_ASSOC);

$teamsByTournament = [];
foreach ($teams as $team) {
    $teamsByTournament[(string) $team['tournamentid']][] = [
        'teamid' => (int) $team['teamid'],
        'teamname' => $team['teamname'],
    ];
}

$teamOneId = $linkedTeams[0] ?? 0;
$teamTwoId = $linkedTeams[1] ?? 0;
?>

<div class="form-container">
    <h2>Edit Match</h2>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert-box <?php echo (($_SESSION['message_type'] ?? '') === 'success') ? 'success' : ''; ?>">
            <?php echo htmlspecialchars($_SESSION['message'], ENT_QUOTES, 'UTF-8'); ?>
        </div>
        <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
    <?php endif; ?>

    <form action="php/match_edit.php" method="post" class="referee-form" id="matchEditForm">
        <div class="field-group">
            <label for="match_name">Match Name</label>
            <input id="match_name" type="text" name="match_name" value="<?php echo htmlspecialchars($match['match_name'], ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="field-group">
            <label for="tournamentid">Tournament</label>
            <select id="tournamentid" name="tournamentid" required>
                <option value="">Select tournament</option>
                <?php foreach ($tournaments as $tournament): ?>
                    <option value="<?php echo (int) $tournament['tournamentid']; ?>" <?php echo (int) $match['tournamentid'] === (int) $tournament['tournamentid'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($tournament['tournamentname'], ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="field-group">
            <label for="team1id">Team 1</label>
            <select id="team1id" name="team1id" required>
                <option value="">Select tournament first</option>
            </select>
        </div>

        <div class="field-group">
            <label for="team2id">Team 2</label>
            <select id="team2id" name="team2id" required>
                <option value="">Select tournament first</option>
            </select>
            <p class="field-hint">Teams are limited to the selected tournament.</p>
        </div>

        <div class="field-group">
            <label for="refereeid">Referee</label>
            <select id="refereeid" name="refereeid" required>
                <option value="">Select referee</option>
                <?php foreach ($referees as $referee): ?>
                    <option value="<?php echo (int) $referee['userid']; ?>" <?php echo (int) $match['refereeid'] === (int) $referee['userid'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars(trim($referee['firstname'] . ' ' . ($referee['middlename'] ?? '') . ' ' . $referee['lastname']), ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="field-group">
            <label for="startdatetime">Start Date &amp; Time</label>
            <input id="startdatetime" type="datetime-local" name="startdatetime" value="<?php echo htmlspecialchars(date('Y-m-d\TH:i', strtotime($match['startdatetime'])), ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="field-group">
            <label for="enddatetime">End Date &amp; Time</label>
            <input id="enddatetime" type="datetime-local" name="enddatetime" value="<?php echo htmlspecialchars(date('Y-m-d\TH:i', strtotime($match['enddatetime'])), ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="field-group">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <?php foreach (['Gepland', 'Bezig', 'Afgelopen'] as $statusOption): ?>
                    <option value="<?php echo $statusOption; ?>" <?php echo (($match['status'] ?? '') === $statusOption) ? 'selected' : ''; ?>>
                        <?php echo $statusOption; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <input type="hidden" name="matchid" value="<?php echo (int) $match['matchid']; ?>">
        <button class="btn-submit" type="submit">Update Match</button>
    </form>

    <a class="back-link" href="index.php?page=general/match_overview">← Back to Matches</a>
</div>

<script>
    (function () {
        const teamsByTournament = <?php echo json_encode($teamsByTournament, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
        const tournamentSelect = document.getElementById('tournamentid');
        const teamOneSelect = document.getElementById('team1id');
        const teamTwoSelect = document.getElementById('team2id');
        const startInput = document.getElementById('startdatetime');
        const endInput = document.getElementById('enddatetime');
        const initialTeamOne = <?php echo (int) $teamOneId; ?>;
        const initialTeamTwo = <?php echo (int) $teamTwoId; ?>;

        const renderOptions = (select, selectedValue, excludedValue) => {
            const teams = teamsByTournament[tournamentSelect.value] || [];
            select.innerHTML = '';

            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = tournamentSelect.value ? 'Select team' : 'Select tournament first';
            select.appendChild(placeholder);

            teams.forEach((team) => {
                if (excludedValue && String(team.teamid) === String(excludedValue)) {
                    return;
                }

                const option = document.createElement('option');
                option.value = String(team.teamid);
                option.textContent = team.teamname;
                option.selected = String(team.teamid) === String(selectedValue);
                select.appendChild(option);
            });
        };

        const syncTeamOptions = (useInitialValues = false) => {
            const teamOneValue = useInitialValues ? initialTeamOne : teamOneSelect.value;
            const teamTwoValue = useInitialValues ? initialTeamTwo : teamTwoSelect.value;
            renderOptions(teamOneSelect, teamOneValue, teamTwoValue);
            renderOptions(teamTwoSelect, teamTwoValue, teamOneValue);
        };

        tournamentSelect.addEventListener('change', () => syncTeamOptions(false));
        teamOneSelect.addEventListener('change', () => syncTeamOptions(false));
        teamTwoSelect.addEventListener('change', () => syncTeamOptions(false));
        startInput.addEventListener('change', () => {
            endInput.min = startInput.value;
            if (endInput.value && endInput.value < startInput.value) {
                endInput.value = startInput.value;
            }
        });
        syncTeamOptions(true);
    })();
</script>
