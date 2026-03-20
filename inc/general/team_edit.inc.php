<?php
include __DIR__ . '/../../Private/Connection.php';

if (!isset($_SESSION['roleid']) || (int) $_SESSION['roleid'] !== 1) {
    echo 'Access denied';
    exit();
}

if (!isset($_GET['teamid']) || empty($_GET['teamid'])) {
    echo 'No teamid provided.';
    exit();
}

$teamid = (int) $_GET['teamid'];

$teamStmt = $pdo->prepare('SELECT teamid, teamname, sportid, playercount FROM team WHERE teamid = :teamid LIMIT 1');
$teamStmt->execute(['teamid' => $teamid]);
$team = $teamStmt->fetch(PDO::FETCH_ASSOC);

if (!$team) {
    echo 'No team found for the provided teamid.';
    exit();
}

$sportsStmt = $pdo->query('SELECT sportid, sportname, minimumplayercount FROM sport ORDER BY sportname ASC');
$sports = $sportsStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="form-container">
    <h2>Edit Team</h2>

    <form action="php/team_edit.php" method="post" class="referee-form">
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert-box">
                <?php echo htmlspecialchars($_SESSION['message'], ENT_QUOTES, 'UTF-8'); ?>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <div class="field-group">
            <label for="teamname">Team Name</label>
            <input id="teamname" type="text" name="teamname" value="<?php echo htmlspecialchars($team['teamname'], ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="field-group">
            <label for="sportid">Sport</label>
            <select id="sportid" name="sportid" required>
                <option value="">Select sport</option>
                <?php foreach ($sports as $sport): ?>
                    <option value="<?php echo (int) $sport['sportid']; ?>" data-min-playercount="<?php echo (int) ($sport['minimumplayercount'] ?? 0); ?>" <?php echo ((int) $team['sportid'] === (int) $sport['sportid']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($sport['sportname'], ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <p id="sport-minimum-hint" class="field-hint">Select a sport to see the minimum player count.</p>
        </div>

        <div class="field-group">
            <label for="playercount">Player Count</label>
            <input id="playercount" type="number" name="playercount" min="0" value="<?php echo (int) $team['playercount']; ?>" required>
        </div>

        <input type="hidden" name="teamid" value="<?php echo (int) $team['teamid']; ?>">
        <button class="btn-submit" type="submit" name="submit">Update Team</button>
    </form>

    <a class="back-link" href="index.php?page=general/team_overview">← Back to Teams</a>
</div>

<script>
    (function () {
        const sportSelect = document.getElementById('sportid');
        const hint = document.getElementById('sport-minimum-hint');

        if (!sportSelect || !hint) {
            return;
        }

        const updateHint = () => {
            const selected = sportSelect.options[sportSelect.selectedIndex];
            const min = Number(selected?.dataset?.minPlayercount || 0);

            if (!sportSelect.value) {
                hint.textContent = 'Select a sport to see the minimum player count.';
                return;
            }

            hint.textContent = 'Minimum players for this sport: ' + min;
        };

        sportSelect.addEventListener('change', updateHint);
        updateHint();
    })();
</script>
