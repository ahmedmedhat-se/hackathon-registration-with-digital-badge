<?php $pageTitle = 'Admin'; require __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Admin Dashboard</h1>
        <p class="text-muted mb-0">Manage events and approve registrations.</p>
    </div>
    <a href="/admin/events/create" class="btn btn-accent">New event</a>
</div>

<div class="row g-4 mb-5">
    <?php foreach ($events as $event): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card event-card h-100">
                <div class="card-body">
                    <div class="event-date"><?= htmlspecialchars(date('M j, Y', strtotime($event['event_date']))) ?></div>
                    <h2 class="h6 mt-2"><?= htmlspecialchars($event['title']) ?></h2>
                    <div class="d-flex gap-2 mt-3">
                        <a href="/admin/events/<?= (int) $event['id'] ?>/edit"
                           class="btn btn-sm btn-outline-dark">Edit</a>
                        <form method="post" action="/admin/events/<?= (int) $event['id'] ?>/delete"
                              onsubmit="return confirm('Delete this event?');">
                            <?= Csrf::field() ?>
                            <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<h2 class="h5 mb-3">Registrations</h2>

<div class="table-responsive">
    <table class="table align-middle">
        <thead>
            <tr>
                <th>Participant</th>
                <th>Email</th>
                <th>Event</th>
                <th>Status</th>
                <th class="text-end">Action</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($registrations as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r['user_name']) ?></td>
                <td class="text-muted"><?= htmlspecialchars($r['user_email']) ?></td>
                <td><?= htmlspecialchars($r['event_title']) ?></td>
                <td><span class="badge-status status-<?= htmlspecialchars($r['status']) ?>">
                    <?= ucfirst(htmlspecialchars($r['status'])) ?></span></td>
                <td class="text-end">
                    <?php if ($r['status'] === 'pending'): ?>
                        <form method="post" action="/admin/registrations/<?= (int) $r['id'] ?>/approve"
                              class="d-inline">
                            <?= Csrf::field() ?>
                            <button class="btn btn-sm btn-success" type="submit">Approve</button>
                        </form>
                        <form method="post" action="/admin/registrations/<?= (int) $r['id'] ?>/reject"
                              class="d-inline">
                            <?= Csrf::field() ?>
                            <button class="btn btn-sm btn-outline-danger" type="submit">Reject</button>
                        </form>
                    <?php else: ?>
                        <span class="text-muted small">—</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>