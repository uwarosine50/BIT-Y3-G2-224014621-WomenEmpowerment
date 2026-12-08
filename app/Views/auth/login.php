<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="auth-section">

    <div class="auth-card">

        <div class="auth-icon">👩‍🎓</div>

        <h1>Welcome Back!</h1>

        <p class="auth-subtitle">
            Access your learning account.
        </p>

        <form method="POST" action="index.php?page=login">

            <input type="hidden" name="csrf_token"
                   value="<?= e(csrf_token()) ?>">

            <div class="form-group">
                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required>
            </div>

            <button type="submit" class="auth-btn">
                Login
            </button>

        </form>

        <p class="auth-footer">
            Don't have an account?
            <a href="index.php?page=register">Register</a>
        </p>

    </div>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>