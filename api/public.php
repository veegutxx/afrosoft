<?php
/**
 * Afrosoft Holdings — Public AJAX & Live-Reload API
 */

require_once dirname(__DIR__) . '/includes/bootstrap.php';

$action = $_GET['action'] ?? 'version';

switch ($action) {
    case 'version':
        $stmt = $pdo->query("SELECT setting_value FROM site_settings WHERE setting_key = 'content_version' LIMIT 1");
        $ver = $stmt->fetchColumn() ?: '1';
        json_response(['success' => true, 'version' => (string)$ver]);
        break;

    case 'projects':
        $category = trim($_GET['category'] ?? '');
        $search = trim($_GET['search'] ?? '');

        $sql = "SELECT * FROM projects WHERE status = 'published'";
        $params = [];
        if ($category !== '' && strtolower($category) !== 'all') {
            $sql .= ' AND category = ?';
            $params[] = $category;
        }
        if ($search !== '') {
            $sql .= ' AND (title LIKE ? OR summary LIKE ? OR tech_stack LIKE ? OR sector LIKE ?)';
            $like = '%' . $search . '%';
            array_push($params, $like, $like, $like, $like);
        }
        $sql .= ' ORDER BY sort_order ASC, id ASC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        json_response(['success' => true, 'data' => $stmt->fetchAll()]);
        break;

    case 'careers':
        $q = trim($_GET['q'] ?? '');
        $location = trim($_GET['location'] ?? '');
        $types = isset($_GET['types']) && $_GET['types'] !== '' ? explode(',', $_GET['types']) : [];
        $disciplines = isset($_GET['disciplines']) && $_GET['disciplines'] !== '' ? explode(',', $_GET['disciplines']) : [];

        $sql = "SELECT * FROM careers WHERE status = 'open'";
        $params = [];

        if ($q !== '') {
            $sql .= ' AND (title LIKE ? OR summary LIKE ? OR requirements LIKE ? OR department LIKE ?)';
            $like = '%' . $q . '%';
            array_push($params, $like, $like, $like, $like);
        }
        if ($location !== '') {
            $sql .= ' AND location LIKE ?';
            $params[] = '%' . $location . '%';
        }
        if (!empty($types)) {
            $placeholders = implode(',', array_fill(0, count($types), '?'));
            $sql .= " AND employment_type IN ($placeholders)";
            foreach ($types as $t) $params[] = trim($t);
        }
        if (!empty($disciplines)) {
            $placeholders = implode(',', array_fill(0, count($disciplines), '?'));
            $sql .= " AND discipline IN ($placeholders)";
            foreach ($disciplines as $d) $params[] = trim($d);
        }

        $sql .= ' ORDER BY created_at DESC, id DESC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        json_response(['success' => true, 'data' => $stmt->fetchAll()]);
        break;

    case 'team':
        $dept = trim($_GET['department'] ?? '');
        $q = trim($_GET['q'] ?? '');
        $sql = "SELECT * FROM team_members WHERE status = 'active'";
        $params = [];
        if ($dept !== '' && strtolower($dept) !== 'all') {
            $sql .= ' AND department = ?';
            $params[] = $dept;
        }
        if ($q !== '') {
            $sql .= ' AND (full_name LIKE ? OR role LIKE ? OR department LIKE ?)';
            $like = '%' . $q . '%';
            array_push($params, $like, $like, $like);
        }
        $sql .= ' ORDER BY sort_order ASC, id ASC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        json_response(['success' => true, 'data' => $stmt->fetchAll()]);
        break;

    case 'home_bundle':
        $slides = $pdo->query("SELECT * FROM hero_slides WHERE status = 'published' ORDER BY sort_order ASC, id ASC")->fetchAll();
        $pillars = $pdo->query("SELECT * FROM services WHERE status = 'published' AND category = 'pillar' ORDER BY sort_order ASC")->fetchAll();
        $flagships = $pdo->query("SELECT * FROM services WHERE status = 'published' AND category = 'flagship' ORDER BY sort_order ASC")->fetchAll();
        $featuredProjects = $pdo->query("SELECT * FROM projects WHERE status = 'published' ORDER BY featured DESC, sort_order ASC LIMIT 6")->fetchAll();
        $accolades = $pdo->query("SELECT * FROM accolades WHERE status = 'published' ORDER BY year DESC, sort_order ASC")->fetchAll();
        $openJobsCount = (int)$pdo->query("SELECT COUNT(*) FROM careers WHERE status = 'open'")->fetchColumn();
        $ver = $pdo->query("SELECT setting_value FROM site_settings WHERE setting_key = 'content_version'")->fetchColumn() ?: '1';

        json_response([
            'success' => true,
            'version' => (string)$ver,
            'data'    => [
                'slides'            => $slides,
                'pillars'           => $pillars,
                'flagships'         => $flagships,
                'featured_projects' => $featuredProjects,
                'accolades'         => $accolades,
                'open_jobs_count'   => $openJobsCount,
                'settings'          => load_settings($pdo),
            ],
        ]);
        break;

    default:
        json_response(['success' => false, 'message' => 'Unknown API action.'], 400);
}
