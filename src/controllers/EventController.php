<?php

class EventController
{
    public function index(): void
    {
        $events = Event::all();
        require __DIR__ . '/../views/events/index.php';
    }

    public function show(string $id): void
    {
        $event = Event::find((int) $id);

        if (!$event) {
            http_response_code(404);
            echo 'Event not found';
            return;
        }

        $userRegistered = false;
        if (Auth::check()) {
            $userRegistered = Registration::exists(Auth::id(), (int) $id);
        }

        $approvedCount = Registration::countApprovedByEvent((int) $id);
        $isFull = $event['max_participants'] !== null
            && $approvedCount >= (int) $event['max_participants'];

        require __DIR__ . '/../views/events/show.php';
    }
}