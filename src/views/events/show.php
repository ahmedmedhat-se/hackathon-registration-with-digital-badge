<?php
$event = isset($event) ? $event : null;

if (!$event) {
    http_response_code(404);
    echo 'Event not found';
    return;
}

$userRegistered = isset($userRegistered) ? $userRegistered : false;
$isFull = isset($isFull) ? $isFull : false;
$pageTitle = $event['title'];

require __DIR__ . '/../layouts/header.php';
?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card form-card">
            <div class="card-body p-4">
                <div class="event-date mb-2"><?= htmlspecialchars(date('M j, Y', strtotime($event['event_date']))) ?></div>
                <h1 class="h3"><?= htmlspecialchars($event['title']) ?></h1>
                <p class="text-muted"><?= htmlspecialchars($event['location']) ?></p>
                <p><?= nl2br(htmlspecialchars($event['description'])) ?></p>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card form-card">
            <div class="card-body p-4">
                <h2 class="h6 text-uppercase text-muted mb-3">Registration</h2>
                <?php if ($isFull): ?>
                    <p class="text-danger small mb-0">This event is full.</p>
                <?php elseif (!Auth::check()): ?>
                    <p class="small text-muted">Log in to register for this event.</p>
                    <a href="/login" class="btn btn-accent w-100">Log in</a>
                <?php elseif ($userRegistered): ?>
                    <p class="text-success small mb-0">You are already registered.</p>
                <?php else: ?>
                    <form method="post" action="/events/<?= (int) $event['id'] ?>/register">
                        <?= Csrf::field() ?>
                        <button class="btn btn-accent w-100" type="submit">Register</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>