<?php $currentPage = $_GET['page'] ?? 'general/homepage'; ?>
<nav class="navbar">
    <a class="<?php echo $currentPage === 'general/homepage' ? 'active' : ''; ?>" href="index.php?page=general/homepage">Home</a>
    <?php if (isset($_SESSION['userid'])): ?>
        <a href="php/logout.php">Logout</a>
    <?php else: ?>
        <a class="<?php echo $currentPage === 'general/login' ? 'active' : ''; ?>" href="index.php?page=general/login">Login</a>
        <a class="<?php echo $currentPage === 'general/register' ? 'active' : ''; ?>" href="index.php?page=general/register">Register</a>
    <?php endif; ?>
</nav>
