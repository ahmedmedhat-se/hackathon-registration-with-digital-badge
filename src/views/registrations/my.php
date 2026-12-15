<?php $pageTitle = 'My Registrations'; require __DIR__ . '/../layouts/header.php'; ?>

<h1 class="h3 mb-4">My Registrations</h1>

<?php if (empty($registrations)): ?>
    <div class="empty-state">You have not registered for any event yet.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Badge</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($registrations as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['event_title']) ?></td>
                    <td><?= htmlspecialchars(date('M j, Y', strtotime($r['event_date']))) ?></td>
                    <td><span class="badge-status status-<?= htmlspecialchars($r['status']) ?>">
                        <?= ucfirst(htmlspecialchars($r['status'])) ?></span></td>
                    <td>
                        <?php if (!empty($r['badge_code'])): ?>
                            <a href="/badges/<?= htmlspecialchars($r['badge_code']) ?>/download"
                               class="btn btn-sm btn-outline-dark">Download</a>
                        <?php else: ?>
                            <span class="text-muted small">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>