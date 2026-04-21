<?php $currentPage = $_GET['page'] ?? 'general/homepage'; ?>
<div class="navbar-shell">
    <div class="navbar-progressive-blur" aria-hidden="true">
        <div class="blur-layer"></div>
        <div class="blur-layer"></div>
        <div class="blur-layer"></div>
        <div class="blur-layer"></div>
        <div class="blur-layer"></div>
    </div>

    <nav class="navbar">
        <a class="<?php echo $currentPage === 'general/homepage' ? 'active' : ''; ?>" href="index.php?page=general/homepage">Home</a>
        <?php if (isset($_SESSION['userid'])): ?>
            <?php $roleId = $_SESSION['roleid'] ?? 0; ?>
            <?php // roleId: 1 = admin, 2 = referee ?>
            <?php if ($roleId == 1): ?>
                <a class="<?php echo $currentPage === 'general/referee_overview' ? 'active' : ''; ?>" href="index.php?page=general/referee_overview">Referees</a>
                <a class="<?php echo $currentPage === 'general/sport_overview' ? 'active' : ''; ?>" href="index.php?page=general/sport_overview">Sports</a>
                <a class="<?php echo $currentPage === 'general/tournamentoverview' ? 'active' : ''; ?>" href="index.php?page=general/tournamentoverview">Tournaments</a>
                <a class="<?php echo $currentPage === 'tournaments/myteams' ? 'active' : ''; ?>" href="index.php?page=tournaments/myteams">Teams</a>
                <a class="<?php echo $currentPage === 'general/matchoverview' ? 'active' : ''; ?>" href="index.php?page=general/matchoverview">Matches</a>


            <?php elseif ($roleId == 2): ?>
                <a class="<?php echo $currentPage === 'tournaments/elimination' ? 'active' : ''; ?>" href="index.php?page=tournaments/elimination">Elimination System</a>

            <?php else: ?>
                <a class="<?php echo $currentPage === 'tournaments/create' ? 'active' : ''; ?>" href="index.php?page=tournaments/create">Create Tournament</a>
                <a class="<?php echo $currentPage === 'tournaments/view' ? 'active' : ''; ?>" href="index.php?page=tournaments/view">View Tournaments</a>
                <a class="<?php echo $currentPage === 'tournaments/myteams' ? 'active' : ''; ?>" href="index.php?page=tournaments/myteams">My Teams</a>
            <?php endif; ?>

            <a href="php/logout.php">Logout</a>
        <?php else: ?>
            <a class="<?php echo $currentPage === 'general/login' ? 'active' : ''; ?>" href="index.php?page=general/login">Login</a>
            <a class="<?php echo $currentPage === 'tournaments/view' ? 'active' : ''; ?>" href="#">Tournaments</a>
            <a class="<?php echo $currentPage === 'tournaments/myteams' ? 'active' : ''; ?>" href="#">Teams</a>
            <a class="<?php echo $currentPage === 'general/matches' ? 'active' : ''; ?>" href="#">Matches</a>
        <?php endif; ?>
    </nav>
</div>