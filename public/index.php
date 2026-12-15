<?php

declare(strict_types=1);

date_default_timezone_set('UTC');

$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        $_ENV[trim($key)] = trim($value);
    }
}

require __DIR__ . '/../core/Database.php';
require __DIR__ . '/../core/Auth.php';
require __DIR__ . '/../core/Csrf.php';
require __DIR__ . '/../core/Router.php';

require __DIR__ . '/../models/User.php';
require __DIR__ . '/../models/Event.php';
require __DIR__ . '/../models/Registration.php';
require __DIR__ . '/../models/Badge.php';

require __DIR__ . '/../services/BadgeService.php';

require __DIR__ . '/../controllers/AuthController.php';
require __DIR__ . '/../controllers/EventController.php';
require __DIR__ . '/../controllers/RegistrationController.php';
require __DIR__ . '/../controllers/BadgeController.php';
require __DIR__ . '/../controllers/AdminController.php';

Auth::start();

$router = new Router();

$auth = new AuthController();
$events = new EventController();
$registrations = new RegistrationController();
$badges = new BadgeController();
$admin = new AdminController();

$router->get('/', [$events, 'index']);

$router->get('/login', [$auth, 'showLogin']);
$router->post('/login', [$auth, 'login']);
$router->get('/register', [$auth, 'showRegister']);
$router->post('/register', [$auth, 'register']);
$router->post('/logout', [$auth, 'logout']);

$router->get('/events', [$events, 'index']);
$router->get('/events/{id}', [$events, 'show']);
$router->post('/events/{id}/register', [$registrations, 'store'], ['auth']);

$router->get('/my-registrations', [$registrations, 'my'], ['auth']);

$router->get('/badges/{code}/download', [$badges, 'download'], ['auth']);
$router->get('/verify/{code}', [$badges, 'verify']);

$router->get('/admin/dashboard', [$admin, 'dashboard'], ['admin']);
$router->get('/admin/events/create', [$admin, 'createEvent'], ['admin']);
$router->post('/admin/events', [$admin, 'storeEvent'], ['admin']);
$router->get('/admin/events/{id}/edit', [$admin, 'editEvent'], ['admin']);
$router->post('/admin/events/{id}', [$admin, 'updateEvent'], ['admin']);
$router->post('/admin/events/{id}/delete', [$admin, 'deleteEvent'], ['admin']);
$router->post('/admin/registrations/{id}/approve', [$admin, 'approve'], ['admin']);
$router->post('/admin/registrations/{id}/reject', [$admin, 'reject'], ['admin']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);