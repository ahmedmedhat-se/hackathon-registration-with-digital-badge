<?php
$pageTitle = 'Verify Badge';
$badge = $badge ?? null;
require __DIR__ . '/../layouts/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card form-card">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Badge Verification</h1>
                <?php if ($badge): ?>
                    <div class="verify-valid mb-3">Verified</div>
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Participant</dt>
                        <dd class="col-sm-8"><?= htmlspecialchars($badge['user_name']) ?></dd>
                        <dt class="col-sm-4">Event</dt>
                        <dd class="col-sm-8"><?= htmlspecialchars($badge['event_title']) ?></dd>
                        <dt class="col-sm-4">Date</dt>
                        <dd class="col-sm-8"><?= htmlspecialchars(date('M j, Y', strtotime($badge['event_date']))) ?></dd>
                        <dt class="col-sm-4">Badge code</dt>
                        <dd class="col-sm-8"><code><?= htmlspecialchars($badge['badge_code']) ?></code></dd>
                    </dl>
                <?php else: ?>
                    <div class="verify-invalid">No badge found for this code.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>