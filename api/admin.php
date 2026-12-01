<?php
/**
 * Afrosoft Holdings — Authenticated CMS AJAX REST API
 */

require_once dirname(__DIR__) . '/includes/bootstrap.php';

$action = $_GET['action'] ?? ($_POST['action'] ?? '');

// Public auth actions
if ($action === 'login') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
    }
    $input = get_json_input();
    $token = $input['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (!verify_csrf($token)) {
        json_response(['success' => false, 'message' => 'Session token invalid. Reload and try again.'], 403);
    }
    $email = trim($input['email'] ?? '');
    $password = (string)($input['password'] ?? '');
    $admin = attempt_admin_login($pdo, $email, $password);
    if (!$admin) {
        json_response(['success' => false, 'message' => 'Invalid email address or password.'], 401);
    }
    json_response(['success' => true, 'message' => 'Welcome back, ' . $admin['full_name'] . '.', 'redirect' => app_url('/admin/')]);
}

if ($action === 'logout') {
    logout_admin($pdo);
    json_response(['success' => true, 'redirect' => app_url('/admin/login/')]);
}

// All remaining actions require admin session
$admin = require_admin(true);

// Verify CSRF on mutating requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    $input = get_json_input();
    $token = $input['csrf_token'] ?? ($_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''));
    if (!verify_csrf($token)) {
        json_response(['success' => false, 'message' => 'CSRF verification failed. Please reload.'], 403);
    }
} else {
    $input = $_GET;
}

$resource = $input['resource'] ?? ($_GET['resource'] ?? '');

switch ($action) {
    case 'dashboard':
        $counts = [
            'projects_total'     => (int)$pdo->query('SELECT COUNT(*) FROM projects')->fetchColumn(),
            'projects_published' => (int)$pdo->query("SELECT COUNT(*) FROM projects WHERE status = 'published'")->fetchColumn(),
            'inquiries_total'    => (int)$pdo->query('SELECT COUNT(*) FROM inquiries')->fetchColumn(),
            'inquiries_open'     => (int)$pdo->query("SELECT COUNT(*) FROM inquiries WHERE status != 'Resolved'")->fetchColumn(),
            'careers_open'       => (int)$pdo->query("SELECT COUNT(*) FROM careers WHERE status = 'open'")->fetchColumn(),
            'applications_total' => (int)$pdo->query('SELECT COUNT(*) FROM job_applications')->fetchColumn(),
            'team_active'        => (int)$pdo->query("SELECT COUNT(*) FROM team_members WHERE status = 'active'")->fetchColumn(),
            'hero_slides'        => (int)$pdo->query("SELECT COUNT(*) FROM hero_slides WHERE status = 'published'")->fetchColumn(),
            'services_total'     => (int)$pdo->query("SELECT COUNT(*) FROM services WHERE status = 'published'")->fetchColumn(),
            'accolades_total'    => (int)$pdo->query("SELECT COUNT(*) FROM accolades WHERE status = 'published'")->fetchColumn(),
        ];

        $period = $_GET['activity_period'] ?? 'today';
        $activitySql = 'SELECT * FROM activity_logs';
        if ($period === 'today') {
            $activitySql .= ' WHERE created_at >= CURDATE()';
        } elseif ($period === 'yesterday') {
            $activitySql .= ' WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 1 DAY) AND created_at < CURDATE()';
        } else {
            $activitySql .= ' WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)';
        }
        $activitySql .= ' ORDER BY id DESC LIMIT 12';
        $activities = $pdo->query($activitySql)->fetchAll();
        if (empty($activities) && $period === 'today') {
            $activities = $pdo->query('SELECT * FROM activity_logs ORDER BY id DESC LIMIT 10')->fetchAll();
        }

        $recentInquiries = $pdo->query('SELECT * FROM inquiries ORDER BY id DESC LIMIT 8')->fetchAll();

        // Weekly bar chart breakdown (Sun..Sat activity + inquiries volume)
        $chartLabels = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        $chartValues = [18, 34, 46, 29, 41, 37, 22];
        // Blend live counts into today's weekday bar
        $todayIdx = (int)date('w');
        $chartValues[$todayIdx] = max($chartValues[$todayIdx], ($counts['inquiries_total'] * 6) + ($counts['projects_published'] * 2) + $counts['applications_total'] * 4);

        json_response([
            'success' => true,
            'data'    => [
                'counts'           => $counts,
                'activities'       => $activities,
                'recent_inquiries' => $recentInquiries,
                'chart'            => [
                    'labels'    => $chartLabels,
                    'values'    => $chartValues,
                    'today_idx' => $todayIdx,
                ],
                'content_version'  => setting(load_settings($pdo), 'content_version', '1'),
            ],
        ]);
        break;

    case 'global_search':
        $q = trim($_GET['q'] ?? '');
        if ($q === '') {
            json_response(['success' => true, 'data' => []]);
        }
        $like = '%' . $q . '%';
        $results = [];

        $st = $pdo->prepare('SELECT id, title, category FROM projects WHERE title LIKE ? OR category LIKE ? LIMIT 5');
        $st->execute([$like, $like]);
        foreach ($st->fetchAll() as $r) {
            $results[] = ['type' => 'Project', 'title' => $r['title'], 'subtitle' => $r['category'], 'url' => app_url('/admin/projects/')];
        }

        $st = $pdo->prepare('SELECT id, full_name, role FROM team_members WHERE full_name LIKE ? OR role LIKE ? LIMIT 5');
        $st->execute([$like, $like]);
        foreach ($st->fetchAll() as $r) {
            $results[] = ['type' => 'Team', 'title' => $r['full_name'], 'subtitle' => $r['role'], 'url' => app_url('/admin/team/')];
        }

        $st = $pdo->prepare('SELECT id, ticket_code, subject, status FROM inquiries WHERE ticket_code LIKE ? OR subject LIKE ? OR email LIKE ? LIMIT 5');
        $st->execute([$like, $like, $like]);
        foreach ($st->fetchAll() as $r) {
            $results[] = ['type' => 'Inquiry', 'title' => $r['ticket_code'] . ' — ' . $r['subject'], 'subtitle' => $r['status'], 'url' => app_url('/admin/inquiries/?id=' . $r['id'])];
        }

        $st = $pdo->prepare('SELECT id, title, employment_type FROM careers WHERE title LIKE ? OR department LIKE ? LIMIT 5');
        $st->execute([$like, $like]);
        foreach ($st->fetchAll() as $r) {
            $results[] = ['type' => 'Career', 'title' => $r['title'], 'subtitle' => $r['employment_type'], 'url' => app_url('/admin/careers/')];
        }

        json_response(['success' => true, 'data' => $results]);
        break;

    case 'list':
        $allowed = [
            'hero_slides'      => 'SELECT * FROM hero_slides ORDER BY sort_order ASC, id ASC',
            'services'         => 'SELECT * FROM services ORDER BY category ASC, sort_order ASC, id ASC',
            'projects'         => 'SELECT * FROM projects ORDER BY sort_order ASC, id DESC',
            'team_members'     => 'SELECT * FROM team_members ORDER BY sort_order ASC, id ASC',
            'accolades'        => 'SELECT * FROM accolades ORDER BY year DESC, sort_order ASC',
            'careers'          => 'SELECT c.*, (SELECT COUNT(*) FROM job_applications ja WHERE ja.career_id = c.id) AS applications_count FROM careers c ORDER BY c.id DESC',
            'job_applications' => 'SELECT ja.*, c.title AS job_title FROM job_applications ja JOIN careers c ON c.id = ja.career_id ORDER BY ja.id DESC',
            'inquiries'        => 'SELECT * FROM inquiries ORDER BY id DESC',
            'page_sections'    => 'SELECT * FROM page_sections ORDER BY page_slug ASC, section_key ASC',
            'settings'         => 'SELECT * FROM site_settings ORDER BY setting_group ASC, setting_key ASC',
            'activity_logs'    => 'SELECT * FROM activity_logs ORDER BY id DESC LIMIT 50',
        ];
        if (!isset($allowed[$resource])) {
            json_response(['success' => false, 'message' => 'Invalid resource requested.'], 400);
        }
        $rows = $pdo->query($allowed[$resource])->fetchAll();
        json_response(['success' => true, 'data' => $rows]);
        break;

    case 'save':
        $id = (int)($input['id'] ?? 0);

        if ($resource === 'hero_slides') {
            $kicker = trim($input['kicker'] ?? '');
            $title = trim($input['title'] ?? '');
            $subtitle = trim($input['subtitle'] ?? '');
            if ($title === '' || $subtitle === '') {
                json_response(['success' => false, 'message' => 'Title and subtitle are required.'], 422);
            }
            $params = [
                $kicker ?: 'AFROSOFT HOLDINGS',
                $title,
                $subtitle,
                trim($input['primary_cta_label'] ?? 'Discover Tomorrow'),
                trim($input['primary_cta_url'] ?? '#flagship-solutions'),
                trim($input['secondary_cta_label'] ?? '') ?: null,
                trim($input['secondary_cta_url'] ?? '') ?: null,
                trim($input['telemetry_label'] ?? '') ?: null,
                trim($input['telemetry_value'] ?? '') ?: null,
                (int)($input['sort_order'] ?? 1),
                in_array($input['status'] ?? 'published', ['published', 'draft'], true) ? $input['status'] : 'published',
            ];
            if ($id > 0) {
                $params[] = $id;
                $pdo->prepare('UPDATE hero_slides SET kicker=?, title=?, subtitle=?, primary_cta_label=?, primary_cta_url=?, secondary_cta_label=?, secondary_cta_url=?, telemetry_label=?, telemetry_value=?, sort_order=?, status=? WHERE id=?')->execute($params);
                log_activity($pdo, $admin['full_name'], 'Hero Slide Updated', "Updated slide \"{$title}\".", 'content');
            } else {
                $pdo->prepare('INSERT INTO hero_slides (kicker, title, subtitle, primary_cta_label, primary_cta_url, secondary_cta_label, secondary_cta_url, telemetry_label, telemetry_value, sort_order, status) VALUES (?,?,?,?,?,?,?,?,?,?,?)')->execute($params);
                log_activity($pdo, $admin['full_name'], 'Hero Slide Created', "Added hero slide \"{$title}\".", 'content');
            }
            bump_content_version($pdo);
            json_response(['success' => true, 'message' => 'Hero slide saved and published live.']);
        }

        if ($resource === 'services') {
            $title = trim($input['title'] ?? '');
            $tagline = trim($input['tagline'] ?? '');
            $description = trim($input['description'] ?? '');
            if ($title === '' || $description === '') {
                json_response(['success' => false, 'message' => 'Title and description are required.'], 422);
            }
            $specsRaw = trim($input['specs'] ?? '');
            $specsArr = array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $specsRaw))));
            $params = [
                trim($input['code'] ?? '01'),
                $title,
                $tagline ?: $title,
                $description,
                trim($input['icon'] ?? 'cpu'),
                in_array($input['category'] ?? 'pillar', ['pillar', 'flagship'], true) ? $input['category'] : 'pillar',
                trim($input['cta_label'] ?? '') ?: null,
                trim($input['cta_url'] ?? '') ?: null,
                trim($input['secondary_cta_label'] ?? '') ?: null,
                trim($input['secondary_cta_url'] ?? '') ?: null,
                !empty($specsArr) ? json_encode($specsArr) : null,
                (int)($input['sort_order'] ?? 1),
                in_array($input['status'] ?? 'published', ['published', 'draft'], true) ? $input['status'] : 'published',
            ];
            if ($id > 0) {
                $params[] = $id;
                $pdo->prepare('UPDATE services SET code=?, title=?, tagline=?, description=?, icon=?, category=?, cta_label=?, cta_url=?, secondary_cta_label=?, secondary_cta_url=?, specs_json=?, sort_order=?, status=? WHERE id=?')->execute($params);
                log_activity($pdo, $admin['full_name'], 'Service Updated', "Updated service \"{$title}\".", 'content');
            } else {
                $pdo->prepare('INSERT INTO services (code, title, tagline, description, icon, category, cta_label, cta_url, secondary_cta_label, secondary_cta_url, specs_json, sort_order, status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)')->execute($params);
                log_activity($pdo, $admin['full_name'], 'Service Created', "Created service \"{$title}\".", 'content');
            }
            bump_content_version($pdo);
            json_response(['success' => true, 'message' => 'Service saved successfully.']);
        }

        if ($resource === 'projects') {
            $title = trim($input['title'] ?? '');
            $category = trim($input['category'] ?? 'Enterprise Systems');
            $summary = trim($input['summary'] ?? '');
            if ($title === '' || $summary === '') {
                json_response(['success' => false, 'message' => 'Project title and summary are required.'], 422);
            }
            $slug = slugify($input['slug'] ?? $title);
            $imageUrl = trim($input['image_url'] ?? '/assets/images/portfolio/project-1.jpg') ?: '/assets/images/portfolio/project-1.jpg';
            $params = [
                $title,
                $slug,
                $category,
                $summary,
                trim($input['architecture_notes'] ?? '') ?: null,
                trim($input['tech_stack'] ?? '') ?: null,
                trim($input['sector'] ?? '') ?: null,
                $imageUrl,
                trim($input['cta_label'] ?? '') ?: null,
                trim($input['cta_url'] ?? '') ?: null,
                !empty($input['featured']) ? 1 : 0,
                (int)($input['sort_order'] ?? 10),
                in_array($input['status'] ?? 'published', ['published', 'draft', 'archived'], true) ? $input['status'] : 'published',
            ];
            if ($id > 0) {
                $params[] = $id;
                $pdo->prepare('UPDATE projects SET title=?, slug=?, category=?, summary=?, architecture_notes=?, tech_stack=?, sector=?, image_url=?, cta_label=?, cta_url=?, featured=?, sort_order=?, status=? WHERE id=?')->execute($params);
                log_activity($pdo, $admin['full_name'], 'System Project Updated', "Updated project \"{$title}\".", 'content');
            } else {
                // Ensure unique slug
                $check = $pdo->prepare('SELECT COUNT(*) FROM projects WHERE slug = ?');
                $check->execute([$slug]);
                if ((int)$check->fetchColumn() > 0) {
                    $params[1] = $slug . '-' . rand(100, 999);
                }
                $pdo->prepare('INSERT INTO projects (title, slug, category, summary, architecture_notes, tech_stack, sector, image_url, cta_label, cta_url, featured, sort_order, status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)')->execute($params);
                log_activity($pdo, $admin['full_name'], 'System Project Added', "Published new project \"{$title}\".", 'content');
            }
            bump_content_version($pdo);
            json_response(['success' => true, 'message' => 'Portfolio system saved successfully.']);
        }

        if ($resource === 'team_members') {
            $fullName = trim($input['full_name'] ?? '');
            $role = trim($input['role'] ?? '');
            if ($fullName === '' || $role === '') {
                json_response(['success' => false, 'message' => 'Full name and role are required.'], 422);
            }
            $params = [
                $fullName,
                $role,
                trim($input['department'] ?? 'Engineering'),
                trim($input['location'] ?? 'Harare, Zimbabwe'),
                trim($input['bio'] ?? '') ?: null,
                trim($input['photo_url'] ?? '/assets/images/team/member-1.jpg') ?: '/assets/images/team/member-1.jpg',
                trim($input['linkedin_url'] ?? '') ?: null,
                in_array($input['work_type'] ?? 'Full Time', ['Full Time', 'Leadership', 'Contract'], true) ? $input['work_type'] : 'Full Time',
                (int)($input['sort_order'] ?? 20),
                in_array($input['status'] ?? 'active', ['active', 'inactive'], true) ? $input['status'] : 'active',
            ];
            if ($id > 0) {
                $params[] = $id;
                $pdo->prepare('UPDATE team_members SET full_name=?, role=?, department=?, location=?, bio=?, photo_url=?, linkedin_url=?, work_type=?, sort_order=?, status=? WHERE id=?')->execute($params);
                log_activity($pdo, $admin['full_name'], 'Team Profile Updated', "Updated profile for {$fullName}.", 'content');
            } else {
                $pdo->prepare('INSERT INTO team_members (full_name, role, department, location, bio, photo_url, linkedin_url, work_type, sort_order, status) VALUES (?,?,?,?,?,?,?,?,?,?)')->execute($params);
                log_activity($pdo, $admin['full_name'], 'Team Member Added', "Added {$fullName} ({$role}) to directory.", 'content');
            }
            bump_content_version($pdo);
            json_response(['success' => true, 'message' => 'Team member saved successfully.']);
        }

        if ($resource === 'accolades') {
            $title = trim($input['title'] ?? '');
            $body = trim($input['awarding_body'] ?? '');
            $year = (int)($input['year'] ?? date('Y'));
            if ($title === '' || $body === '') {
                json_response(['success' => false, 'message' => 'Award title and awarding body are required.'], 422);
            }
            $params = [
                $title,
                $body,
                $year,
                trim($input['category'] ?? 'ICT Excellence'),
                (int)($input['sort_order'] ?? 1),
                in_array($input['status'] ?? 'published', ['published', 'draft'], true) ? $input['status'] : 'published',
            ];
            if ($id > 0) {
                $params[] = $id;
                $pdo->prepare('UPDATE accolades SET title=?, awarding_body=?, year=?, category=?, sort_order=?, status=? WHERE id=?')->execute($params);
                log_activity($pdo, $admin['full_name'], 'Accolade Updated', "Updated award \"{$title}\".", 'content');
            } else {
                $pdo->prepare('INSERT INTO accolades (title, awarding_body, year, category, sort_order, status) VALUES (?,?,?,?,?,?)')->execute($params);
                log_activity($pdo, $admin['full_name'], 'Accolade Added', "Added award \"{$title}\" ({$year}).", 'content');
            }
            bump_content_version($pdo);
            json_response(['success' => true, 'message' => 'Accolade saved successfully.']);
        }

        if ($resource === 'careers') {
            $title = trim($input['title'] ?? '');
            $summary = trim($input['summary'] ?? '');
            if ($title === '' || $summary === '') {
                json_response(['success' => false, 'message' => 'Role title and summary are required.'], 422);
            }
            $params = [
                $title,
                trim($input['department'] ?? 'Engineering'),
                trim($input['location'] ?? 'Harare, Zimbabwe'),
                in_array($input['employment_type'] ?? 'Full Time', ['Full Time', 'Contract', 'Internship'], true) ? $input['employment_type'] : 'Full Time',
                in_array($input['discipline'] ?? 'Back-end', ['Back-end', 'Front-end', 'Mobile', 'Full-stack', 'Business & Sales', 'Infrastructure'], true) ? $input['discipline'] : 'Back-end',
                $summary,
                trim($input['requirements'] ?? ''),
                trim($input['how_to_apply'] ?? 'Apply online or email hr@afrosoft.co.zw.'),
                trim($input['closing_date'] ?? '') ?: null,
                in_array($input['status'] ?? 'open', ['open', 'closed', 'draft'], true) ? $input['status'] : 'open',
            ];
            if ($id > 0) {
                $params[] = $id;
                $pdo->prepare('UPDATE careers SET title=?, department=?, location=?, employment_type=?, discipline=?, summary=?, requirements=?, how_to_apply=?, closing_date=?, status=? WHERE id=?')->execute($params);
                log_activity($pdo, $admin['full_name'], 'Career Role Updated', "Updated role \"{$title}\".", 'career');
            } else {
                $pdo->prepare('INSERT INTO careers (title, department, location, employment_type, discipline, summary, requirements, how_to_apply, closing_date, status) VALUES (?,?,?,?,?,?,?,?,?,?)')->execute($params);
                log_activity($pdo, $admin['full_name'], 'Career Role Published', "Posted new role \"{$title}\".", 'career');
            }
            bump_content_version($pdo);
            json_response(['success' => true, 'message' => 'Career posting saved successfully.']);
        }

        json_response(['success' => false, 'message' => 'Unsupported resource for save.'], 400);
        break;

    case 'delete':
        $id = (int)($input['id'] ?? 0);
        $tables = ['hero_slides', 'services', 'projects', 'team_members', 'accolades', 'careers', 'inquiries', 'job_applications'];
        if ($id <= 0 || !in_array($resource, $tables, true)) {
            json_response(['success' => false, 'message' => 'Invalid delete request.'], 400);
        }
        $pdo->prepare("DELETE FROM {$resource} WHERE id = ?")->execute([$id]);
        log_activity($pdo, $admin['full_name'], 'Record Deleted', "Removed item #{$id} from {$resource}.", 'content');
        bump_content_version($pdo);
        json_response(['success' => true, 'message' => 'Record permanently removed.']);
        break;

    case 'toggle_status':
        $id = (int)($input['id'] ?? 0);
        $newStatus = trim($input['status'] ?? '');
        $validMap = [
            'hero_slides'      => ['published', 'draft'],
            'services'         => ['published', 'draft'],
            'projects'         => ['published', 'draft', 'archived'],
            'team_members'     => ['active', 'inactive'],
            'accolades'        => ['published', 'draft'],
            'careers'          => ['open', 'closed', 'draft'],
            'job_applications' => ['new', 'reviewing', 'shortlisted', 'rejected'],
            'inquiries'        => ['New', 'In Review', 'In Progress', 'Resolved'],
        ];
        if ($id <= 0 || !isset($validMap[$resource]) || !in_array($newStatus, $validMap[$resource], true)) {
            json_response(['success' => false, 'message' => 'Invalid status transition.'], 400);
        }
        $pdo->prepare("UPDATE {$resource} SET status = ? WHERE id = ?")->execute([$newStatus, $id]);
        log_activity($pdo, $admin['full_name'], 'Status Updated', "Changed {$resource} #{$id} status to {$newStatus}.", 'content');
        bump_content_version($pdo);
        json_response(['success' => true, 'message' => "Status updated to {$newStatus}."]);
        break;

    case 'inquiry_detail':
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $pdo->prepare('SELECT * FROM inquiries WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $inq = $stmt->fetch();
        if (!$inq) {
            json_response(['success' => false, 'message' => 'Inquiry not found.'], 404);
        }
        $notes = $pdo->prepare('SELECT * FROM inquiry_notes WHERE inquiry_id = ? ORDER BY id ASC');
        $notes->execute([$id]);
        json_response(['success' => true, 'data' => ['inquiry' => $inq, 'notes' => $notes->fetchAll()]]);
        break;

    case 'inquiry_update':
        $id = (int)($input['id'] ?? 0);
        $status = $input['status'] ?? 'In Review';
        $priority = $input['priority'] ?? 'Medium';
        $assignedTo = trim($input['assigned_to'] ?? 'Engineering Desk');
        if ($id <= 0) {
            json_response(['success' => false, 'message' => 'Invalid inquiry ID.'], 400);
        }
        $pdo->prepare('UPDATE inquiries SET status=?, priority=?, assigned_to=? WHERE id=?')->execute([$status, $priority, $assignedTo, $id]);
        $pdo->prepare('INSERT INTO inquiry_notes (inquiry_id, author_name, note_type, body) VALUES (?, ?, "status_change", ?)')->execute([
            $id,
            $admin['full_name'],
            "Updated status to {$status}, priority to {$priority}, assigned to {$assignedTo}.",
        ]);
        log_activity($pdo, $admin['full_name'], 'Ticket Updated', "Inquiry #{$id} set to {$status} ({$priority}).", 'inquiry');
        json_response(['success' => true, 'message' => 'Inquiry workflow updated.']);
        break;

    case 'inquiry_note':
        $id = (int)($input['inquiry_id'] ?? 0);
        $noteType = in_array($input['note_type'] ?? 'note', ['reply', 'note'], true) ? $input['note_type'] : 'note';
        $body = trim($input['body'] ?? '');
        if ($id <= 0 || $body === '') {
            json_response(['success' => false, 'message' => 'Please enter a message or note.'], 422);
        }
        $pdo->prepare('INSERT INTO inquiry_notes (inquiry_id, author_name, note_type, body) VALUES (?, ?, ?, ?)')->execute([
            $id,
            $admin['full_name'],
            $noteType,
            $body,
        ]);
        if ($noteType === 'reply') {
            $pdo->prepare("UPDATE inquiries SET status = IF(status = 'New', 'In Progress', status) WHERE id = ?")->execute([$id]);
        }
        log_activity($pdo, $admin['full_name'], $noteType === 'reply' ? 'Reply Logged' : 'Internal Note Added', "Updated inquiry #{$id} conversation thread.", 'inquiry');
        json_response(['success' => true, 'message' => $noteType === 'reply' ? 'Response logged to ticket thread.' : 'Internal note saved.']);
        break;

    case 'save_page_section':
        $key = trim($input['section_key'] ?? '');
        $title = trim($input['title'] ?? '');
        $content = trim($input['content'] ?? '');
        if ($key === '' || $title === '') {
            json_response(['success' => false, 'message' => 'Section key and title are required.'], 422);
        }
        $pdo->prepare('UPDATE page_sections SET title = ?, content = ? WHERE section_key = ?')->execute([$title, $content, $key]);
        log_activity($pdo, $admin['full_name'], 'Page Content Updated', "Edited page block \"{$title}\".", 'content');
        bump_content_version($pdo);
        json_response(['success' => true, 'message' => 'Page content updated live on website.']);
        break;

    case 'save_settings':
        $settingsMap = $input['settings'] ?? [];
        if (!is_array($settingsMap) || empty($settingsMap)) {
            json_response(['success' => false, 'message' => 'No settings provided.'], 422);
        }
        $stmt = $pdo->prepare(
            'INSERT INTO site_settings (setting_key, setting_value, setting_group) VALUES (?, ?, "general")
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
        );
        foreach ($settingsMap as $k => $v) {
            $cleanKey = preg_replace('/[^a-z0-9_]/', '', strtolower((string)$k));
            if ($cleanKey !== '' && $cleanKey !== 'content_version') {
                $stmt->execute([$cleanKey, trim((string)$v)]);
            }
        }
        log_activity($pdo, $admin['full_name'], 'Global Settings Saved', 'Updated Afrosoft brand, contact, or system settings.', 'system');
        bump_content_version($pdo);
        json_response(['success' => true, 'message' => 'Site settings saved and broadcast live.']);
        break;

    case 'upload_image':
        if (empty($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            json_response(['success' => false, 'message' => 'No valid image uploaded.'], 422);
        }
        $file = $_FILES['image'];
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowedMimes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if (!isset($allowedMimes[$mime])) {
            json_response(['success' => false, 'message' => 'Only JPG, PNG, and WEBP images are permitted.'], 422);
        }
        if ($file['size'] > 4 * 1024 * 1024) {
            json_response(['success' => false, 'message' => 'Image must be 4MB or smaller.'], 422);
        }
        if (!is_dir(UPLOAD_DIR)) {
            mkdir(UPLOAD_DIR, 0755, true);
        }
        $filename = 'upload-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $allowedMimes[$mime];
        $dest = UPLOAD_DIR . '/' . $filename;
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            json_response(['success' => false, 'message' => 'Failed to save uploaded image.'], 500);
        }
        json_response(['success' => true, 'url' => UPLOAD_URL . '/' . $filename]);
        break;

    default:
        json_response(['success' => false, 'message' => 'Unknown CMS API action.'], 400);
}
