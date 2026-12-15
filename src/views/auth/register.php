<?php $pageTitle = 'Register'; require __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card form-card">
            <div class="card-body p-4">
                <h1 class="h4 mb-1">Create account</h1>
                <p class="text-muted small mb-4">Register to join hackathons and receive digital badges.</p>
                <form method="post" action="/register" novalidate>
                    <?= Csrf::field() ?>
                    <div class="mb-3">
                        <label class="form-label" for="name">Full name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label" for="password">Password</label>
                            <input type="password" class="form-control" id="password" name="password"
                                   minlength="6" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="password_confirmation">Confirm password</label>
                            <input type="password" class="form-control" id="password_confirmation"
                                   name="password_confirmation" minlength="6" required>
                        </div>
                    </div>
                    <button class="btn btn-accent w-100" type="submit">Create account</button>
                </form>
                <p class="text-center small mt-3 mb-0">
                    Already registered? <a href="/login">Log in</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>