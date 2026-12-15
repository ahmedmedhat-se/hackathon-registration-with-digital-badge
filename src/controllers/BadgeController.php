<?php

class BadgeController
{
    public function download(string $code): void
    {
        Auth::requireLogin();

        $badge = Badge::findByCode($code);

        if (!$badge || (int) $badge['user_id'] !== Auth::id()) {
            http_response_code(404);
            echo 'Badge not found';
            return;
        }

        $file = __DIR__ . '/../../public/uploads/badges/' . $badge['badge_code'] . '.html';

        if (!file_exists($file)) {
            $badge = BadgeService::generate($badge);
            $file = __DIR__ . '/../../public/uploads/badges/' . $badge['badge_code'] . '.html';
        }

        header('Content-Type: text/html; charset=UTF-8');
        header('Content-Disposition: inline; filename="' . $badge['badge_code'] . '.html"');
        readfile($file);
        exit;
    }

    public function verify(string $code): void
    {
        $badge = Badge::findByCode($code);
        require __DIR__ . '/../views/badges/verify.php';
    }
}