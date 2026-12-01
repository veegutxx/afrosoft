<?php
/**
 * Afrosoft Holdings — AJAX Contact Form Endpoint
 */

require_once dirname(__DIR__) . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
}

$input = get_json_input();
$token = $input['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
if (!verify_csrf($token)) {
    json_response(['success' => false, 'message' => 'Security token expired. Please refresh the page and try again.'], 403);
}

$firstName    = trim($input['first_name'] ?? $input['name'] ?? '');
$lastName     = trim($input['last_name'] ?? $input['surname'] ?? '');
$email        = trim($input['email'] ?? '');
$organization = trim($input['organization'] ?? '');
$subject      = trim($input['subject'] ?? 'Enterprise Solution Inquiry');
$message      = trim($input['message'] ?? '');
$sourcePage   = trim($input['source_page'] ?? 'contact');

if ($firstName === '' || $lastName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($message) < 8) {
    json_response([
        'success' => false,
        'message' => 'Please provide your full name, a valid email address, and a message of at least 8 characters.',
    ], 422);
}

// Generate unique ticket reference AF-XXXX
$nextNum = (int)$pdo->query('SELECT COALESCE(MAX(id), 0) + 2405 FROM inquiries')->fetchColumn();
$ticketCode = 'AF-' . $nextNum;

$priority = 'Medium';
$lowerSubj = strtolower($subject . ' ' . $message);
if (str_contains($lowerSubj, 'urgent') || str_contains($lowerSubj, 'banking') || str_contains($lowerSubj, 'immigration') || str_contains($lowerSubj, 'switch')) {
    $priority = 'High';
}

$stmt = $pdo->prepare(
    'INSERT INTO inquiries (ticket_code, first_name, last_name, email, organization, subject, message, priority, status, assigned_to, source_page)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, "New", "Engineering Desk", ?)'
);
$stmt->execute([
    $ticketCode,
    $firstName,
    $lastName,
    $email,
    $organization ?: null,
    $subject ?: 'General Inquiry',
    $message,
    $priority,
    $sourcePage,
]);

$inquiryId = (int)$pdo->lastInsertId();

$noteStmt = $pdo->prepare(
    'INSERT INTO inquiry_notes (inquiry_id, author_name, note_type, body) VALUES (?, ?, "status_change", ?)'
);
$noteStmt->execute([
    $inquiryId,
    $firstName . ' ' . $lastName,
    'Ticket created via ' . $sourcePage . ' portal.',
]);

log_activity(
    $pdo,
    $firstName . ' ' . $lastName,
    'New Inquiry Received',
    "Ticket #{$ticketCode}: {$subject}",
    'inquiry'
);

json_response([
    'success'     => true,
    'ticket_code' => $ticketCode,
    'message'     => "Message received under reference #{$ticketCode}. Our engineering desk will respond shortly.",
]);
