<?php
// api.php - API para todas as operações AJAX do IPIL NEWS
require_once 'config.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$action = $_REQUEST['action'] ?? '';

switch ($action) {

    // ==================== AUTENTICAÇÃO ====================
    case 'login':
        $email = sanitize($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';
        if (!$email || !$senha) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Preencha todos os campos.']);
            exit;
        }
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND ativo = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($senha, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_nome'] = $user['nome'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_email']= $user['email'];
            $db->prepare("UPDATE users SET ultimo_login = NOW() WHERE id = ?")->execute([$user['id']]);
            echo json_encode(['sucesso' => true, 'role' => $user['role'], 'nome' => $user['nome']]);
        } else {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Email ou senha incorrectos.']);
        }
        break;

    case 'logout':
        session_destroy();
        echo json_encode(['sucesso' => true]);
        break;

    case 'registar':
        $nome   = sanitize($_POST['nome'] ?? '');
        $email  = sanitize($_POST['email'] ?? '');
        $senha  = $_POST['senha'] ?? '';
        $confirma = $_POST['confirma'] ?? '';
        if (!$nome || !$email || !$senha) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Preencha todos os campos.']);
            exit;
        }
        if ($senha !== $confirma) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'As senhas não coincidem.']);
            exit;
        }
        if (strlen($senha) < 6) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'A senha deve ter pelo menos 6 caracteres.']);
            exit;
        }
        $db = getDB();
        $check = $db->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Este email já está registado.']);
            exit;
        }
        $hash = password_hash($senha, PASSWORD_DEFAULT, ['cost' => HASH_COST]);
        $stmt = $db->prepare("INSERT INTO users (nome, email, password, role) VALUES (?, ?, ?, 'leitor')");
        $stmt->execute([$nome, $email, $hash]);
        echo json_encode(['sucesso' => true, 'mensagem' => 'Conta criada com sucesso!']);
        break;

    // ==================== PUBLICAÇÕES ====================
    case 'listar_publicacoes':
        $db = getDB();
        $tipo      = sanitize($_GET['tipo'] ?? '');
        $categoria = sanitize($_GET['categoria'] ?? '');
        $busca     = sanitize($_GET['busca'] ?? '');
        $pagina    = max(1, intval($_GET['pagina'] ?? 1));
        $por_pagina = 9;
        $offset = ($pagina - 1) * $por_pagina;

        $where = ["p.publicado = 1"];
        $params = [];
        if ($tipo) { $where[] = "p.tipo = ?"; $params[] = $tipo; }
        if ($categoria) { $where[] = "c.slug = ?"; $params[] = $categoria; }
        if ($busca) { $where[] = "(p.titulo LIKE ? OR p.resumo LIKE ?)"; $params[] = "%$busca%"; $params[] = "%$busca%"; }
        $whereStr = implode(' AND ', $where);

        $total = $db->prepare("SELECT COUNT(*) FROM publicacoes p LEFT JOIN categorias c ON p.categoria_id = c.id WHERE $whereStr");
        $total->execute($params);
        $totalRegistos = $total->fetchColumn();

        $stmt = $db->prepare("SELECT p.*, c.nome as categoria_nome, c.cor as categoria_cor, u.nome as autor_nome 
                               FROM publicacoes p 
                               LEFT JOIN categorias c ON p.categoria_id = c.id 
                               LEFT JOIN users u ON p.autor_id = u.id 
                               WHERE $whereStr 
                               ORDER BY p.destaque DESC, p.criado_em DESC 
                               LIMIT $por_pagina OFFSET $offset");
        $stmt->execute($params);
        $publicacoes = $stmt->fetchAll();

        echo json_encode([
            'sucesso' => true,
            'publicacoes' => $publicacoes,
            'total' => intval($totalRegistos),
            'pagina' => $pagina,
            'total_paginas' => ceil($totalRegistos / $por_pagina)
        ]);
        break;

    case 'obter_publicacao':
        $db = getDB();
        $slug = sanitize($_GET['slug'] ?? '');
        $id   = intval($_GET['id'] ?? 0);
        if ($slug) {
            $stmt = $db->prepare("SELECT p.*, c.nome as categoria_nome, c.cor as categoria_cor, c.slug as categoria_slug, u.nome as autor_nome 
                                   FROM publicacoes p 
                                   LEFT JOIN categorias c ON p.categoria_id = c.id 
                                   LEFT JOIN users u ON p.autor_id = u.id 
                                   WHERE p.slug = ? AND p.publicado = 1");
            $stmt->execute([$slug]);
        } else {
            $stmt = $db->prepare("SELECT p.*, c.nome as categoria_nome, c.cor as categoria_cor, c.slug as categoria_slug, u.nome as autor_nome 
                                   FROM publicacoes p 
                                   LEFT JOIN categorias c ON p.categoria_id = c.id 
                                   LEFT JOIN users u ON p.autor_id = u.id 
                                   WHERE p.id = ? AND p.publicado = 1");
            $stmt->execute([$id]);
        }
        $pub = $stmt->fetch();
        if ($pub) {
            $db->prepare("UPDATE publicacoes SET visualizacoes = visualizacoes + 1 WHERE id = ?")->execute([$pub['id']]);
            echo json_encode(['sucesso' => true, 'publicacao' => $pub]);
        } else {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Publicação não encontrada.']);
        }
        break;

    case 'publicacoes_destaque':
        $db = getDB();
        $stmt = $db->prepare("SELECT p.*, c.nome as categoria_nome, c.cor as categoria_cor, u.nome as autor_nome 
                               FROM publicacoes p 
                               LEFT JOIN categorias c ON p.categoria_id = c.id 
                               LEFT JOIN users u ON p.autor_id = u.id 
                               WHERE p.publicado = 1 AND p.destaque = 1 
                               ORDER BY p.criado_em DESC LIMIT 5");
        $stmt->execute();
        echo json_encode(['sucesso' => true, 'publicacoes' => $stmt->fetchAll()]);
        break;

    case 'publicacoes_recentes':
        $db = getDB();
        $tipo = sanitize($_GET['tipo'] ?? '');
        $limite = min(10, intval($_GET['limite'] ?? 6));
        $where = "p.publicado = 1";
        $params = [];
        if ($tipo) { $where .= " AND p.tipo = ?"; $params[] = $tipo; }
        $stmt = $db->prepare("SELECT p.*, c.nome as categoria_nome, c.cor as categoria_cor, u.nome as autor_nome 
                               FROM publicacoes p 
                               LEFT JOIN categorias c ON p.categoria_id = c.id 
                               LEFT JOIN users u ON p.autor_id = u.id 
                               WHERE $where ORDER BY p.criado_em DESC LIMIT $limite");
        $stmt->execute($params);
        echo json_encode(['sucesso' => true, 'publicacoes' => $stmt->fetchAll()]);
        break;

    case 'guardar_publicacao':
        requireEditor();
        $db = getDB();
        $id        = intval($_POST['id'] ?? 0);
        $titulo    = sanitize($_POST['titulo'] ?? '');
        $resumo    = sanitize($_POST['resumo'] ?? '');
        $conteudo  = $_POST['conteudo'] ?? '';
        $tipo      = sanitize($_POST['tipo'] ?? 'noticia');
        $cat_id    = intval($_POST['categoria_id'] ?? 0) ?: null;
        $destaque  = intval($_POST['destaque'] ?? 0);
        $publicado = intval($_POST['publicado'] ?? 1);
        $data_ev   = sanitize($_POST['data_evento'] ?? '') ?: null;
        $local_ev  = sanitize($_POST['local_evento'] ?? '') ?: null;

        if (!$titulo || !$conteudo) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Título e conteúdo são obrigatórios.']);
            exit;
        }

        $imagem = null;
        if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
            $imagem = uploadImage($_FILES['imagem'], 'pub');
        }

        if ($id > 0) {
            $sql = "UPDATE publicacoes SET titulo=?, resumo=?, conteudo=?, tipo=?, categoria_id=?, destaque=?, publicado=?, data_evento=?, local_evento=?";
            $params = [$titulo, $resumo, $conteudo, $tipo, $cat_id, $destaque, $publicado, $data_ev, $local_ev];
            if ($imagem) { $sql .= ", imagem=?"; $params[] = $imagem; }
            $sql .= " WHERE id=?"; $params[] = $id;
            $db->prepare($sql)->execute($params);
            echo json_encode(['sucesso' => true, 'mensagem' => 'Publicação actualizada.']);
        } else {
            $slug = generateSlug($titulo);
            $orig = $slug; $i = 1;
            while (true) {
                $c = $db->prepare("SELECT id FROM publicacoes WHERE slug = ?");
                $c->execute([$slug]);
                if (!$c->fetch()) break;
                $slug = $orig . '-' . $i++;
            }
            $stmt = $db->prepare("INSERT INTO publicacoes (titulo, slug, resumo, conteudo, tipo, categoria_id, autor_id, destaque, publicado, imagem, data_evento, local_evento) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
            $stmt->execute([$titulo, $slug, $resumo, $conteudo, $tipo, $cat_id, $_SESSION['user_id'], $destaque, $publicado, $imagem, $data_ev, $local_ev]);
            echo json_encode(['sucesso' => true, 'mensagem' => 'Publicação criada com sucesso.', 'id' => $db->lastInsertId()]);
        }
        break;

    case 'eliminar_publicacao':
        requireAdmin();
        $db = getDB();
        $id = intval($_POST['id'] ?? 0);
        if (!$id) { echo json_encode(['sucesso' => false, 'mensagem' => 'ID inválido.']); exit; }
        $db->prepare("DELETE FROM publicacoes WHERE id = ?")->execute([$id]);
        echo json_encode(['sucesso' => true, 'mensagem' => 'Publicação eliminada.']);
        break;

    // ==================== CATEGORIAS ====================
    case 'listar_categorias':
        $db = getDB();
        $stmt = $db->query("SELECT c.*, COUNT(p.id) as total_pubs FROM categorias c LEFT JOIN publicacoes p ON c.id = p.categoria_id AND p.publicado = 1 GROUP BY c.id ORDER BY c.nome");
        echo json_encode(['sucesso' => true, 'categorias' => $stmt->fetchAll()]);
        break;

    // ==================== UTILIZADORES (ADMIN) ====================
    case 'listar_usuarios':
        requireAdmin();
        $db = getDB();
        $busca = sanitize($_GET['busca'] ?? '');
        $where = "1=1";
        $params = [];
        if ($busca) { $where .= " AND (nome LIKE ? OR email LIKE ?)"; $params[] = "%$busca%"; $params[] = "%$busca%"; }
        $stmt = $db->prepare("SELECT id, nome, email, role, data_registo, ultimo_login, ativo FROM users WHERE $where ORDER BY data_registo DESC");
        $stmt->execute($params);
        echo json_encode(['sucesso' => true, 'usuarios' => $stmt->fetchAll()]);
        break;

    case 'alterar_role':
        requireAdmin();
        $db = getDB();
        $id   = intval($_POST['id'] ?? 0);
        $role = sanitize($_POST['role'] ?? '');
        if (!in_array($role, ['admin', 'editor', 'leitor'])) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Role inválido.']); exit;
        }
        if ($id === intval($_SESSION['user_id'])) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Não pode alterar o seu próprio role.']); exit;
        }
        $db->prepare("UPDATE users SET role = ? WHERE id = ?")->execute([$role, $id]);
        echo json_encode(['sucesso' => true, 'mensagem' => 'Role actualizado.']);
        break;

    case 'toggle_usuario':
        requireAdmin();
        $db = getDB();
        $id = intval($_POST['id'] ?? 0);
        if ($id === intval($_SESSION['user_id'])) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Não pode desactivar a sua própria conta.']); exit;
        }
        $db->prepare("UPDATE users SET ativo = NOT ativo WHERE id = ?")->execute([$id]);
        echo json_encode(['sucesso' => true, 'mensagem' => 'Estado do utilizador alterado.']);
        break;

    case 'eliminar_usuario':
        requireAdmin();
        $db = getDB();
        $id = intval($_POST['id'] ?? 0);
        if ($id === intval($_SESSION['user_id'])) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Não pode eliminar a sua própria conta.']); exit;
        }
        $db->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
        echo json_encode(['sucesso' => true, 'mensagem' => 'Utilizador eliminado.']);
        break;

    // ==================== ESTATÍSTICAS (ADMIN) ====================
    case 'estatisticas':
        requireAdmin();
        $db = getDB();
        $stats = [];
        $stats['total_pubs']    = $db->query("SELECT COUNT(*) FROM publicacoes WHERE publicado=1")->fetchColumn();
        $stats['total_users']   = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
        $stats['total_views']   = $db->query("SELECT SUM(visualizacoes) FROM publicacoes")->fetchColumn();
        $stats['total_eventos'] = $db->query("SELECT COUNT(*) FROM publicacoes WHERE tipo='evento' AND publicado=1")->fetchColumn();
        $stats['por_tipo']      = $db->query("SELECT tipo, COUNT(*) as total FROM publicacoes WHERE publicado=1 GROUP BY tipo")->fetchAll();
        $stats['recentes']      = $db->query("SELECT titulo, tipo, criado_em, visualizacoes FROM publicacoes ORDER BY criado_em DESC LIMIT 5")->fetchAll();
        echo json_encode(['sucesso' => true, 'stats' => $stats]);
        break;

    // ==================== SESSÃO ====================
    case 'sessao':
        if (isLoggedIn()) {
            echo json_encode([
                'logado' => true,
                'id'     => $_SESSION['user_id'],
                'nome'   => $_SESSION['user_nome'],
                'role'   => $_SESSION['user_role'],
                'email'  => $_SESSION['user_email']
            ]);
        } else {
            echo json_encode(['logado' => false]);
        }
        break;

    default:
        echo json_encode(['sucesso' => false, 'mensagem' => 'Acção desconhecida.']);
        break;
}
?>
