<?php
// upload.php - Gestão de uploads de imagens
require_once 'config.php';
requireEditor();

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Método não permitido.']);
    exit;
}

if (!isset($_FILES['ficheiro']) || $_FILES['ficheiro']['error'] !== UPLOAD_ERR_OK) {
    $erros = [
        UPLOAD_ERR_INI_SIZE   => 'O ficheiro excede o tamanho máximo do servidor.',
        UPLOAD_ERR_FORM_SIZE  => 'O ficheiro excede o tamanho máximo do formulário.',
        UPLOAD_ERR_PARTIAL    => 'O ficheiro foi enviado parcialmente.',
        UPLOAD_ERR_NO_FILE    => 'Nenhum ficheiro foi enviado.',
        UPLOAD_ERR_NO_TMP_DIR => 'Pasta temporária não encontrada.',
        UPLOAD_ERR_CANT_WRITE => 'Erro ao escrever o ficheiro.',
    ];
    $erro = $_FILES['ficheiro']['error'] ?? UPLOAD_ERR_NO_FILE;
    echo json_encode(['sucesso' => false, 'mensagem' => $erros[$erro] ?? 'Erro desconhecido.']);
    exit;
}

$ficheiro = $_FILES['ficheiro'];

// Verificar tamanho
if ($ficheiro['size'] > MAX_FILE_SIZE) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'O ficheiro é demasiado grande. Máximo: 5MB.']);
    exit;
}

// Verificar tipo MIME real (não apenas a extensão)
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $ficheiro['tmp_name']);
finfo_close($finfo);

$tiposPermitidos = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
if (!in_array($mimeType, $tiposPermitidos)) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Tipo de ficheiro não permitido. Use JPG, PNG, GIF ou WebP.']);
    exit;
}

// Criar pasta de uploads se não existir
if (!is_dir(UPLOAD_DIR)) {
    if (!mkdir(UPLOAD_DIR, 0755, true)) {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Não foi possível criar a pasta de uploads.']);
        exit;
    }
}

// Gerar nome único
$extensoes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
$ext = $extensoes[$mimeType];
$nome = 'upload_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
$caminho = UPLOAD_DIR . $nome;

if (!move_uploaded_file($ficheiro['tmp_name'], $caminho)) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao mover o ficheiro.']);
    exit;
}

echo json_encode([
    'sucesso'  => true,
    'ficheiro' => $nome,
    'url'      => UPLOAD_URL . $nome,
    'mensagem' => 'Ficheiro enviado com sucesso.'
]);
?>
