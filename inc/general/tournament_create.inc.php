<?php
include __DIR__ . '/../../Private/Connection.php';

// Haal alle sporten op
$sports = $pdo->query("SELECT sportid, sportname FROM sport")->fetchAll(PDO::FETCH_ASSOC);

// Haal alle teams op
$teams = $pdo->query("SELECT teamid, teamname, sportid FROM team")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="form-container">

    <h2>Create Tournament</h2>

    <?php
    if (isset($_SESSION['message'])) {
        echo "<div class='alert-box'>{$_SESSION['message']}</div>";
        unset($_SESSION['message']);
    }
    ?>

    <form id="tournamentForm" action="php/tournament_create.php" method="post">

        <!-- Tournament Name -->
        <label>Tournament Name</label>
        <input type="text" name="tournamentname" required>

        <!-- Sport -->
        <label>Sport</label>
        <select name="sportid" id="sportSelect" required>
            <option value="">Select sport</option>
            <?php foreach($sports as $sport): ?>
                <option value="<?= $sport['sportid'] ?>"><?= htmlspecialchars($sport['sportname']) ?></option>
            <?php endforeach; ?>
        </select>

        <!-- Teams (checkboxes) -->
        <label>Teams</label>
        <div id="teamCheckboxes" class="checkbox-group">
            <p>Select a sport first</p>
        </div>

        <!-- Start & End Date -->
        <label>Start Date</label>
        <input type="date" name="startdate" value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>" required>

        <label>End Date</label>
        <input type="date" name="enddate" value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>" required>

        <button type="submit" name="submit">Create Tournament</button>

    </form>

    <a class="back-link" href="index.php?page=general/tournament_overview">
        ← Back to Tournaments
    </a>

</div>

<script>
    const sportSelect = document.getElementById('sportSelect');
    const teamContainer = document.getElementById('teamCheckboxes');
    const teams = <?= json_encode($teams) ?>;
    const form = document.getElementById('tournamentForm');

    // Update checkboxes wanneer sport wordt gekozen
    sportSelect.addEventListener('change', function() {
        const sportid = this.value;
        teamContainer.innerHTML = '';

        const filteredTeams = teams.filter(team => team.sportid == sportid);

        if(filteredTeams.length === 0){
            teamContainer.innerHTML = '<p>No teams available for this sport.</p>';
            return;
        }

        filteredTeams.forEach(team => {
            const label = document.createElement('label');
            label.innerHTML = `
                <input type="checkbox" name="teamid[]" value="${team.teamid}">
                ${team.teamname}
            `;
            teamContainer.appendChild(label);
        });
    });

    // Validatie: minimaal 1 team geselecteerd
    form.addEventListener('submit', function(e) {
        const checked = form.querySelectorAll('input[name="teamid[]"]:checked');
        if(checked.length === 0){
            e.preventDefault();
            alert('Please select at least one team.');
        }
    });

    // Start & End date logica
    const startDate = form.querySelector('input[name="startdate"]');
    const endDate = form.querySelector('input[name="enddate"]');

    startDate.addEventListener('change', function() {
        endDate.min = this.value;
        if(endDate.value < this.value){
            endDate.value = this.value;
        }
    });
</script>