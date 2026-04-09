<?php

include __DIR__ . '/../../Private/Connection.php';

if($_SESSION['roleid'] != 1){
    echo "Access denied";
    exit();
}
//query for retrieving all sports from database and to which teams, tournaments it is connected to
$query = "
SELECT 
    s.sportid,
    s.sportname,
    s.minimumplayercount,
    (SELECT COUNT(*) FROM team t WHERE t.sportid = s.sportid) AS team_count,
    (SELECT COUNT(*) FROM tournament tr WHERE tr.sportid = s.sportid) AS tournament_count
FROM sport s;
";

$stmt = $pdo->query($query);
$sports = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Sports Management</title>
</head>

<body>

<div class="sport-page">
    <div class="sport-container">
        <h1>Sports Management</h1>
        <?php if(isset($_SESSION['message'])): ?>
            <div class="<?= $_SESSION['message_type'] ?>">
                <?= $_SESSION['message'] ?>
            </div>

            <?php
            // this clears session after showing message
            unset($_SESSION['message']);
            unset($_SESSION['message_type']);
            ?>
        <?php endif; ?>
        <form method="POST" action="/tournament-maker/php/sport_add.php" class="add-form">
            <input type="text" name="sportname" placeholder="Sport name" required>
            <input type="number" name="minplayers" placeholder="Minimum players" required>
            <button type="submit" class="add">Add</button>
        </form>

        <div class="table-container">
            <table>

                <tr>
                    <th>Sport</th>
                    <th>Min Players</th>
                    <th>Teams</th>
                    <th>Tournaments</th>
                    <th>Actions</th>
                </tr>
                <!--show all sports in table from database-->
                <?php foreach($sports as $row): ?>
                    <tr>
                        <td>
                            <form method="POST" action="/tournament-maker/php/sport_save.php" class="inline-form">
                                <input type="hidden" name="sportid" value="<?= $row['sportid'] ?>">
                                <input type="text" name="sportname" value="<?= htmlspecialchars($row['sportname']) ?>">
                        </td>

                        <td>
                            <input type="number" name="minplayers" value="<?= $row['minimumplayercount'] ?>">
                        </td>

                        <td><?= $row['team_count'] ?></td>
                        <td><?= $row['tournament_count'] ?></td>

                        <td class="actions">
                            <button type="submit" class="edit">Save</button>
                            </form>

                            <?php if ($row['team_count'] == 0 && $row['tournament_count'] == 0): ?>
                                <button type="button" class="delete" onclick="deleteSport(<?= $row['sportid'] ?>)">Delete</button>
                            <?php else: ?>
                                <button class="delete disabled" disabled>Delete</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</div>

</body>
</html>
<script>
    function deleteSport(sportId) {
        if (!confirm("Are you sure you want to delete this sport?")) return;

        fetch('/tournament-maker/php/sport_delete.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `sportid=${sportId}`
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert("Delete failed");
                }
            })
            .catch(err => {
                console.error(err);
                alert("Something went wrong");
            });
    }
</script>
