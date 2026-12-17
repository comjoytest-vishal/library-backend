<?php

require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../controllers/BookController.php';
require_once __DIR__ . '/../controllers/StudentController.php';
require_once __DIR__ . '/../controllers/AllocatedController.php';
require_once __DIR__ . '/../controllers/AuthController.php';

// Create controller instances
$bookController = new BookController();
$studentController = new StudentController();
$allocatedController = new AllocatedController();
$authController = new AuthController();

// Get request method
$method = $_SERVER['REQUEST_METHOD'];


// Get requested URI
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);


// Remove trailing slash
$uri = rtrim($uri, '/');


// API base path
$basePath = '/library/backend/public/api';


// Remove base path
if (strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}


// Default route
if ($uri === '') {
    $uri = '/';
}


// Check authentication for protected routes
$publicRoutes = [
    '/login',
    '/refresh',
];

$authenticatedUser = null;

if (!in_array($uri, $publicRoutes, true)) {

    $authenticatedUser = AuthMiddleware::authenticate();

    if ($authenticatedUser === null) {

        http_response_code(401);

        header('Content-Type: application/json');

        echo json_encode([
            'status' => false,
            'message' => 'Unauthorized. Please login.'
        ]);

        exit;
    }
}


// Route handling
switch (true) {

    // =====================================
    // AUTHENTICATION API
    // =====================================

    // POST: Admin login
    case $method === 'POST' && $uri === '/login':

    $data = json_decode(file_get_contents('php://input'), true);

    $response = $authController->login($data ?? []);

    break;

    // POST: Refresh access token
    case $method === 'POST' && $uri === '/refresh':

    $response = $authController->refresh();

    break;

    // POST: Admin logout
    case $method === 'POST' && $uri === '/logout':

    $response = $authController->logout();

    break;

    // GET: Check currently authenticated user
    case $method === 'GET' && $uri === '/me':

    $response = [
        'status' => true,
        'user' => $authenticatedUser
    ];

    break;

    // =====================================
    // BOOKS API
    // =====================================

    // GET: All books
    case $method === 'GET' && $uri === '/books':
        $response = $bookController->index();
        break;

    // GET: Total books count
    case $method === 'GET' && $uri === '/books/count':
        $response = $bookController->count();
        break;

    // GET: Single book
    case $method === 'GET' && preg_match('/^\/books\/(\d+)$/', $uri, $matches):
        $response = $bookController->show((int) $matches[1]);
        break;

    // POST: Create book
    case $method === 'POST' && $uri === '/books':
        $data = json_decode(file_get_contents('php://input'), true);
        $response = $bookController->store($data ?? []);
        break;

    // PUT: Update book
    case $method === 'PUT' && preg_match('/^\/books\/(\d+)$/', $uri, $matches):
        $data = json_decode(file_get_contents('php://input'), true);
        $response = $bookController->update((int) $matches[1], $data ?? []);
        break;

    // DELETE: Delete book
    case $method === 'DELETE' && preg_match('/^\/books\/(\d+)$/', $uri, $matches):
        $response = $bookController->destroy((int) $matches[1]);
        break;


    // =====================================
    // STUDENTS API
    // =====================================

    // GET: All students
    case $method === 'GET' && $uri === '/students':
        $response = $studentController->index();
        break;

    // GET: Total students count
    case $method === 'GET' && $uri === '/students/count':
        $response = $studentController->count();
        break;

    // GET: Single student
    case $method === 'GET' && preg_match('/^\/students\/(\d+)$/', $uri, $matches):
        $response = $studentController->show((int) $matches[1]);
        break;

    // POST: Create student
    case $method === 'POST' && $uri === '/students':
        $data = json_decode(file_get_contents('php://input'), true);
        $response = $studentController->store($data ?? []);
        break;

    // PUT: Update student
    case $method === 'PUT' && preg_match('/^\/students\/(\d+)$/', $uri, $matches):
        $data = json_decode(file_get_contents('php://input'), true);
        $response = $studentController->update((int) $matches[1], $data ?? []);
        break;

    // DELETE: Delete student
    case $method === 'DELETE' && preg_match('/^\/students\/(\d+)$/', $uri, $matches):
        $response = $studentController->destroy((int) $matches[1]);
        break;


    // =====================================
    // BOOK ALLOCATION API
    // =====================================

    // GET: Allocated books by class
    case $method === 'GET' && $uri === '/allocations':
        $response = $allocatedController->index();
        break;

    // POST: Allocate book to student
    case $method === 'POST' && $uri === '/allocations':
        $data = json_decode(file_get_contents('php://input'), true);
        $response = $allocatedController->store($data ?? []);
        break;

    // DELETE: Remove book allocation
    case $method === 'DELETE' && $uri === '/allocations':
        $data = json_decode(file_get_contents('php://input'), true);
        $response = $allocatedController->destroy($data ?? []);
        break;

    // =====================================
    // KIT STOCK API
    // =====================================

    // GET: Kit stock quantities
    case $method === 'GET' && $uri === '/kits':
        require_once __DIR__ . '/../controllers/KitController.php';
        $kitController = new KitController();
        $response = $kitController->index();
        break;

    // POST: Create or update kit stock quantities
    case $method === 'POST' && $uri === '/kits':
        require_once __DIR__ . '/../controllers/KitController.php';
        $kitController = new KitController();
        $data = json_decode(file_get_contents('php://input'), true);
        $response = $kitController->store($data ?? []);
        break;

    // PUT: Correct kit stock quantities
    case $method === 'PUT' && $uri === '/kits':
        require_once __DIR__ . '/../controllers/KitController.php';
        $kitController = new KitController();
        $data = json_decode(file_get_contents('php://input'), true);
        $response = $kitController->update($data ?? []);
        break;

    // GET: Students and kit distribution by class
    case $method === 'GET' && $uri === '/kit-distributions':
        require_once __DIR__ . '/../controllers/KitDistributionController.php';
        $kitDistributionController = new KitDistributionController();
        $response = $kitDistributionController->index();
        break;

    // POST: Save kit items received by a student
    case $method === 'POST' && $uri === '/kit-distributions':
        require_once __DIR__ . '/../controllers/KitDistributionController.php';
        $kitDistributionController = new KitDistributionController();
        $data = json_decode(file_get_contents('php://input'), true);
        $response = $kitDistributionController->store($data ?? []);
        break;


    // =====================================
    // ROUTE NOT FOUND
    // =====================================

    default:
        http_response_code(404);

        $response = [
            'status' => false,
            'message' => 'API route not found'
        ];
        break;
}


// Return JSON response
header('Content-Type: application/json');

echo json_encode($response);