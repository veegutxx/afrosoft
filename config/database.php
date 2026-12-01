<?php
/**
 * Afrosoft Holdings — PDO MySQL Connection Singleton
 */

require_once __DIR__ . '/config.php';

class Database
{
    private static ?PDO $instance = null;

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                DB_HOST,
                DB_PORT,
                DB_NAME
            );

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                http_response_code(500);
                if (str_contains($_SERVER['REQUEST_URI'] ?? '', '/api/')) {
                    header('Content-Type: application/json');
                    echo json_encode([
                        'success' => false,
                        'message' => 'Database connection failed. Please verify MySQL configuration.',
                    ]);
                } else {
                    echo '<!doctype html><html><body style="font-family:sans-serif;padding:40px;color:#181b4c;">';
                    echo '<h2>Database Connection Error</h2><p>Unable to connect to MySQL database <code>' . htmlspecialchars(DB_NAME) . '</code>.</p>';
                    echo '</body></html>';
                }
                exit;
            }
        }

        return self::$instance;
    }
}
