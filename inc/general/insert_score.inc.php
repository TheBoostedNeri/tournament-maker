<?php
include __DIR__ . '/../../Private/Connection.php';

/* =========================
   MATCHES + TEAMS OPHALEN
========================= */

$sql = "
SELECT 
    m.matchid,
    m.match_name,
    GROUP_CONCAT(t.teamid ORDER BY mt.matchteamid) AS team_ids,
    GROUP_CONCAT(t.teamname ORDER BY mt.matchteamid SEPARATOR '||') AS team_names
FROM `matches` m
LEFT JOIN matchteam mt ON mt.matchid = m.matchid
LEFT JOIN team t ON t.teamid = mt.teamid
GROUP BY m.matchid, m.match_name
ORDER BY m.match_name ASC
";

$stmt = $pdo->query($sql);
$matches = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    .container {
        background: #b6ffd8;
        padding: 20px;
        border-radius: 10px;
        width: min(100%, 400px);
        margin: 24px auto;
    }

    select,
    input {
        width: 100%;
        padding: 10px;
        margin-top: 10px;
        border-radius: 5px;
        border: none;
        box-sizing: border-box;
    }

    button {
        margin-top: 15px;
        padding: 10px;
        width: 100%;
        background: #2fff00;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    button:hover {
        background: #3f8b00;
    }

    .alert-box {
        margin-bottom: 16px;
        padding: 12px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.7);
    }

    .team-preview {
        margin-top: 14px;
        padding: 12px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.45);
    }

    .team-preview p {
        margin: 0 0 6px;
    }
</style>

<div class="container">

    <?php
    if (isset($_SESSION['message'])) {
        ?>
        <div class="alert-box">
            <?php echo $_SESSION['message']; ?>
        </div>
        <?php
        unset($_SESSION['message']);
    }
    ?>
    <h2>Uitslag invoeren</h2>

    <form action="php/save_score.php" method="post">


        <!-- MATCH SELECT -->
        <label for="matchid">Wedstrijd:</label>
        <select id="matchid" name="matchid" required>
            <option value="">Selecteer een wedstrijd</option>

            <?php foreach ($matches as $match): ?>

                <?php
                $teamIds = explode(',', $match['team_ids'] ?? '');
                $teamNames = explode('||', $match['team_names'] ?? '');

                $teamid1 = $teamIds[0] ?? '';
                $teamid2 = $teamIds[1] ?? '';

                $teamname1 = $teamNames[0] ?? 'Onbekend';
                $teamname2 = $teamNames[1] ?? 'Onbekend';
                ?>

                <option
                    value="<?= $match['matchid'] ?>"
                    data-teamid1="<?= $teamid1 ?>"
                    data-teamid2="<?= $teamid2 ?>"
                    data-teamname1="<?= htmlspecialchars($teamname1) ?>"
                    data-teamname2="<?= htmlspecialchars($teamname2) ?>"
                >
                    <?= htmlspecialchars($match['match_name']) ?>
                    (<?= htmlspecialchars($teamname1) ?> vs <?= htmlspecialchars($teamname2) ?>)
                </option>

            <?php endforeach; ?>

        </select>

        <!-- HIDDEN IDS -->
        <input type="hidden" name="teamid1" id="teamid1">
        <input type="hidden" name="teamid2" id="teamid2">

        <!-- TEAM DISPLAY -->
        <div class="team-preview">
            <p><strong>Team 1:</strong> <span id="teamname1-display">Kies eerst een wedstrijd</span></p>
            <p><strong>Team 2:</strong> <span id="teamname2-display">Kies eerst een wedstrijd</span></p>
        </div>

        <!-- SCORES -->
        <label for="score1">Score Team 1:</label>
        <input id="score1" type="number" name="score1" min="0" required>

        <label for="score2">Score Team 2:</label>
        <input id="score2" type="number" name="score2" min="0" required>

        <button type="submit">Opslaan</button>

    </form>
</div>

<script>
    const matchSelect = document.getElementById("matchid");

    matchSelect.addEventListener("change", function () {

        const option = this.options[this.selectedIndex];

        const team1 = option.dataset.teamname1 || "Kies eerst een wedstrijd";
        const team2 = option.dataset.teamname2 || "Kies eerst een wedstrijd";

        document.getElementById("teamname1-display").textContent = team1;
        document.getElementById("teamname2-display").textContent = team2;

        document.getElementById("teamid1").value = option.dataset.teamid1 || "";
        document.getElementById("teamid2").value = option.dataset.teamid2 || "";
    });
</script>






