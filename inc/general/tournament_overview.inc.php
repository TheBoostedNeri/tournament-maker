<?php
include __DIR__ . '/../../Private/Connection.php';

if (!isset($_SESSION['roleid']) || $_SESSION['roleid'] != 1) {
    echo "Access denied";
    exit();
}

// Haal actieve tournaments + sport op
$sql = "
    SELECT 
        t.tournamentid,
        t.tournamentname,
        t.startdate,
        t.enddate,
        s.sportname
    FROM tournament t
    LEFT JOIN sport s ON t.sportid = s.sportid
    WHERE t.active = :active
    ORDER BY t.tournamentid
";

$stmt = $pdo->prepare($sql);
$stmt->execute(['active' => 1]);
$tournaments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Voor elk tournament de gekoppelde teams ophalen
foreach ($tournaments as &$tournament) {
    $teamStmt = $pdo->prepare("
        SELECT tm.teamname
        FROM team tm
        INNER JOIN tournament_team tt 
            ON tm.teamid = tt.teamid
        WHERE tt.tournamentid = :tournamentid
        ORDER BY tm.teamname ASC
    ");
    $teamStmt->execute(['tournamentid' => $tournament['tournamentid']]);
    $tournament['teams'] = $teamStmt->fetchAll(PDO::FETCH_COLUMN);
}
unset($tournament); // referentie verwijderen
?>

<div class="referee-container">


    <div class="referee-header">
        <div>
            <h1>Tournament Management</h1>
            <p class="referee-subtitle">Overview of tournaments in the system.</p>
        </div>

        <a href="index.php?page=general/tournament_create" class="btn-create">Create New Tournament</a>
    </div>

    <?php
    if (isset($_SESSION['message'])) {
        ?>
        <div class="alert">
            <?php echo $_SESSION['message']; ?>
        </div>
        <?php
        unset($_SESSION['message']);
    }
    ?>

    <div class="referee-table-wrap">
        <table class="referee-table">
            <thead>
            <tr>
                <th>Tournament Name</th>
                <th>Sport</th>
                <th>Teams</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if(!empty($tournaments)) { ?>
                <?php foreach($tournaments as $tournament) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($tournament['tournamentname']); ?></td>
                        <td><?php echo htmlspecialchars($tournament['sportname'] ?? 'Unknown'); ?></td>
                        <td>
                            <details>
                                <summary>View Teams</summary>
                                <ul class="teams">
                                    <?php if(!empty($tournament['teams'])) {
                                        foreach($tournament['teams'] as $team) {
                                            echo '<li>' . htmlspecialchars($team) . '</li>';
                                        }
                                    } else {
                                        echo '<li>No teams linked</li>';
                                    } ?>
                                </ul>
                            </details>
                        </td>
                        <td><?php echo htmlspecialchars($tournament['startdate']); ?></td>
                        <td><?php echo htmlspecialchars($tournament['enddate']); ?></td>
                        <td>
                            <a class="btn-edit"
                               href="index.php?page=general/tournament_edit&tournamentid=<?php echo $tournament['tournamentid']; ?>">
                                Edit
                            </a>
                            <a class="btn-delete"
                               href="php/tournament_delete.php?tournamentid=<?php echo $tournament['tournamentid']; ?>"
                               onclick="return confirm('Delete this tournament?')">
                                Delete
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="6" class="referee-empty">No tournaments found.</td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

</div>