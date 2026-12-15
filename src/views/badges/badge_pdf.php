<?php
if (!isset($badge)) {
    http_response_code(500);
    exit('Badge data not provided.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($badge['badge_code']) ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, 'Segoe UI', Roboto, Arial, sans-serif;
            background: #f4f5f7;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 24px;
        }
        .badge {
            width: 720px;
            background: #ffffff;
            border: 1px solid #d9dde3;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 6px 24px rgba(0,0,0,.08);
        }
        .badge-head {
            background: #111827;
            color: #ffffff;
            padding: 28px 36px;
        }
        .badge-head .kicker {
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #9ca3af;
            margin-bottom: 6px;
        }
        .badge-head h1 { font-size: 26px; font-weight: 700; }
        .badge-body { padding: 32px 36px; }
        .label {
            font-size: 11px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #6b7280;
            margin-bottom: 6px;
        }
        .name { font-size: 32px; font-weight: 700; color: #111827; margin-bottom: 22px; }
        .meta { display: flex; gap: 40px; margin-bottom: 26px; }
        .meta > div { flex: 1; }
        .meta .value { font-size: 15px; color: #111827; font-weight: 500; }
        .badge-foot {
            border-top: 1px dashed #d9dde3;
            padding: 20px 36px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            color: #6b7280;
        }
        .code { font-family: 'Courier New', monospace; font-weight: 700; color: #111827; }
    </style>
</head>
<body>
<div class="badge">
    <div class="badge-head">
        <div class="kicker">Hackathon Digital Badge</div>
        <h1><?= htmlspecialchars($badge['event_title']) ?></h1>
    </div>
    <div class="badge-body">
        <div class="label">Awarded to</div>
        <div class="name"><?= htmlspecialchars($badge['user_name']) ?></div>
        <div class="meta">
            <div>
                <div class="label">Event date</div>
                <div class="value"><?= htmlspecialchars(date('M j, Y', strtotime($badge['event_date']))) ?></div>
            </div>
            <div>
                <div class="label">Location</div>
                <div class="value"><?= htmlspecialchars($badge['location']) ?></div>
            </div>
        </div>
    </div>
    <div class="badge-foot">
        <span>Badge code: <span class="code"><?= htmlspecialchars($badge['badge_code']) ?></span></span>
        <span>Issued <?= htmlspecialchars(date('M j, Y', strtotime($badge['issued_at']))) ?></span>
    </div>
</div>
</body>
</html>