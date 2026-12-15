<?php

class AdminController
{
    public function dashboard(): void
    {
        Auth::requireRole('admin');

        $events = Event::all();
        $registrations = Registration::allWithDetails();

        require __DIR__ . '/../views/admin/dashboard.php';
    }

    public function createEvent(): void
    {
        Auth::requireRole('admin');
        require __DIR__ . '/../views/admin/events/form.php';
    }

    public function storeEvent(): void
    {
        Auth::requireRole('admin');
        Csrf::verify();

        $data = $this->eventInput();

        if ($data['title'] === '' || $data['description'] === '' || $data['event_date'] === '' || $data['location'] === '') {
            $_SESSION['flash_error'] = 'All fields are required.';
            header('Location: /admin/events/create');
            exit;
        }

        Event::create($data);

        $_SESSION['flash_success'] = 'Event created.';
        header('Location: /admin/dashboard');
        exit;
    }

    public function editEvent(string $id): void
    {
        Auth::requireRole('admin');

        $event = Event::find((int) $id);

        if (!$event) {
            http_response_code(404);
            echo 'Event not found';
            return;
        }

        require __DIR__ . '/../views/admin/events/form.php';
    }

    public function updateEvent(string $id): void
    {
        Auth::requireRole('admin');
        Csrf::verify();

        $event = Event::find((int) $id);

        if (!$event) {
            http_response_code(404);
            echo 'Event not found';
            return;
        }

        $data = $this->eventInput();

        if ($data['title'] === '' || $data['description'] === '' || $data['event_date'] === '' || $data['location'] === '') {
            $_SESSION['flash_error'] = 'All fields are required.';
            header('Location: /admin/events/' . $id . '/edit');
            exit;
        }

        Event::update((int) $id, $data);

        $_SESSION['flash_success'] = 'Event updated.';
        header('Location: /admin/dashboard');
        exit;
    }

    public function deleteEvent(string $id): void
    {
        Auth::requireRole('admin');
        Csrf::verify();

        Event::delete((int) $id);

        $_SESSION['flash_success'] = 'Event deleted.';
        header('Location: /admin/dashboard');
        exit;
    }

    public function approve(string $id): void
    {
        Auth::requireRole('admin');
        Csrf::verify();

        $registration = Registration::find((int) $id);

        if (!$registration) {
            http_response_code(404);
            echo 'Registration not found';
            return;
        }

        if ($registration['status'] !== 'pending') {
            $_SESSION['flash_error'] = 'Registration is not pending.';
            header('Location: /admin/dashboard');
            exit;
        }

        Registration::updateStatus((int) $id, 'approved');
        BadgeService::generate($registration);

        $_SESSION['flash_success'] = 'Registration approved and badge issued.';
        header('Location: /admin/dashboard');
        exit;
    }

    public function reject(string $id): void
    {
        Auth::requireRole('admin');
        Csrf::verify();

        $registration = Registration::find((int) $id);

        if (!$registration) {
            http_response_code(404);
            echo 'Registration not found';
            return;
        }

        if ($registration['status'] !== 'pending') {
            $_SESSION['flash_error'] = 'Registration is not pending.';
            header('Location: /admin/dashboard');
            exit;
        }

        Registration::updateStatus((int) $id, 'rejected');

        $_SESSION['flash_success'] = 'Registration rejected.';
        header('Location: /admin/dashboard');
        exit;
    }

    private function eventInput(): array
    {
        $max = $_POST['max_participants'] ?? '';
        return [
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'event_date' => trim($_POST['event_date'] ?? ''),
            'location' => trim($_POST['location'] ?? ''),
            'max_participants' => $max === '' ? null : (int) $max,
        ];
    }
}