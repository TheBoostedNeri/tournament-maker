<div class="auth-container card">
    <h2 class="auth-title">Login</h2>
    <p class="auth-subtitle">Sign in to manage your tournaments and teams.</p>

    <?php if (!empty($_GET['error'])): ?>
        <p class="auth-message error"><?php echo htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <?php if (!empty($_GET['success'])): ?>
        <p class="auth-message success"><?php echo htmlspecialchars($_GET['success'], ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <form action="php/login.php" method="POST" class="auth-form" autocomplete="off">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
        </div>

        <button type="submit" class="auth-btn">Login</button>
    </form>

    <p class="auth-switch">No account yet? <a href="index.php?page=general/register">Create one</a></p>
</div>
