<div class="auth-container card">
    <h2 class="auth-title">Register</h2>
    <p class="auth-subtitle">Create your account to start organizing tournaments.</p>

    <?php if (!empty($_GET['error'])): ?>
        <p class="auth-message error"><?php echo htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <?php if (!empty($_GET['success'])): ?>
        <p class="auth-message success"><?php echo htmlspecialchars($_GET['success'], ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <form action="php/register.php" method="POST" class="auth-form" autocomplete="off">
        <div class="form-row two-col">
            <div class="form-group">
                <label for="firstname">First name</label>
                <input type="text" name="firstname" id="firstname" required>
            </div>

            <div class="form-group">
                <label for="middlename">Middle name (optional)</label>
                <input type="text" name="middlename" id="middlename">
            </div>
        </div>

        <div class="form-group">
            <label for="lastname">Last name</label>
            <input type="text" name="lastname" id="lastname" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" minlength="8" required>
        </div>

        <div class="form-group">
            <label for="password_confirm">Confirm password</label>
            <input type="password" name="password_confirm" id="password_confirm" minlength="8" required>
        </div>

        <button type="submit" class="auth-btn">Create account</button>
    </form>

    <p class="auth-switch">Already have an account? <a href="index.php?page=general/login">Sign in</a></p>
</div>
