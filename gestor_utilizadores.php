<?php
/**
 * GESTOR DE UTILIZADORES E PASSWORDS
 * IPIL NEWS - Visualização e Gestão de Utilizadores
 * ⚠️ IMPORTANTE: As passwords estão hasheadas com bcrypt por segurança
 */

require_once 'config.php';

// Verificar se está logado como admin
/* if (!isLoggedIn() || !isAdmin()) {
    die('Acesso negado. Apenas administradores podem aceder a este painel.');
} */

$message = '';
$action = $_GET['action'] ?? '';

// Ação: Reset de password
if ($_POST['reset_password'] ?? false) {
    $user_id = intval($_POST['user_id'] ?? 0);
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($user_id && $new_password && $confirm_password) {
        if ($new_password === $confirm_password) {
            if (strlen($new_password) >= 6) {
                try {
                    $db = getDB();
                    $hash = password_hash($new_password, PASSWORD_BCRYPT, ['cost' => HASH_COST]);
                    $db->prepare("UPDATE users SET password = ? WHERE id = ?")
                        ->execute([$hash, $user_id]);
                    $message = '<div class="alert alert-success">✅ Password redefinida com sucesso!</div>';
                } catch (Exception $e) {
                    $message = '<div class="alert alert-danger">❌ Erro: ' . $e->getMessage() . '</div>';
                }
            } else {
                $message = '<div class="alert alert-warning">⚠️ A password deve ter no mínimo 6 caracteres.</div>';
            }
        } else {
            $message = '<div class="alert alert-warning">⚠️ As passwords não coincidem.</div>';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="pt-AO">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestor de Utilizadores - IPIL NEWS</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .header {
            background: white;
            padding: 30px;
            border-radius: 12px 12px 0 0;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 0;
        }
        .header h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 10px;
        }
        .header p {
            color: #666;
            font-size: 14px;
        }
        .content {
            background: white;
            padding: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .alert {
            padding: 15px 20px;
            border-radius: 6px;
            margin-bottom: 20px;
            border-left: 4px solid;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left-color: #28a745;
        }
        .alert-warning {
            background: #fff3cd;
            color: #856404;
            border-left-color: #ffc107;
        }
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border-left-color: #dc3545;
        }
        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border-left-color: #17a2b8;
        }
        .users-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .users-table thead {
            background: #667eea;
            color: white;
        }
        .users-table th {
            padding: 12px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
        }
        .users-table td {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
            font-size: 13px;
        }
        .users-table tr:hover {
            background: #f9f9f9;
        }
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .badge-admin {
            background: #dc3545;
            color: white;
        }
        .badge-editor {
            background: #007bff;
            color: white;
        }
        .badge-leitor {
            background: #6c757d;
            color: white;
        }
        .badge-ativo {
            background: #28a745;
            color: white;
        }
        .badge-inativo {
            background: #dc3545;
            color: white;
        }
        .hash-display {
            font-family: 'Courier New', monospace;
            font-size: 11px;
            background: #f5f5f5;
            padding: 6px 8px;
            border-radius: 3px;
            word-break: break-all;
            max-width: 250px;
            color: #555;
        }
        .btn {
            display: inline-block;
            padding: 8px 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
            margin: 2px;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #5568d3;
        }
        .btn-danger {
            background: #dc3545;
        }
        .btn-danger:hover {
            background: #c82333;
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
        }
        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }
        .modal-header {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            font-family: monospace;
        }
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .modal-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .modal-actions button {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
        }
        .modal-actions .btn-primary {
            background: #667eea;
            color: white;
        }
        .modal-actions .btn-cancel {
            background: #e0e0e0;
            color: #333;
        }
        .info-box {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            border-left: 4px solid #17a2b8;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            color: #0c5460;
            font-size: 13px;
            line-height: 1.6;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
        .stat-card .value {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        .stat-card .label {
            font-size: 13px;
            opacity: 0.9;
        }
        .footer {
            background: white;
            padding: 20px;
            border-radius: 0 0 12px 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>👥 Gestor de Utilizadores</h1>
            <p>Visualize, gerencie e redefina passwords dos utilizadores do IPIL NEWS</p>
        </div>

        <div class="content">
            <?php echo $message; ?>

            <div class="info-box">
                <strong>🔐 Segurança:</strong> As passwords estão armazenadas com hash bcrypt (one-way encryption). 
                Isto significa que mesmo que alguém aceda à base de dados, não consegue ver as passwords originais. 
                Você apenas pode <strong>redefinir</strong> passwords, não recuperá-las.
            </div>

            <?php
            $db = getDB();
            
            // Estatísticas
            $stats_admin = $db->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
            $stats_editor = $db->query("SELECT COUNT(*) FROM users WHERE role = 'editor'")->fetchColumn();
            $stats_leitor = $db->query("SELECT COUNT(*) FROM users WHERE role = 'leitor'")->fetchColumn();
            $stats_total = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
            ?>

            <div class="stats">
                <div class="stat-card">
                    <div class="value"><?= $stats_total ?></div>
                    <div class="label">Total de Utilizadores</div>
                </div>
                <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <div class="value"><?= $stats_admin ?></div>
                    <div class="label">Administradores</div>
                </div>
                <div class="stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <div class="value"><?= $stats_editor ?></div>
                    <div class="label">Editores</div>
                </div>
                <div class="stat-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                    <div class="value"><?= $stats_leitor ?></div>
                    <div class="label">Leitores</div>
                </div>
            </div>

            <h2 style="margin: 30px 0 20px; font-size: 18px; color: #333;">📋 Lista de Utilizadores</h2>

            <table class="users-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Papel</th>
                        <th>Status</th>
                        <th>Password Hash</th>
                        <th>Registado em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $db->query("SELECT * FROM users ORDER BY id DESC");
                    $users = $stmt->fetchAll();

                    if (empty($users)) {
                        echo '<tr><td colspan="8" style="text-align:center;padding:20px;color:#999;">Nenhum utilizador encontrado.</td></tr>';
                    } else {
                        foreach ($users as $user) {
                            $password_hash = $user['password'];
                            $hash_display = substr($password_hash, 0, 20) . '...';
                            $role_badge = "badge-" . $user['role'];
                            $status_badge = $user['ativo'] ? "badge-ativo" : "badge-inativo";
                            $status_text = $user['ativo'] ? "Activo" : "Inactivo";
                            
                            echo '<tr>';
                            echo '<td><strong>#' . $user['id'] . '</strong></td>';
                            echo '<td>' . htmlspecialchars($user['nome']) . '</td>';
                            echo '<td><code style="background:#f5f5f5;padding:3px 6px;border-radius:3px;font-size:11px;">' . htmlspecialchars($user['email']) . '</code></td>';
                            echo '<td><span class="badge ' . $role_badge . '">' . strtoupper($user['role']) . '</span></td>';
                            echo '<td><span class="badge ' . $status_badge . '">' . $status_text . '</span></td>';
                            echo '<td><div class="hash-display" title="' . htmlspecialchars($password_hash) . '">' . $hash_display . '</div></td>';
                            echo '<td>' . (new DateTime($user['data_registo']))->format('d/m/Y H:i') . '</td>';
                            echo '<td>';
                            echo '<button class="btn" onclick="openResetModal(' . $user['id'] . ', \'' . htmlspecialchars($user['nome']) . '\')">🔐 Reset Password</button>';
                            echo '</td>';
                            echo '</tr>';
                        }
                    }
                    ?>
                </tbody>
            </table>

            <h2 style="margin: 30px 0 20px; font-size: 18px; color: #333;">🧪 Informações de Hash</h2>
            
            <div class="info-box">
                <strong>O que é um Hash bcrypt?</strong><br><br>
                Um hash bcrypt é uma função de criptografia de uma única via (one-way). Isto significa:
                <ul style="margin-left: 20px; margin-top: 10px;">
                    <li>✅ A password original é convertida num string longo e aleatório</li>
                    <li>✅ Este string é diferente cada vez (mesmo password igual gera hashes diferentes)</li>
                    <li>❌ Impossível converter de volta para a password original</li>
                    <li>✅ Para verificar: comparamos password digitada com o hash armazenado</li>
                </ul>
                <br>
                <strong>Comprimento:</strong> Os hashes bcrypt têm sempre 60 caracteres (começam com "$2y$" ou "$2a$")<br>
                <strong>Cost Factor:</strong> Configurado em config.php (HASH_COST = 10) para aumentar a segurança
            </div>

        </div>

        <div class="footer">
            <p>🔐 Painel Seguro de Gestão de Utilizadores - IPIL NEWS © 2025</p>
            <p><a href="index.html" style="color: #667eea; text-decoration: none;">← Voltar ao portal</a></p>
        </div>
    </div>

    <!-- Modal de Reset de Password -->
    <div id="resetModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">🔐 Redefinir Password</div>
            
            <form method="POST">
                <input type="hidden" name="reset_password" value="1">
                <input type="hidden" name="user_id" id="modalUserId" value="">

                <div class="form-group">
                    <label>Utilizador:</label>
                    <input type="text" id="modalUserName" readonly style="background:#f5f5f5;">
                </div>

                <div class="form-group">
                    <label>Nova Password:</label>
                    <input type="password" name="new_password" id="newPassword" placeholder="Mínimo 6 caracteres" required>
                </div>

                <div class="form-group">
                    <label>Confirmar Password:</label>
                    <input type="password" name="confirm_password" id="confirmPassword" placeholder="Repetir password" required>
                </div>

                <div class="form-group" style="background: #fff3cd; padding: 12px; border-radius: 4px; border-left: 3px solid #ffc107;">
                    <strong>⚠️ Atenção:</strong> O utilizador receberá a nova password apenas se informado manualmente. 
                    Certifique-se de comunicar a nova password ao utilizador de forma segura.
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn-cancel" onclick="closeResetModal()">Cancelar</button>
                    <button type="submit" class="btn-primary">Redefinir Password</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openResetModal(userId, userName) {
            document.getElementById('modalUserId').value = userId;
            document.getElementById('modalUserName').value = userName;
            document.getElementById('newPassword').value = '';
            document.getElementById('confirmPassword').value = '';
            document.getElementById('resetModal').classList.add('show');
        }

        function closeResetModal() {
            document.getElementById('resetModal').classList.remove('show');
        }

        // Fechar modal ao clicar fora
        window.onclick = function(event) {
            const modal = document.getElementById('resetModal');
            if (event.target === modal) {
                modal.classList.remove('show');
            }
        }

        // Gerar password aleatória
        function generatePassword(length = 12) {
            const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*';
            let password = '';
            for (let i = 0; i < length; i++) {
                password += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            return password;
        }
    </script>
</body>
</html>
