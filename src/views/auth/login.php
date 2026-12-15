<?php $pageTitle = 'Log in'; require __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card form-card">
            <div class="card-body p-4">
                <h1 class="h4 mb-1">Log in</h1>
                <p class="text-muted small mb-4">Access your hackathon registrations and badges.</p>
                <form method="post" action="/login" novalidate>
                    <?= Csrf::field() ?>
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                               value="<?= htmlspecialchars($_SESSION['old_email'] ?? '') ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="password">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button class="btn btn-accent w-100" type="submit">Log in</button>
                </form>
                <p class="text-center small mt-3 mb-0">
                    No account? <a href="/register">Register</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php unset($_SESSION['old_email']); require __DIR__ . '/../layouts/footer.php'; ?>