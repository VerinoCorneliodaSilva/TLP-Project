<?php
// config.php - Configurações gerais do IPIL NEWS

// Configurações da base de dados
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Altere para o seu utilizador MySQL
define('DB_PASS', '@12345@');            // Altere para a sua senha MySQL
define('DB_NAME', 'ipil_news_portal');
define('DB_CHARSET', 'utf8mb4');

// Configurações do site
define('SITE_URL', 'http://localhost/TLP-Projetos/ipil_news_portal');  // Altere para o seu URL
define('SITE_NAME', 'IPIL NEWS');
define('SITE_DESC', 'Portal de Notícias do Instituto Politécnico Industrial de Luanda');

// Configurações de sessão
define('SESSION_TIMEOUT', 3600); // 1 hora em segundos

// Configurações de upload
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);

// Configurações de segurança
define('HASH_COST', 10);

// Iniciar sessão
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Conexão à base de dados
function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die(json_encode(['erro' => 'Erro de conexão à base de dados: ' . $e->getMessage()]));
        }
    }
    return $pdo;
}

// Funções de autenticação
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function isAdmin() {
    return isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function isEditor() {
    return isLoggedIn() && isset($_SESSION['user_role']) && 
           in_array($_SESSION['user_role'], ['admin', 'editor']);
}

function getCurrentUser() {
    if (!isLoggedIn()) return null;
    $db = getDB();
    $stmt = $db->prepare("SELECT id, nome, email, role, avatar FROM users WHERE id = ? AND ativo = 1");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/login.php');
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: ' . SITE_URL . '/index.php?erro=acesso_negado');
        exit;
    }
}

function requireEditor() {
    requireLogin();
    if (!isEditor()) {
        header('Location: ' . SITE_URL . '/index.php?erro=acesso_negado');
        exit;
    }
}

// Funções de segurança
function sanitize($str) {
    return htmlspecialchars(strip_tags(trim($str)), ENT_QUOTES, 'UTF-8');
}

function generateSlug($text) {
    $text = mb_strtolower($text, 'UTF-8');
    $map = ['á'=>'a','à'=>'a','â'=>'a','ã'=>'a','ä'=>'a','é'=>'e','è'=>'e','ê'=>'e','ë'=>'e',
            'í'=>'i','ì'=>'i','î'=>'i','ï'=>'i','ó'=>'o','ò'=>'o','ô'=>'o','õ'=>'o','ö'=>'o',
            'ú'=>'u','ù'=>'u','û'=>'u','ü'=>'u','ç'=>'c','ñ'=>'n'];
    $text = strtr($text, $map);
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

function uploadImage($file, $prefix = 'img') {
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }
    if ($file['error'] !== UPLOAD_ERR_OK) return null;
    if ($file['size'] > MAX_FILE_SIZE) return null;
    if (!in_array($file['type'], ALLOWED_TYPES)) return null;

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = $prefix . '_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
    $filepath = UPLOAD_DIR . $filename;

    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return $filename;
    }
    return null;
}

// Função para formatar datas em português
function formatDate($date, $formato = 'completo') {
    if (!$date) return '';
    $timestamp = strtotime($date);
    $meses = ['Janeiro','Fevereiro','Março','Abril','Maio','Junho',
              'Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'];
    $mes = $meses[date('n', $timestamp) - 1];
    if ($formato === 'completo') {
        return date('d', $timestamp) . ' de ' . $mes . ' de ' . date('Y', $timestamp);
    } elseif ($formato === 'curto') {
        return date('d/m/Y', $timestamp);
    }
    return date('d/m/Y H:i', $timestamp);
}
?>
