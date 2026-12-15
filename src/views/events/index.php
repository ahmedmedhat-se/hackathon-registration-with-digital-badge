<?php $pageTitle = 'Events'; require __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-end mb-4">
    <div>
        <h1 class="h3 mb-1">Hackathons</h1>
        <p class="text-muted mb-0">Browse upcoming events and register to compete.</p>
    </div>
</div>

<?php if (empty($events)): ?>
    <div class="empty-state">No events scheduled yet.</div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($events as $event): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card event-card h-100">
                    <div class="card-body d-flex flex-column">
                        <div class="event-date"><?= htmlspecialchars(date('M j, Y', strtotime($event['event_date']))) ?></div>
                        <h2 class="h5 mt-2"><?= htmlspecialchars($event['title']) ?></h2>
                        <p class="text-muted small flex-grow-1"><?= htmlspecialchars($event['description']) ?></p>
                        <div class="text-muted small mb-3"><?= htmlspecialchars($event['location']) ?></div>
                        <a href="/events/<?= (int) $event['id'] ?>" class="btn btn-outline-dark btn-sm">View details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>