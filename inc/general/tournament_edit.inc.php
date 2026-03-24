<?php
include __DIR__ . '/../../Private/Connection.php';

// Check if tournamentid exists
if (isset($_GET['tournamentid']) && !empty($_GET['tournamentid'])) {
    $tournamentid = (int) $_GET['tournamentid'];

    // Get tournament + sport name
    $stmt = $pdo->prepare("
        SELECT 
            t.tournamentid, 
            t.tournamentname, 
            t.sportid, 
            s.sportname,
            t.startdate, 
            t.enddate
        FROM tournament t
        LEFT JOIN sport s ON t.sportid = s.sportid
        WHERE t.tournamentid = :tournamentid
    ");
    $stmt->execute(['tournamentid' => $tournamentid]);
    $tournament = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$tournament) {
        echo "No tournament found for the provided ID.";
        exit;
    }

    // Get teams for same sport
    $teamsStmt = $pdo->prepare("
        SELECT teamid, teamname 
        FROM team 
        WHERE sportid = :sportid
        ORDER BY teamname ASC
    ");
    $teamsStmt->execute(['sportid' => $tournament['sportid']]);
    $allTeams = $teamsStmt->fetchAll(PDO::FETCH_ASSOC);

    // Get linked teams
    $linkedStmt = $pdo->prepare("
        SELECT teamid 
        FROM tournament_team 
        WHERE tournamentid = :tournamentid
    ");
    $linkedStmt->execute(['tournamentid' => $tournamentid]);
    $linkedTeams = $linkedStmt->fetchAll(PDO::FETCH_COLUMN);

} else {
    echo "No tournament ID provided.";
    exit;
}
?>

<title>Edit Tournament</title>

<div class="form-container">

    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert-box">
            <?php echo $_SESSION['message']; ?>
        </div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <h2>Edit Tournament</h2>

    <form action="PHP/tournament_edit.php" method="post">

        <!-- Tournament Name -->
        <label>Tournament Name</label>
        <input type="text" name="tournamentname"
               value="<?php echo htmlspecialchars($tournament['tournamentname']); ?>" required>

        <!-- Sport (not editable) -->
        <label>Sport</label>
        <input type="text"
               value="<?php echo htmlspecialchars($tournament['sportname'] ?? 'Unknown'); ?>"
               disabled>

        <!-- Hidden sportid -->
        <input type="hidden" name="sportid"
               value="<?php echo $tournament['sportid']; ?>">

        <!-- Teams -->
        <label>Teams</label>
        <div class="checkbox-group">
            <?php if (!empty($allTeams)) { ?>
                <?php foreach ($allTeams as $team): ?>
                    <label>
                        <input type="checkbox" name="teamid[]"
                               value="<?php echo $team['teamid']; ?>"
                            <?php echo in_array($team['teamid'], $linkedTeams) ? 'checked' : ''; ?>>
                        <?php echo htmlspecialchars($team['teamname']); ?>
                    </label>
                <?php endforeach; ?>
            <?php } else { ?>
                <p>No teams available for this sport.</p>
            <?php } ?>
        </div>

        <!-- Dates -->
        <label>Start Date</label>
        <input type="date" name="startdate"
               min="<?php echo date('Y-m-d'); ?>"
               value="<?php echo $tournament['startdate']; ?>" required>

        <label>End Date</label>
        <input type="date" name="enddate"
               min="<?php echo date('Y-m-d'); ?>"
               value="<?php echo $tournament['enddate']; ?>" required>

        <!-- Hidden tournament id -->
        <input type="hidden" name="tournamentid"
               value="<?php echo $tournament['tournamentid']; ?>">

        <button type="submit" name="submit">Update Tournament</button>

    </form>

    <a class="back-link" href="index.php?page=general/tournament_overview">
        ← Back to Tournaments
    </a>

</div>