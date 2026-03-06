<?php $currentPage = $_GET['page'] ?? 'general/homepage'; ?>
<nav class="navbar">
    <a class="<?php echo $currentPage === 'general/homepage' ? 'active' : ''; ?>" href="index.php?page=general/homepage">Home</a>
    <?php if (isset($_SESSION['userid'])): ?>
    <a class="<?php echo $currentPage === 'tournaments/create' ? 'active' : ''; ?>" href="index.php?page=tournaments/create">Create Tournament</a>
    <a class="<?php echo $currentPage === 'tournaments/view' ? 'active' : ''; ?>" href="index.php?page=tournaments/view">View Tournaments</a>
    <a class="<?php echo $currentPage === 'tournaments/myteams' ? 'active' : ''; ?>" href="index.php?page=tournaments/myteams">My Teams</a>
    <a class="<?php echo $currentPage === 'tournaments/myreferees' ? 'active' : ''; ?>" href="index.php?page=admin/refree">Referees</a>
    <a class="<?php echo $currentPage === 'tournaments/sports' ? 'active' : ''; ?>" href="index.php?page=admin/sports">View Sports</a>
        <a href="php/logout.php">Logout</a>
    <?php else: ?>
        <a class="<?php echo $currentPage === 'general/login' ? 'active' : ''; ?>" href="index.php?page=general/login">Login</a>
    <?php endif; ?>
</nav>
