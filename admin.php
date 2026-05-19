<?php
// admin.php - Verificação de acesso ao painel (camada extra de segurança)
require_once 'config.php';

// Verificar se está logado
if (!isLoggedIn()) {
    header('Location: index.html?modal=login');
    exit;
}

$user = getCurrentUser();
if (!$user || !in_array($user['role'], ['admin', 'editor'])) {
    header('Location: index.html?erro=acesso_negado');
    exit;
}

// Atualizar último login
$db = getDB();
$db->prepare("UPDATE users SET ultimo_login = NOW() WHERE id = ?")->execute([$user['id']]);
?>
<!DOCTYPE html>
<html lang="pt-AO">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Painel Admin – IPIL NEWS</title>
  <link rel="stylesheet" href="assets/css/estilo.css">
  <style>
    body { background: var(--cinza-muito-claro); }
    .admin-layout { min-height: 100vh; display: flex; }
  </style>
</head>
<body>
<div id="toast-container"></div>

<div class="admin-layout">
  <!-- Sidebar -->
  <aside class="admin-sidebar">
    <div class="admin-sidebar-logo">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px">
        <div class="logo-icon" style="width:38px;height:38px;font-size:1.1rem">I</div>
        <span style="color:white;font-weight:800;font-family:'Playfair Display',serif">IPIL NEWS</span>
      </div>
      <div class="nome"><?= htmlspecialchars($user['nome']) ?></div>
      <div class="role"><?= strtoupper($user['role']) ?></div>
    </div>

    <div class="admin-nav-item ativo" data-pagina="dashboard" onclick="carregarPagina('dashboard')">
      <span class="icone">📊</span> Dashboard
    </div>
    <div class="admin-nav-item" data-pagina="publicacoes" onclick="carregarPagina('publicacoes')">
      <span class="icone">📰</span> Publicações
    </div>
    <div class="admin-nav-item" data-pagina="nova-pub" onclick="carregarPagina('nova-pub')">
      <span class="icone">✏️</span> Nova Publicação
    </div>
    <?php if ($user['role'] === 'admin'): ?>
    <div class="admin-nav-item" data-pagina="utilizadores" onclick="carregarPagina('utilizadores')">
      <span class="icone">👥</span> Utilizadores
    </div>
    <div class="admin-nav-item" data-pagina="categorias" onclick="carregarPagina('categorias')">
      <span class="icone">🏷️</span> Categorias
    </div>
    <?php endif; ?>

    <div style="margin-top:auto;padding:16px 20px;border-top:1px solid rgba(255,255,255,0.1);">
      <div class="admin-nav-item" onclick="window.location.href='index.html'" style="color:rgba(255,255,255,0.7)">
        <span class="icone">🌐</span> Ver Portal
      </div>
      <div class="admin-nav-item" onclick="fazerLogout()" style="color:#e87070">
        <span class="icone">🚪</span> Sair
      </div>
    </div>
  </aside>

  <!-- Conteúdo principal -->
  <main class="admin-conteudo">

    <!-- Dashboard -->
    <div class="admin-pagina ativa" id="admin-dashboard">
      <div class="admin-titulo">Dashboard <span style="font-size:1rem;color:var(--texto-medio)">Bem-vindo, <?= htmlspecialchars(explode(' ', $user['nome'])[0]) ?>!</span></div>

      <div class="stats-grid" id="stats-grid">
        <div class="stat-card">
          <div class="stat-icone laranja">📰</div>
          <div><div class="stat-valor" id="stat-pubs">–</div><div class="stat-label">Publicações</div></div>
        </div>
        <div class="stat-card">
          <div class="stat-icone castanho">👥</div>
          <div><div class="stat-valor" id="stat-users">–</div><div class="stat-label">Utilizadores</div></div>
        </div>
        <div class="stat-card">
          <div class="stat-icone azul">👁</div>
          <div><div class="stat-valor" id="stat-views">–</div><div class="stat-label">Visualizações Total</div></div>
        </div>
        <div class="stat-card">
          <div class="stat-icone verde">🗓️</div>
          <div><div class="stat-valor" id="stat-eventos">–</div><div class="stat-label">Eventos Activos</div></div>
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:24px">
        <!-- Publicações por tipo -->
        <div class="tabela-wrapper">
          <div class="tabela-header"><h3>📊 Publicações por Tipo</h3></div>
          <div style="padding:20px" id="chart-tipos">
            <div style="text-align:center;padding:20px;color:var(--texto-medio)">A carregar...</div>
          </div>
        </div>
        <!-- Acções rápidas -->
        <div class="tabela-wrapper">
          <div class="tabela-header"><h3>⚡ Acções Rápidas</h3></div>
          <div style="padding:20px;display:flex;flex-direction:column;gap:12px">
            <button class="btn btn-primary" onclick="carregarPagina('nova-pub')">✏️ Escrever Nova Publicação</button>
            <button class="btn btn-secondary" onclick="carregarPagina('publicacoes')">📋 Ver Todas as Publicações</button>
            <?php if ($user['role'] === 'admin'): ?>
            <button class="btn btn-castanho" onclick="carregarPagina('utilizadores')">👥 Gerir Utilizadores</button>
            <?php endif; ?>
            <button class="btn" style="background:var(--creme);color:var(--castanho);border:1.5px solid var(--castanho)" onclick="window.open('index.html','_blank')">🌐 Ver Portal Público</button>
          </div>
        </div>
      </div>

      <div class="tabela-wrapper">
        <div class="tabela-header">
          <h3>📰 Publicações Recentes</h3>
          <button class="btn btn-primary btn-sm" onclick="carregarPagina('nova-pub')">+ Nova</button>
        </div>
        <div class="tabela-scroll">
          <table>
            <thead>
              <tr><th>Título</th><th>Tipo</th><th>Data</th><th>Visualizações</th></tr>
            </thead>
            <tbody id="dashboard-recentes">
              <tr><td colspan="4" style="text-align:center;padding:20px">A carregar...</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Publicações -->
    <div class="admin-pagina" id="admin-publicacoes">
      <div class="admin-titulo">
        Publicações
        <button class="btn btn-primary btn-sm" onclick="carregarPagina('nova-pub')">+ Nova Publicação</button>
      </div>
      <div style="display:flex;gap:12px;margin-bottom:16px;align-items:center">
        <input type="text" id="busca-pubs" class="form-control" placeholder="🔍 Pesquisar..." style="max-width:300px">
        <select id="filtro-tipo-pubs" class="form-control" style="max-width:160px">
          <option value="">Todos os tipos</option>
          <option value="noticia">Notícia</option>
          <option value="evento">Evento</option>
          <option value="artigo">Artigo</option>
          <option value="actividade">Actividade</option>
        </select>
      </div>
      <div class="tabela-wrapper">
        <div class="tabela-scroll">
          <table>
            <thead>
              <tr>
                <th>Título</th><th>Tipo</th><th>Categoria</th><th>Autor</th><th>Data</th><th>Dest.</th><th>Acções</th>
              </tr>
            </thead>
            <tbody id="tabela-publicacoes">
              <tr><td colspan="7" style="text-align:center;padding:30px">A carregar...</td></tr>
            </tbody>
          </table>
        </div>
      </div>
      <div id="paginacao-admin-pubs"></div>
    </div>

    <!-- Nova / Editar Publicação -->
    <div class="admin-pagina" id="admin-nova-pub">
      <div class="admin-titulo" id="form-pub-page-titulo">Nova Publicação</div>
      <div style="background:var(--branco);border-radius:var(--border-radius-lg);padding:28px;box-shadow:var(--sombra-card)">
        <form id="form-nova-pub" enctype="multipart/form-data">
          <input type="hidden" id="form-pub-id" name="id">
          <div class="form-group">
            <label class="form-label">Título *</label>
            <input type="text" id="form-pub-titulo" name="titulo" class="form-control" placeholder="Título completo da publicação" required>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Tipo *</label>
              <select id="form-pub-tipo" name="tipo" class="form-control">
                <option value="noticia">📰 Notícia</option>
                <option value="evento">🗓️ Evento</option>
                <option value="artigo">📝 Artigo</option>
                <option value="actividade">🎯 Actividade</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Categoria</label>
              <select id="form-pub-cat" name="categoria_id" class="form-control">
                <option value="">-- Sem categoria --</option>
              </select>
            </div>
          </div>
          <div class="form-row" id="evento-fields">
            <div class="form-group">
              <label class="form-label">📅 Data do Evento</label>
              <input type="date" id="form-pub-data-ev" name="data_evento" class="form-control">
            </div>
            <div class="form-group">
              <label class="form-label">📍 Local do Evento</label>
              <input type="text" id="form-pub-local-ev" name="local_evento" class="form-control" placeholder="Ex: Auditório Principal do IPIL">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Resumo <span style="color:var(--texto-medio);font-weight:400">(aparece nos cards da listagem)</span></label>
            <textarea name="resumo" id="form-pub-resumo" class="form-control" rows="3" placeholder="Breve descrição da publicação..."></textarea>
          </div>
          <div class="form-group">
            <label class="form-label">Conteúdo Completo *</label>
            <div style="font-size:0.78rem;color:var(--texto-medio);margin-bottom:6px">
              Pode usar HTML simples:
              <code>&lt;p&gt;</code>, <code>&lt;strong&gt;</code>, <code>&lt;em&gt;</code>,
              <code>&lt;h2&gt;</code>, <code>&lt;h3&gt;</code>, <code>&lt;ul&gt;</code>,
              <code>&lt;li&gt;</code>, <code>&lt;ol&gt;</code>
            </div>
            <textarea name="conteudo" id="form-pub-conteudo" class="form-control" rows="16"
              placeholder="&lt;p&gt;Escreva aqui o conteúdo completo da publicação...&lt;/p&gt;" required></textarea>
          </div>
          <div class="form-group">
            <label class="form-label">Imagem de Destaque</label>
            <input type="file" name="imagem" id="form-pub-img" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
            <div style="font-size:0.78rem;color:var(--texto-medio);margin-top:4px">JPG, PNG, GIF ou WebP. Máx. 5MB. Dimensão recomendada: 1200×630px.</div>
            <div id="preview-imagem" style="margin-top:10px;display:none">
              <img id="img-preview" src="" alt="Preview" style="max-height:180px;border-radius:var(--border-radius);border:1px solid var(--cinza-claro)">
            </div>
          </div>
          <div style="display:flex;gap:24px;padding:16px 0;border-top:1px solid var(--cinza-claro);border-bottom:1px solid var(--cinza-claro);margin-bottom:20px">
            <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:0.92rem;font-weight:600">
              <input type="checkbox" id="form-pub-destaque" name="destaque" value="1"
                style="width:18px;height:18px;accent-color:var(--laranja)">
              ⭐ Publicação em Destaque <span style="font-size:0.78rem;color:var(--texto-medio);font-weight:400">(aparece no topo da página inicial)</span>
            </label>
            <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:0.92rem;font-weight:600">
              <input type="checkbox" id="form-pub-publicado" name="publicado" value="1" checked
                style="width:18px;height:18px;accent-color:var(--laranja)">
              ✅ Publicado <span style="font-size:0.78rem;color:var(--texto-medio);font-weight:400">(visível no portal)</span>
            </label>
          </div>
          <div style="display:flex;gap:12px;flex-wrap:wrap">
            <button type="button" id="btn-guardar-pub" class="btn btn-primary btn-lg" onclick="guardarPublicacao()">
              💾 Guardar Publicação
            </button>
            <button type="button" class="btn btn-secondary" onclick="carregarPagina('publicacoes')">Cancelar</button>
          </div>
        </form>
      </div>
    </div>

    <?php if ($user['role'] === 'admin'): ?>
    <!-- Utilizadores -->
    <div class="admin-pagina" id="admin-utilizadores">
      <div class="admin-titulo">Utilizadores 👥</div>
      <div style="display:flex;gap:12px;margin-bottom:16px">
        <input type="text" id="busca-users" class="form-control" placeholder="🔍 Pesquisar por nome ou email..." style="max-width:350px">
      </div>
      <div class="tabela-wrapper">
        <div class="tabela-scroll">
          <table>
            <thead>
              <tr>
                <th>Nome</th><th>Email</th><th>Papel</th><th>Estado</th>
                <th>Registo</th><th>Último Login</th><th>Acções</th>
              </tr>
            </thead>
            <tbody id="tabela-utilizadores">
              <tr><td colspan="7" style="text-align:center;padding:30px">A carregar...</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Categorias -->
    <div class="admin-pagina" id="admin-categorias">
      <div class="admin-titulo">
        Categorias 🏷️
        <button class="btn btn-primary btn-sm" onclick="abrirModalCategoria()">+ Nova Categoria</button>
      </div>
      <div class="tabela-wrapper">
        <div class="tabela-scroll">
          <table>
            <thead>
              <tr><th>Nome</th><th>Slug</th><th>Publicações</th><th>Acções</th></tr>
            </thead>
            <tbody id="tabela-categorias">
              <tr><td colspan="4" style="text-align:center;padding:30px">A carregar...</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <?php endif; ?>

  </main>
</div>

<!-- Modal Categoria -->
<div class="modal-overlay" id="modal-categoria">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-titulo">🏷️ Nova Categoria</span>
      <button class="modal-fechar" onclick="fecharModalCategoria()">✕</button>
    </div>
    <div class="modal-corpo">
      <input type="hidden" id="cat-id">
      <div class="form-group">
        <label class="form-label">Nome *</label>
        <input type="text" id="cat-nome" class="form-control" placeholder="Nome da categoria">
      </div>
      <div class="form-group">
        <label class="form-label">Descrição</label>
        <textarea id="cat-desc" class="form-control" rows="2" placeholder="Descrição breve (opcional)"></textarea>
      </div>
      <button class="btn btn-primary btn-full" onclick="guardarCategoria()">Guardar Categoria</button>
    </div>
  </div>
</div>

<script src="assets/js/app.js"></script>
<script>
const ROLE = '<?= $user['role'] ?>';

// Inicializar painel
document.addEventListener('DOMContentLoaded', () => {
  // Simular sessão para funções do app.js
  estadoApp.sessao = {
    logado: true,
    id: <?= $user['id'] ?>,
    nome: '<?= addslashes($user['nome']) ?>',
    role: '<?= $user['role'] ?>',
    email: '<?= addslashes($user['email']) ?>'
  };
  carregarPagina('dashboard');
  configurarListeners();
});

function configurarListeners() {
  // Pesquisa em tempo real - publicações
  document.getElementById('busca-pubs')?.addEventListener('input', function() {
    clearTimeout(window.t1);
    window.t1 = setTimeout(() => carregarTabelaPubs(), 350);
  });
  document.getElementById('filtro-tipo-pubs')?.addEventListener('change', carregarTabelaPubs);

  // Pesquisa em tempo real - utilizadores
  document.getElementById('busca-users')?.addEventListener('input', function() {
    clearTimeout(window.t2);
    window.t2 = setTimeout(() => carregarTabelaUsers(), 350);
  });

  // Preview de imagem
  document.getElementById('form-pub-img')?.addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = e => {
        document.getElementById('img-preview').src = e.target.result;
        document.getElementById('preview-imagem').style.display = 'block';
      };
      reader.readAsDataURL(file);
    }
  });

  // Mostrar/esconder campos de evento
  document.getElementById('form-pub-tipo')?.addEventListener('change', function() {
    document.getElementById('evento-fields').style.display =
      (this.value === 'evento' || this.value === 'actividade') ? 'grid' : 'none';
  });
}

function carregarPagina(pagina) {
  document.querySelectorAll('.admin-nav-item').forEach(i =>
    i.classList.toggle('ativo', i.dataset.pagina === pagina));
  document.querySelectorAll('.admin-pagina').forEach(p =>
    p.classList.toggle('ativa', p.id === 'admin-' + pagina));

  switch(pagina) {
    case 'dashboard':    carregarDashboard();         break;
    case 'publicacoes':  carregarTabelaPubs();        break;
    case 'nova-pub':     prepararFormulario();        break;
    case 'utilizadores': carregarTabelaUsers();       break;
    case 'categorias':   carregarTabelaCategorias();  break;
  }
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ── Dashboard ──
async function carregarDashboard() {
  const dados = await chamarAPI({ action: 'estatisticas' });
  if (!dados.sucesso) return;
  const s = dados.stats;

  document.getElementById('stat-pubs').textContent    = s.total_pubs;
  document.getElementById('stat-users').textContent   = s.total_users;
  document.getElementById('stat-views').textContent   = Number(s.total_views||0).toLocaleString('pt-AO');
  document.getElementById('stat-eventos').textContent = s.total_eventos;

  // Mini gráfico de barras por tipo
  const tipos = { noticia:'📰 Notícias', evento:'🗓️ Eventos', artigo:'📝 Artigos', actividade:'🎯 Actividades' };
  const total = s.por_tipo.reduce((a,b)=>a+parseInt(b.total),0) || 1;
  const chartEl = document.getElementById('chart-tipos');
  if (chartEl && s.por_tipo) {
    chartEl.innerHTML = s.por_tipo.map(t => `
      <div style="margin-bottom:12px">
        <div style="display:flex;justify-content:space-between;font-size:0.85rem;margin-bottom:5px">
          <span style="font-weight:600">${tipos[t.tipo]||t.tipo}</span>
          <span style="color:var(--laranja);font-weight:700">${t.total}</span>
        </div>
        <div style="background:var(--cinza-claro);border-radius:6px;height:10px;overflow:hidden">
          <div style="background:linear-gradient(90deg,var(--laranja),var(--laranja-escuro));width:${(parseInt(t.total)/total*100).toFixed(1)}%;height:100%;border-radius:6px;transition:width 1s ease"></div>
        </div>
      </div>`).join('');
  }

  const recEl = document.getElementById('dashboard-recentes');
  if (recEl && s.recentes) {
    recEl.innerHTML = s.recentes.map(r => `
      <tr>
        <td style="max-width:300px"><strong>${esc(r.titulo)}</strong></td>
        <td><span class="badge badge-${r.tipo}">${capitalize(r.tipo)}</span></td>
        <td>${formatarData(r.criado_em)}</td>
        <td><strong style="color:var(--laranja)">${r.visualizacoes}</strong></td>
      </tr>`).join('');
  }
}

// ── Tabela Publicações ──
async function carregarTabelaPubs(pagina = 1) {
  const el = document.getElementById('tabela-publicacoes');
  if (!el) return;
  el.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:24px"><div class="spinner" style="margin:0 auto"></div></td></tr>';

  const busca = document.getElementById('busca-pubs')?.value || '';
  const tipo  = document.getElementById('filtro-tipo-pubs')?.value || '';

  const dados = await chamarAPI({ action: 'listar_publicacoes', busca, tipo, pagina });
  if (!dados.sucesso || !dados.publicacoes.length) {
    el.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:30px;color:var(--texto-medio)">Nenhuma publicação encontrada.</td></tr>';
    document.getElementById('paginacao-admin-pubs').innerHTML = '';
    return;
  }

  el.innerHTML = dados.publicacoes.map(p => `
    <tr>
      <td style="max-width:260px">
        <div style="font-weight:600;font-size:0.9rem">${esc(p.titulo)}</div>
        <div style="font-size:0.75rem;color:var(--texto-medio)">👁 ${p.visualizacoes} visualizações</div>
      </td>
      <td><span class="badge badge-${p.tipo}">${capitalize(p.tipo)}</span></td>
      <td>${esc(p.categoria_nome||'—')}</td>
      <td>${esc(p.autor_nome)}</td>
      <td><span style="font-size:0.82rem">${formatarData(p.criado_em)}</span></td>
      <td style="text-align:center">${p.destaque ? '⭐' : '—'}</td>
      <td>
        <div class="acoes-td">
          <button class="btn-icone editar" onclick="editarPublicacao(${p.id})" title="Editar">✏️</button>
          <button class="btn-icone eliminar" onclick="confirmarEliminar(${p.id},'${esc(p.titulo).replace(/'/g,"\\'")}')" title="Eliminar">🗑️</button>
        </div>
      </td>
    </tr>`).join('');

  // Paginação
  const pagEl = document.getElementById('paginacao-admin-pubs');
  if (dados.total_paginas > 1) {
    let html = '<div class="paginacao" style="margin-top:16px">';
    for (let i = 1; i <= dados.total_paginas; i++) {
      html += `<button class="pag-btn ${i===pagina?'ativo':''}" onclick="carregarTabelaPubs(${i})">${i}</button>`;
    }
    pagEl.innerHTML = html + '</div>';
  } else { pagEl.innerHTML = ''; }
}

// ── Tabela Utilizadores ──
async function carregarTabelaUsers() {
  if (ROLE !== 'admin') return;
  const el = document.getElementById('tabela-utilizadores');
  if (!el) return;
  el.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:24px"><div class="spinner" style="margin:0 auto"></div></td></tr>';

  const busca = document.getElementById('busca-users')?.value || '';
  const dados = await chamarAPI({ action: 'listar_usuarios', busca });

  if (!dados.sucesso || !dados.usuarios.length) {
    el.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:30px">Nenhum utilizador encontrado.</td></tr>';
    return;
  }

  const eu = <?= $user['id'] ?>;
  el.innerHTML = dados.usuarios.map(u => `
    <tr>
      <td>
        <div style="display:flex;align-items:center;gap:10px">
          <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--laranja),var(--castanho));display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:0.82rem;flex-shrink:0">
            ${u.nome.split(' ').map(n=>n[0]).join('').substring(0,2).toUpperCase()}
          </div>
          <strong>${esc(u.nome)}</strong>
        </div>
      </td>
      <td style="font-size:0.85rem">${esc(u.email)}</td>
      <td>
        <select class="form-control" style="padding:5px 8px;font-size:0.82rem;width:auto"
          onchange="alterarRole(${u.id},this.value)" ${u.id==eu?'disabled':''}>
          <option value="leitor"  ${u.role==='leitor' ?'selected':''}>Leitor</option>
          <option value="editor"  ${u.role==='editor' ?'selected':''}>Editor</option>
          <option value="admin"   ${u.role==='admin'  ?'selected':''}>Admin</option>
        </select>
      </td>
      <td><span class="badge badge-${u.ativo?'ativo':'inativo'}">${u.ativo?'Activo':'Inactivo'}</span></td>
      <td style="font-size:0.82rem">${formatarData(u.data_registo)}</td>
      <td style="font-size:0.82rem">${u.ultimo_login ? formatarData(u.ultimo_login) : '—'}</td>
      <td>
        <div class="acoes-td">
          <button class="btn-icone editar" onclick="toggleUtilizador(${u.id})"
            title="${u.ativo?'Desactivar':'Activar'}">${u.ativo?'🔒':'🔓'}</button>
          ${u.id!=eu ? `<button class="btn-icone eliminar" onclick="confirmarEliminarUser(${u.id},'${esc(u.nome).replace(/'/g,"\\'")}')" title="Eliminar">🗑️</button>` : ''}
        </div>
      </td>
    </tr>`).join('');
}

// ── Tabela Categorias ──
async function carregarTabelaCategorias() {
  const el = document.getElementById('tabela-categorias');
  if (!el) return;
  const dados = await chamarAPI({ action: 'listar_categorias' });
  if (!dados.sucesso) return;
  el.innerHTML = dados.categorias.map(c => `
    <tr>
      <td><strong>${esc(c.nome)}</strong><br><small style="color:var(--texto-medio)">${esc(c.descricao||'')}</small></td>
      <td><code style="background:var(--creme);padding:2px 8px;border-radius:4px;font-size:0.82rem">${esc(c.slug)}</code></td>
      <td><span class="badge badge-laranja" style="background:rgba(232,119,34,0.12);color:var(--laranja)">${c.total_pubs} pub.</span></td>
      <td>
        <div class="acoes-td">
          <button class="btn-icone editar" onclick="editarCategoria(${c.id},'${esc(c.nome)}','${esc(c.descricao||'')}')" title="Editar">✏️</button>
        </div>
      </td>
    </tr>`).join('');
}

// ── Formulário de Publicação ──
async function prepararFormulario(id = null) {
  // Carregar categorias
  const cats = await chamarAPI({ action: 'listar_categorias' });
  const selectCat = document.getElementById('form-pub-cat');
  if (selectCat && cats.sucesso) {
    selectCat.innerHTML = '<option value="">-- Sem categoria --</option>' +
      cats.categorias.map(c => `<option value="${c.id}">${esc(c.nome)}</option>`).join('');
  }

  // Limpar form
  document.getElementById('form-nova-pub').reset();
  document.getElementById('form-pub-id').value = '';
  document.getElementById('preview-imagem').style.display = 'none';
  document.getElementById('form-pub-publicado').checked = true;
  document.getElementById('form-pub-destaque').checked = false;
  document.getElementById('evento-fields').style.display = 'none';
  document.getElementById('form-pub-page-titulo').textContent = id ? 'Editar Publicação' : 'Nova Publicação';

  if (id) {
    const dados = await chamarAPI({ action: 'obter_publicacao', id });
    if (dados.sucesso) {
      const p = dados.publicacao;
      document.getElementById('form-pub-id').value      = p.id;
      document.getElementById('form-pub-titulo').value  = p.titulo;
      document.getElementById('form-pub-resumo').value  = p.resumo || '';
      document.getElementById('form-pub-conteudo').value= p.conteudo;
      document.getElementById('form-pub-tipo').value    = p.tipo;
      document.getElementById('form-pub-cat').value     = p.categoria_id || '';
      document.getElementById('form-pub-destaque').checked  = !!parseInt(p.destaque);
      document.getElementById('form-pub-publicado').checked = !!parseInt(p.publicado);
      if (p.data_evento) document.getElementById('form-pub-data-ev').value = p.data_evento;
      if (p.local_evento) document.getElementById('form-pub-local-ev').value = p.local_evento;
      if (p.tipo === 'evento' || p.tipo === 'actividade') {
        document.getElementById('evento-fields').style.display = 'grid';
      }
      if (p.imagem) {
        document.getElementById('img-preview').src = 'uploads/' + p.imagem;
        document.getElementById('preview-imagem').style.display = 'block';
      }
    }
  }
}

function editarPublicacao(id) {
  carregarPagina('nova-pub');
  setTimeout(() => prepararFormulario(id), 100);
}

async function guardarPublicacao() {
  const form = document.getElementById('form-nova-pub');
  const formData = new FormData(form);
  formData.set('action', 'guardar_publicacao');
  formData.set('destaque', document.getElementById('form-pub-destaque').checked ? '1' : '0');
  formData.set('publicado', document.getElementById('form-pub-publicado').checked ? '1' : '0');

  const btn = document.getElementById('btn-guardar-pub');
  const originalText = btn.textContent;
  btn.disabled = true;
  btn.innerHTML = '<div class="spinner" style="width:18px;height:18px;border-width:2px;display:inline-block;margin-right:8px"></div> A guardar...';

  try {
    const resp = await fetch('api.php', { method: 'POST', body: formData });
    const dados = await resp.json();
    if (dados.sucesso) {
      mostrarToast(dados.mensagem, 'sucesso');
      setTimeout(() => carregarPagina('publicacoes'), 800);
    } else {
      mostrarToast(dados.mensagem || 'Erro ao guardar.', 'erro');
    }
  } catch(e) {
    mostrarToast('Erro de comunicação.', 'erro');
  }
  btn.disabled = false;
  btn.textContent = originalText;
}

async function confirmarEliminar(id, titulo) {
  if (!confirm(`⚠️ Eliminar a publicação:\n"${titulo}"?\n\nEsta acção não pode ser desfeita.`)) return;
  const dados = await chamarAPI({ action: 'eliminar_publicacao' }, { id });
  mostrarToast(dados.mensagem || (dados.sucesso ? 'Eliminado.' : 'Erro.'), dados.sucesso ? 'sucesso' : 'erro');
  if (dados.sucesso) carregarTabelaPubs();
}

async function alterarRole(id, role) {
  const dados = await chamarAPI({ action: 'alterar_role' }, { id, role });
  mostrarToast(dados.mensagem || 'Papel actualizado.', dados.sucesso ? 'sucesso' : 'erro');
  if (!dados.sucesso) carregarTabelaUsers();
}

async function toggleUtilizador(id) {
  const dados = await chamarAPI({ action: 'toggle_usuario' }, { id });
  mostrarToast(dados.mensagem || 'Estado alterado.', dados.sucesso ? 'sucesso' : 'erro');
  if (dados.sucesso) carregarTabelaUsers();
}

async function confirmarEliminarUser(id, nome) {
  if (!confirm(`⚠️ Eliminar o utilizador:\n"${nome}"?\n\nTodas as suas publicações serão removidas. Esta acção não pode ser desfeita.`)) return;
  const dados = await chamarAPI({ action: 'eliminar_usuario' }, { id });
  mostrarToast(dados.mensagem || (dados.sucesso ? 'Eliminado.' : 'Erro.'), dados.sucesso ? 'sucesso' : 'erro');
  if (dados.sucesso) carregarTabelaUsers();
}

function abrirModalCategoria(id=null, nome='', desc='') {
  document.getElementById('cat-id').value = id||'';
  document.getElementById('cat-nome').value = nome;
  document.getElementById('cat-desc').value = desc;
  document.getElementById('modal-categoria').classList.add('aberto');
}
function editarCategoria(id, nome, desc) { abrirModalCategoria(id, nome, desc); }
function fecharModalCategoria() { document.getElementById('modal-categoria').classList.remove('aberto'); }

async function guardarCategoria() {
  const nome = document.getElementById('cat-nome').value.trim();
  if (!nome) { mostrarToast('O nome é obrigatório.', 'erro'); return; }
  // Para simplificar, inserimos directo (poderia ter endpoint dedicado)
  mostrarToast('Categoria guardada! (Requer implementação do endpoint na API)', 'info');
  fecharModalCategoria();
}

async function fazerLogout() {
  if (!confirm('Tem a certeza que quer sair?')) return;
  await chamarAPI({ action: 'logout' });
  window.location.href = 'index.html';
}

// Fechar modal ao clicar fora
document.querySelectorAll('.modal-overlay').forEach(overlay => {
  overlay.addEventListener('click', e => { if (e.target === overlay) overlay.classList.remove('aberto'); });
});
</script>
</body>
</html>
