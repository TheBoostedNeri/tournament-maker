<?php
include __DIR__ . '/../../Private/Connection.php';

if (!isset($_SESSION['roleid']) || (int) $_SESSION['roleid'] !== 1) {
    echo 'Access denied';
    exit();
}

$sql = '
    SELECT
        t.teamid,
        t.teamname,
        t.playercount,
        s.sportname
    FROM team t
    LEFT JOIN sport s ON s.sportid = t.sportid
    ORDER BY t.teamname ASC
';

$stmt = $pdo->query($sql);
$teams = $stmt->fetchAll(PDO::FETCH_ASSOC);

$highlightTeamId = isset($_SESSION['highlight_teamid']) ? (int) $_SESSION['highlight_teamid'] : 0;
$highlightTeamAction = $_SESSION['highlight_team_action'] ?? '';
unset($_SESSION['highlight_teamid'], $_SESSION['highlight_team_action']);
?>

<div class="referee-container">
    <div class="referee-header">
        <div>
            <h1>Team Management</h1>
            <p class="referee-subtitle">Overview of all teams for admin management.</p>
        </div>

        <a href="index.php?page=general/team_create" class="btn-create">Create New Team</a>
    </div>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert-box">
            <?php echo htmlspecialchars($_SESSION['message'], ENT_QUOTES, 'UTF-8'); ?>
        </div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <div class="referee-table-wrap">
        <table class="referee-table">
            <thead>
                <tr>
                    <th>Team Name</th>
                    <th>Sport</th>
                    <th>Player Count</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($teams)): ?>
                <?php foreach ($teams as $team): ?>
                    <?php
                    $teamId = (int) ($team['teamid'] ?? 0);
                    $isHighlighted = $highlightTeamId > 0 && $teamId === $highlightTeamId;
                    $rowClass = $isHighlighted
                        ? 'team-row-highlight ' . ($highlightTeamAction === 'created' ? 'team-row-created' : 'team-row-updated')
                        : '';
                    ?>
                    <tr class="<?php echo htmlspecialchars($rowClass, ENT_QUOTES, 'UTF-8'); ?>">
                        <td><?php echo htmlspecialchars($team['teamname'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($team['sportname'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo (int) ($team['playercount'] ?? 0); ?></td>
                        <td class="referee-actions">
                            <a class="btn-edit" href="index.php?page=general/team_edit&teamid=<?php echo (int) $team['teamid']; ?>">Edit</a>

                            <a class="btn-delete"
                               href="php/team_delete.php?teamid=<?php echo (int) $team['teamid']; ?>"
                               onclick="return confirm('Delete this team?')">
                                Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="referee-empty">No teams found.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
