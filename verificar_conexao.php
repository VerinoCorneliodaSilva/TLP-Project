<?php
/**
 * VERIFICADOR DE CONEXÃO - IPIL NEWS
 * Script para testar a conexão com a base de dados
 */

// Incluir configurações
require_once 'config.php';

// Estilos CSS inline
?>
<!DOCTYPE html>
<html lang="pt-AO">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificador de Conexão - IPIL NEWS</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 700px;
            width: 100%;
            padding: 40px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .header p {
            color: #666;
            font-size: 14px;
        }

        .test-group {
            margin-bottom: 25px;
        }

        .test-item {
            background: #f8f9fa;
            border-left: 4px solid #ddd;
            padding: 15px;
            margin-bottom: 12px;
            border-radius: 6px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .test-item.success {
            border-left-color: #28a745;
            background: #d4edda;
        }

        .test-item.error {
            border-left-color: #dc3545;
            background: #f8d7da;
        }

        .test-item.warning {
            border-left-color: #ffc107;
            background: #fff3cd;
        }

        .test-icon {
            font-size: 20px;
            min-width: 24px;
            text-align: center;
        }

        .test-content {
            flex: 1;
        }

        .test-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 4px;
        }

        .test-message {
            font-size: 13px;
            color: #666;
            line-height: 1.4;
        }

        .test-item.success .test-message {
            color: #155724;
        }

        .test-item.error .test-message {
            color: #721c24;
        }

        .test-item.warning .test-message {
            color: #856404;
        }

        .test-title {
            font-size: 16px;
            font-weight: 700;
            color: #333;
            margin-top: 25px;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e9ecef;
        }

        .details-box {
            background: #f1f3f5;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 12px;
            margin-top: 12px;
            font-size: 12px;
            font-family: 'Courier New', monospace;
            overflow-x: auto;
            color: #495057;
        }

        .summary {
            background: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 15px;
            border-radius: 6px;
            margin-top: 30px;
        }

        .summary-title {
            font-weight: 700;
            color: #1565c0;
            margin-bottom: 8px;
        }

        .summary-text {
            color: #0d47a1;
            font-size: 14px;
            line-height: 1.5;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #999;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔍 Verificador de Conexão</h1>
            <p>IPIL NEWS - Teste de Configuração da Base de Dados</p>
        </div>

        <!-- CONFIGURAÇÕES DO SERVIDOR -->
        <div class="test-title">⚙️ Configurações do Servidor</div>

        <?php
        // Teste 1: Versão PHP
        $php_version = phpversion();
        $php_ok = version_compare($php_version, '7.4.0', '>=');
        ?>
        <div class="test-item <?= $php_ok ? 'success' : 'warning' ?>">
            <div class="test-icon"><?= $php_ok ? '✅' : '⚠️' ?></div>
            <div class="test-content">
                <div class="test-label">Versão do PHP</div>
                <div class="test-message">
                    PHP <?= $php_version ?> (Mínimo: 7.4.0)
                </div>
            </div>
        </div>

        <?php
        // Teste 2: Extensão MySQLi/PDO
        $pdo_ok = extension_loaded('pdo_mysql');
        ?>
        <div class="test-item <?= $pdo_ok ? 'success' : 'error' ?>">
            <div class="test-icon"><?= $pdo_ok ? '✅' : '❌' ?></div>
            <div class="test-content">
                <div class="test-label">Extensão PDO MySQL</div>
                <div class="test-message">
                    <?= $pdo_ok ? 'Instalada e ativa' : 'NÃO encontrada - Será impossível conectar à base de dados!' ?>
                </div>
            </div>
        </div>

        <!-- CONFIGURAÇÕES DA BASE DE DADOS -->
        <div class="test-title">🗄️ Base de Dados</div>

        <?php
        // Teste 3: Configurações definidas
        $config_ok = defined('DB_HOST') && defined('DB_NAME') && defined('DB_USER');
        ?>
        <div class="test-item <?= $config_ok ? 'success' : 'error' ?>">
            <div class="test-icon"><?= $config_ok ? '✅' : '❌' ?></div>
            <div class="test-content">
                <div class="test-label">Configurações Carregadas</div>
                <div class="test-message">
                    <?= $config_ok ? 'Todas as constantes estão definidas' : 'Erro ao carregar configurações de config.php' ?>
                </div>
            </div>
        </div>

        <?php if ($config_ok) { ?>
            <div class="details-box">
                <strong>Detalhes da Configuração:</strong><br>
                Host: <?= htmlspecialchars(DB_HOST) ?><br>
                Base de Dados: <?= htmlspecialchars(DB_NAME) ?><br>
                Utilizador: <?= htmlspecialchars(DB_USER) ?><br>
                URL do Site: <?= htmlspecialchars(SITE_URL) ?>
            </div>
        <?php } ?>

        <!-- TESTE DE CONEXÃO -->
        <div class="test-title">🔗 Conexão à Base de Dados</div>

        <?php
        $connection_ok = false;
        $connection_message = '';
        $tables_info = [];

        if ($config_ok && $pdo_ok) {
            try {
                $db = getDB();
                $connection_ok = true;
                $connection_message = 'Conexão estabelecida com sucesso!';

                // Obter informações das tabelas
                $result = $db->query("SELECT table_name FROM information_schema.tables WHERE table_schema = '" . DB_NAME . "'");
                $tables_info = $result->fetchAll(PDO::FETCH_COLUMN);

            } catch (Exception $e) {
                $connection_ok = false;
                $connection_message = $e->getMessage();
            }
        } else {
            $connection_message = 'Não foi possível testar a conexão. Verifique as configurações.';
        }
        ?>

        <div class="test-item <?= $connection_ok ? 'success' : 'error' ?>">
            <div class="test-icon"><?= $connection_ok ? '✅' : '❌' ?></div>
            <div class="test-content">
                <div class="test-label">Teste de Conexão</div>
                <div class="test-message">
                    <?= htmlspecialchars($connection_message) ?>
                </div>
            </div>
        </div>

        <?php if ($connection_ok && !empty($tables_info)) { ?>
            <div class="details-box">
                <strong>Tabelas Encontradas (<?= count($tables_info) ?>):</strong><br>
                <?php foreach ($tables_info as $table) { ?>
                    📊 <strong><?= htmlspecialchars($table) ?></strong><br>
                <?php } ?>
            </div>
        <?php } ?>

        <!-- TESTE DE DADOS -->
        <?php if ($connection_ok) { ?>
            <div class="test-title">📋 Dados na Base de Dados</div>

            <?php
            // Contar utilizadores
            $users_count = 0;
            $pubs_count = 0;
            $cats_count = 0;

            try {
                $result = $db->query("SELECT COUNT(*) as total FROM users");
                $users_count = $result->fetch()['total'];

                $result = $db->query("SELECT COUNT(*) as total FROM publicacoes");
                $pubs_count = $result->fetch()['total'];

                $result = $db->query("SELECT COUNT(*) as total FROM categorias");
                $cats_count = $result->fetch()['total'];
            } catch (Exception $e) {
                // Continuar se houver erro
            }
            ?>

            <div class="test-item success">
                <div class="test-icon">👥</div>
                <div class="test-content">
                    <div class="test-label">Utilizadores</div>
                    <div class="test-message">
                        <strong><?= $users_count ?></strong> utilizador(es) registado(s)
                    </div>
                </div>
            </div>

            <div class="test-item success">
                <div class="test-icon">📰</div>
                <div class="test-content">
                    <div class="test-label">Publicações</div>
                    <div class="test-message">
                        <strong><?= $pubs_count ?></strong> publicação(ões) na base de dados
                    </div>
                </div>
            </div>

            <div class="test-item success">
                <div class="test-icon">🏷️</div>
                <div class="test-content">
                    <div class="test-label">Categorias</div>
                    <div class="test-message">
                        <strong><?= $cats_count ?></strong> categoria(s) disponível(is)
                    </div>
                </div>
            </div>

            <div class="details-box">
                <strong>Verificação de Tabelas Principais:</strong><br>
                Tabela 'users': <?= in_array('users', $tables_info) ? '✅ Existe' : '❌ Não encontrada' ?><br>
                Tabela 'publicacoes': <?= in_array('publicacoes', $tables_info) ? '✅ Existe' : '❌ Não encontrada' ?><br>
                Tabela 'categorias': <?= in_array('categorias', $tables_info) ? '✅ Existe' : '❌ Não encontrada' ?><br>
                Tabela 'comentarios': <?= in_array('comentarios', $tables_info) ? '✅ Existe' : '❌ Não encontrada' ?><br>
                Tabela 'configuracoes': <?= in_array('configuracoes', $tables_info) ? '✅ Existe' : '❌ Não encontrada' ?>
            </div>
        <?php } ?>

        <!-- RESUMO FINAL -->
        <?php
        $status = 'success';
        $status_text = '✅ TUDO CERTO!';
        $status_message = 'A base de dados está configurada e funcionando normalmente. Você pode começar a usar o IPIL NEWS.';

        if (!$connection_ok) {
            $status = 'error';
            $status_text = '❌ ERRO NA CONEXÃO';
            $status_message = 'Não foi possível conectar à base de dados. Verifique as credenciais em config.php e certifique-se que o MySQL está em execução.';
        } elseif (!$php_ok) {
            $status = 'warning';
            $status_text = '⚠️ AVISO';
            $status_message = 'A versão do PHP está abaixo da recomendada. O sistema pode não funcionar corretamente.';
        }
        ?>

        <div class="summary">
            <div class="summary-title"><?= $status_text ?></div>
            <div class="summary-text"><?= $status_message ?></div>
        </div>

        <div class="footer">
            <p>🔍 Verificação realizada em: <strong><?= date('d/m/Y H:i:s') ?></strong></p>
            <p>IPIL NEWS © 2025</p>
        </div>
    </div>
</body>
</html>
