<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="auth-section">

    <div class="auth-card">

        <h1>Create Account</h1>

        <p>Join Women Empowerment Courses today.</p>

        <form action="index.php?page=register"
              method="POST"
              class="auth-form">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e(csrf_token()) ?>">

            <label for="full_name">Full Name</label>
            <input type="text"
                   id="full_name"
                   name="full_name"
                   placeholder="Enter your full name"
                   required>

            <label for="email">Email Address</label>
            <input type="email"
                   id="email"
                   name="email"
                   placeholder="Enter your email"
                   required>

            <label for="password">Password</label>
            <input type="password"
                   id="password"
                   name="password"
                   placeholder="Create a password"
                   required>

            <button type="submit" class="auth-btn">
                Register
            </button>

        </form>

        <div class="auth-footer">
            Already have an account?
            <a href="index.php?page=login">Login</a>
        </div>

    </div>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>