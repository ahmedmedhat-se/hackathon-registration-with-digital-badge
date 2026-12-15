<?php

class BadgeService
{
    public static function generate(array $registration): array
    {
        if (Badge::existsForRegistration((int) $registration['id'])) {
            $existing = self::findByRegistration((int) $registration['id']);
            if ($existing) {
                $file = __DIR__ . '/../../public/uploads/badges/' . $existing['badge_code'] . '.html';
                if (!file_exists($file)) {
                    self::saveFile($existing['badge_code'], self::renderPdf($existing));
                }
                return $existing;
            }
        }

        $code = self::generateCode();
        Badge::create((int) $registration['id'], $code);

        $badge = Badge::findByCode($code);
        if (!$badge) {
            throw new RuntimeException('Failed to load generated badge.');
        }

        self::saveFile($badge['badge_code'], self::renderPdf($badge));

        return $badge;
    }

    private static function generateCode(): string
    {
        $year = date('Y');
        $random = strtoupper(bin2hex(random_bytes(3)));
        return sprintf('HACK-%s-%s', $year, $random);
    }

    private static function findByRegistration(int $registrationId): ?array
    {
        $stmt = db()->prepare(
            'SELECT b.*, r.user_id, r.event_id, r.status,
                    u.name AS user_name, u.email AS user_email,
                    e.title AS event_title, e.event_date, e.location
             FROM badges b
             JOIN registrations r ON r.id = b.registration_id
             JOIN users u ON u.id = r.user_id
             JOIN events e ON e.id = r.event_id
             WHERE b.registration_id = :registration_id LIMIT 1'
        );
        $stmt->execute(['registration_id' => $registrationId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    private static function renderPdf(array $badge): string
    {
        ob_start();
        extract(['badge' => $badge]);
        require __DIR__ . '/../views/badges/badge_pdf.php';
        return ob_get_clean();
    }

    private static function saveFile(string $code, string $html): void
    {
        $dir = __DIR__ . '/../../public/uploads/badges';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $path = $dir . '/' . $code . '.html';
        file_put_contents($path, $html);
    }
}