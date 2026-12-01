<?php
/**
 * Afrosoft Holdings — AJAX Career Application Endpoint
 */

require_once dirname(__DIR__) . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
}

$input = get_json_input();
$token = $input['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
if (!verify_csrf($token)) {
    json_response(['success' => false, 'message' => 'Security token expired. Please reload the page.'], 403);
}

$careerId     = (int)($input['career_id'] ?? 0);
$applicant    = trim($input['applicant_name'] ?? '');
$email        = trim($input['email'] ?? '');
$phone        = trim($input['phone'] ?? '');
$portfolioUrl = trim($input['portfolio_url'] ?? '');
$coverLetter  = trim($input['cover_letter'] ?? '');

if ($careerId <= 0 || $applicant === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($coverLetter) < 15) {
    json_response([
        'success' => false,
        'message' => 'Please complete your name, valid email address, and a brief cover note (min 15 characters).',
    ], 422);
}

$jobStmt = $pdo->prepare('SELECT id, title FROM careers WHERE id = ? AND status = "open" LIMIT 1');
$jobStmt->execute([$careerId]);
$job = $jobStmt->fetch();
if (!$job) {
    json_response(['success' => false, 'message' => 'This position is no longer accepting applications.'], 404);
}

$stmt = $pdo->prepare(
    'INSERT INTO job_applications (career_id, applicant_name, email, phone, portfolio_url, cover_letter, status)
     VALUES (?, ?, ?, ?, ?, ?, "new")'
);
$stmt->execute([
    $careerId,
    $applicant,
    $email,
    $phone ?: null,
    $portfolioUrl ?: null,
    $coverLetter,
]);

log_activity(
    $pdo,
    $applicant,
    'Job Application Submitted',
    "Applied for {$job['title']} ({$email}).",
    'career'
);

json_response([
    'success' => true,
    'message' => "Application submitted for {$job['title']}. Our HR and engineering team will review your profile.",
]);
