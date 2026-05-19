// ============================================================
// IPIL NEWS - JavaScript Principal
// ============================================================

const API = 'api.php';

// ── Estado global ──
let estadoApp = {
  sessao: null,
  paginaAtual: 'inicio',
  filtroTipo: '',
  filtroCategoria: '',
  busca: '',
  pagina: 1,
  totalPaginas: 1
};

// ── Inicialização ──
document.addEventListener('DOMContentLoaded', () => {
  verificarSessao();
  carregarCategorias();
  configurarEventos();
  navegarPara('inicio');
});

// ── Verificar sessão ──
async function verificarSessao() {
  const dados = await chamarAPI({ action: 'sessao' });
  estadoApp.sessao = dados.logado ? dados : null;
  atualizarUI();
}

// ── Atualizar UI com base na sessão ──
function atualizarUI() {
  const s = estadoApp.sessao;
  const navActions = document.getElementById('nav-actions');
  if (!navActions) return;

  if (s && s.logado) {
    const iniciais = s.nome.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase();
    navActions.innerHTML = `
      <div class="user-menu">
        <div class="user-btn" onclick="toggleDropdown()">
          <div class="user-avatar">${iniciais}</div>
          <span class="user-nome">${s.nome.split(' ')[0]}</span>
          <span>▾</span>
        </div>
        <div class="user-dropdown" id="user-dropdown">
          <div style="padding:10px 16px 6px;">
            <div style="font-weight:700;color:var(--texto-escuro)">${s.nome}</div>
            <div style="font-size:0.78rem;color:var(--texto-medio)">${s.email}</div>
            <span class="badge badge-${s.role}" style="margin-top:5px">${s.role}</span>
          </div>
          <div class="divisor"></div>
          ${(s.role === 'admin' || s.role === 'editor') ? `<a href="#" onclick="abrirAdmin()">⚙️ Painel de Gestão</a>` : ''}
          <div class="divisor"></div>
          <button class="btn-logout" onclick="fazerLogout()">🚪 Sair</button>
        </div>
      </div>`;
  } else {
    navActions.innerHTML = `<button class="btn-login" onclick="abrirModalAuth()">Entrar / Registar</button>`;
  }
}

function toggleDropdown() {
  const d = document.getElementById('user-dropdown');
  if (d) d.classList.toggle('aberto');
}

document.addEventListener('click', (e) => {
  if (!e.target.closest('.user-menu')) {
    document.querySelectorAll('.user-dropdown').forEach(d => d.classList.remove('aberto'));
  }
});

// ── Navegação principal ──
function navegarPara(pagina, params = {}) {
  estadoApp.paginaAtual = pagina;

  // Esconder todas as páginas
  document.querySelectorAll('.pagina').forEach(p => p.classList.remove('ativa'));

  // Mostrar a página certa
  const el = document.getElementById('pagina-' + pagina);
  if (el) el.classList.add('ativa');

  // Atualizar nav links
  document.querySelectorAll('nav.main-nav a').forEach(a => {
    a.classList.toggle('ativo', a.dataset.pagina === pagina);
  });

  // Fechar menu mobile
  document.querySelector('nav.main-nav')?.classList.remove('aberto');

  // Carregar conteúdo
  switch(pagina) {
    case 'inicio':    carregarInicio();    break;
    case 'noticias':  carregarLista('noticia');   break;
    case 'eventos':   carregarLista('evento');    break;
    case 'artigos':   carregarLista('artigo');    break;
    case 'actividades': carregarLista('actividade'); break;
    case 'artigo':    carregarArtigo(params.slug || params.id); break;
  }

  window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ── PÁGINA INICIAL ──
async function carregarInicio() {
  await Promise.all([
    carregarHero(),
    carregarSecaoInicio('noticia', 'grid-noticias-inicio', 6),
    carregarSecaoInicio('evento', 'grid-eventos-inicio', 3),
    carregarSecaoInicio('artigo', 'grid-artigos-inicio', 3),
    carregarSecaoInicio('actividade', 'grid-actividades-inicio', 3)
  ]);
}

async function carregarHero() {
  const el = document.getElementById('hero-conteudo');
  if (!el) return;
  const dados = await chamarAPI({ action: 'publicacoes_destaque' });
  if (!dados.sucesso || !dados.publicacoes.length) {
    // Fallback: carregar recentes
    const r = await chamarAPI({ action: 'publicacoes_recentes', limite: 5 });
    if (r.sucesso) renderHero(r.publicacoes, el);
    return;
  }
  renderHero(dados.publicacoes, el);
}

function renderHero(pubs, el) {
  if (!pubs.length) { el.innerHTML = ''; return; }
  const principal = pubs[0];
  const laterais  = pubs.slice(1, 5);

  const imgPrincipal = principal.imagem
    ? `<img src="uploads/${principal.imagem}" alt="${esc(principal.titulo)}" class="hero-principal-img">`
    : `<div class="hero-principal-img" style="background:linear-gradient(135deg,var(--castanho),var(--texto-escuro));display:flex;align-items:center;justify-content:center;font-size:5rem;">${tipoEmoji(principal.tipo)}</div>`;

  const lateraisHTML = laterais.map(p => {
    const img = p.imagem
      ? `<img src="uploads/${p.imagem}" alt="" class="hero-card-mini-img">`
      : `<div class="hero-card-mini-img" style="background:linear-gradient(135deg,var(--castanho),#1a0a00);display:flex;align-items:center;justify-content:center;font-size:1.5rem;">${tipoEmoji(p.tipo)}</div>`;
    return `
      <div class="hero-card-mini" onclick="navegarPara('artigo',{slug:'${esc(p.slug)}'})" >
        ${img}
        <div>
          <div class="badge-mini">${p.tipo.toUpperCase()}</div>
          <div class="titulo-mini">${esc(p.titulo)}</div>
          <div class="data-mini">📅 ${formatarData(p.criado_em)}</div>
        </div>
      </div>`;
  }).join('');

  el.innerHTML = `
    <div class="hero-grid">
      <div class="hero-principal" onclick="navegarPara('artigo',{slug:'${esc(principal.slug)}'})">
        ${imgPrincipal}
        <div class="hero-principal-overlay">
          <div class="hero-badge">${tipoEmoji(principal.tipo)} ${principal.tipo.toUpperCase()}</div>
          <div class="hero-titulo">${esc(principal.titulo)}</div>
          <div class="hero-meta">
            <span>✍️ ${esc(principal.autor_nome)}</span>
            <span>📅 ${formatarData(principal.criado_em)}</span>
            <span>👁 ${principal.visualizacoes} visualizações</span>
          </div>
        </div>
      </div>
      <div class="hero-lateral">${lateraisHTML}</div>
    </div>`;
}

async function carregarSecaoInicio(tipo, gridId, limite) {
  const grid = document.getElementById(gridId);
  if (!grid) return;
  const dados = await chamarAPI({ action: 'publicacoes_recentes', tipo, limite });
  if (!dados.sucesso || !dados.publicacoes.length) {
    grid.innerHTML = '<div class="estado-vazio"><div class="icone">📭</div><p>Nenhuma publicação disponível.</p></div>';
    return;
  }
  grid.innerHTML = dados.publicacoes.map(p => renderCard(p)).join('');
}

// ── LISTA DE PUBLICAÇÕES ──
async function carregarLista(tipo, pagina = 1) {
  estadoApp.filtroTipo = tipo;
  estadoApp.pagina = pagina;

  const containerEl = document.getElementById('lista-' + tipo + 's') || document.getElementById('lista-publicacoes');
  if (!containerEl) return;

  mostrarLoadingEl(containerEl);

  const params = {
    action: 'listar_publicacoes',
    tipo,
    pagina,
    busca: estadoApp.busca
  };
  if (estadoApp.filtroCategoria) params.categoria = estadoApp.filtroCategoria;

  const dados = await chamarAPI(params);
  if (!dados.sucesso) { containerEl.innerHTML = erroHTML(); return; }

  estadoApp.totalPaginas = dados.total_paginas;

  if (!dados.publicacoes.length) {
    containerEl.innerHTML = `<div class="estado-vazio"><div class="icone">${tipoEmoji(tipo)}</div><h3>Nenhuma publicação encontrada</h3><p>Tente outros filtros ou termos de pesquisa.</p></div>`;
    renderPaginacao(0, 1, tipo);
    return;
  }

  if (tipo === 'evento') {
    containerEl.innerHTML = `<div style="display:flex;flex-direction:column;gap:16px;">${dados.publicacoes.map(p => renderCardEvento(p)).join('')}</div>`;
  } else {
    containerEl.innerHTML = `<div class="grid-noticias">${dados.publicacoes.map(p => renderCard(p)).join('')}</div>`;
  }

  renderPaginacao(dados.total, dados.total_paginas, tipo, pagina);
}

function renderPaginacao(total, totalPags, tipo, paginaAtual = 1) {
  const el = document.getElementById('paginacao-' + tipo + 's') || document.getElementById('paginacao-lista');
  if (!el) return;
  if (totalPags <= 1) { el.innerHTML = ''; return; }
  let html = '';
  html += `<button class="pag-btn" onclick="carregarLista('${tipo}',${paginaAtual-1})" ${paginaAtual===1?'disabled':''}>‹</button>`;
  for (let i = 1; i <= totalPags; i++) {
    html += `<button class="pag-btn ${i===paginaAtual?'ativo':''}" onclick="carregarLista('${tipo}',${i})">${i}</button>`;
  }
  html += `<button class="pag-btn" onclick="carregarLista('${tipo}',${paginaAtual+1})" ${paginaAtual===totalPags?'disabled':''}>›</button>`;
  el.innerHTML = `<div class="paginacao">${html}</div>`;
}

// ── ARTIGO COMPLETO ──
async function carregarArtigo(slugOuId) {
  const el = document.getElementById('artigo-conteudo');
  if (!el) return;
  mostrarLoadingEl(el);

  const params = slugOuId && isNaN(slugOuId)
    ? { action: 'obter_publicacao', slug: slugOuId }
    : { action: 'obter_publicacao', id: slugOuId };

  const dados = await chamarAPI(params);
  if (!dados.sucesso) { el.innerHTML = erroHTML('Publicação não encontrada.'); return; }
  const p = dados.publicacao;

  const imgHTML = p.imagem
    ? `<img src="uploads/${esc(p.imagem)}" alt="${esc(p.titulo)}" class="artigo-imagem-destaque">`
    : '';

  const eventoInfo = (p.tipo === 'evento' && p.data_evento) ? `
    <div style="background:var(--creme);border-radius:var(--border-radius);padding:16px 20px;margin-bottom:24px;border-left:4px solid var(--laranja);display:flex;gap:24px;flex-wrap:wrap;">
      <div><strong>📅 Data:</strong> ${formatarData(p.data_evento)}</div>
      ${p.local_evento ? `<div><strong>📍 Local:</strong> ${esc(p.local_evento)}</div>` : ''}
    </div>` : '';

  el.innerHTML = `
    <div class="artigo-header">
      <div class="container">
        <div class="artigo-header-conteudo">
          <div class="artigo-breadcrumb">
            <a href="#" onclick="navegarPara('inicio')">Início</a>
            <span>›</span>
            <a href="#" onclick="navegarPara('${p.tipo}s')">${capitalize(p.tipo)}s</a>
            <span>›</span>
            <span>${esc(p.titulo).substring(0,40)}...</span>
          </div>
          <div class="artigo-tipo-badge">${tipoEmoji(p.tipo)} ${capitalize(p.tipo)}</div>
          <h1 class="artigo-titulo-principal">${esc(p.titulo)}</h1>
          <div class="artigo-meta-bar">
            <span>✍️ ${esc(p.autor_nome)}</span>
            <span>📅 ${formatarData(p.criado_em)}</span>
            <span>🏷️ ${esc(p.categoria_nome || 'Geral')}</span>
            <span>👁 ${p.visualizacoes} visualizações</span>
          </div>
        </div>
      </div>
    </div>
    <div class="secao">
      <div class="container">
        <div class="layout-com-sidebar">
          <div>
            ${imgHTML}
            ${eventoInfo}
            <div class="artigo-conteudo-texto">${p.conteudo}</div>
            <div style="margin-top:32px;padding-top:24px;border-top:1px solid var(--cinza-claro);display:flex;justify-content:space-between;align-items:center;flex-wrap:gap">
              <button class="btn btn-secondary" onclick="navegarPara('${p.tipo}s')">← Voltar</button>
              <div style="display:flex;gap:10px;">
                <span style="color:var(--texto-medio);font-size:0.85rem;">Partilhar:</span>
                <button class="btn btn-sm" style="background:#3b5998;color:white" onclick="partilhar('facebook','${esc(p.titulo)}')">Facebook</button>
                <button class="btn btn-sm" style="background:#1da1f2;color:white" onclick="partilhar('twitter','${esc(p.titulo)}')">Twitter</button>
              </div>
            </div>
          </div>
          <div id="sidebar-artigo"></div>
        </div>
      </div>
    </div>`;

  carregarSidebar('sidebar-artigo');
}

async function carregarSidebar(elId) {
  const el = document.getElementById(elId);
  if (!el) return;
  const [cats, recentes] = await Promise.all([
    chamarAPI({ action: 'listar_categorias' }),
    chamarAPI({ action: 'publicacoes_recentes', limite: 5 })
  ]);

  let html = '';

  if (cats.sucesso) {
    html += `<div class="sidebar-widget">
      <div class="widget-titulo">📂 Categorias</div>`;
    cats.categorias.forEach(c => {
      html += `<div class="widget-categoria-item" onclick="filtrarPorCategoria('${esc(c.slug)}')">
        <span>${esc(c.nome)}</span>
        <span class="widget-cat-badge">${c.total_pubs}</span>
      </div>`;
    });
    html += `</div>`;
  }

  if (recentes.sucesso) {
    html += `<div class="sidebar-widget">
      <div class="widget-titulo">🔥 Mais Recentes</div>`;
    recentes.publicacoes.forEach(p => {
      html += `<div style="padding:10px 0;border-bottom:1px solid var(--cinza-muito-claro);cursor:pointer" onclick="navegarPara('artigo',{slug:'${esc(p.slug)}'})">
        <div style="font-size:0.7rem;color:var(--laranja);font-weight:700;text-transform:uppercase;margin-bottom:4px">${p.tipo}</div>
        <div style="font-size:0.88rem;font-weight:600;color:var(--texto-escuro);line-height:1.35">${esc(p.titulo)}</div>
        <div style="font-size:0.75rem;color:var(--texto-medio);margin-top:4px">${formatarData(p.criado_em)}</div>
      </div>`;
    });
    html += `</div>`;
  }

  el.innerHTML = html;
}

function filtrarPorCategoria(slug) {
  estadoApp.filtroCategoria = slug;
  navegarPara('noticias');
}

// ── RENDER DE CARDS ──
function renderCard(p) {
  const imgHTML = p.imagem
    ? `<img src="uploads/${esc(p.imagem)}" alt="${esc(p.titulo)}" class="card-img" loading="lazy">`
    : `<div class="card-img-placeholder">${tipoEmoji(p.tipo)}</div>`;

  return `
    <div class="card-noticia" onclick="navegarPara('artigo',{slug:'${esc(p.slug)}'})">
      <div class="card-img-wrap">
        ${imgHTML}
        <span class="card-tipo ${p.tipo}">${capitalize(p.tipo)}</span>
      </div>
      <div class="card-corpo">
        <div class="card-categoria">${esc(p.categoria_nome || 'Geral')}</div>
        <h3 class="card-titulo">${esc(p.titulo)}</h3>
        <p class="card-resumo">${esc(p.resumo || '')}</p>
        <div class="card-rodape">
          <div class="card-meta">
            <span>📅 ${formatarData(p.criado_em)}</span>
            <span>👁 ${p.visualizacoes}</span>
          </div>
          <span class="btn-ler-mais">Ler mais →</span>
        </div>
      </div>
    </div>`;
}

function renderCardEvento(p) {
  const data = p.data_evento ? new Date(p.data_evento + 'T00:00:00') : new Date(p.criado_em);
  const meses = ['JAN','FEV','MAR','ABR','MAI','JUN','JUL','AGO','SET','OUT','NOV','DEZ'];
  return `
    <div class="card-evento" onclick="navegarPara('artigo',{slug:'${esc(p.slug)}'})">
      <div class="card-evento-data">
        <div class="evento-dia">${data.getDate().toString().padStart(2,'0')}</div>
        <div class="evento-mes">${meses[data.getMonth()]}</div>
      </div>
      <div class="card-evento-corpo">
        <div class="card-evento-titulo">${esc(p.titulo)}</div>
        ${p.local_evento ? `<div class="card-evento-local">📍 ${esc(p.local_evento)}</div>` : ''}
        <div class="card-evento-resumo">${esc(p.resumo || '')}</div>
        <div style="margin-top:10px">
          <span class="btn-ler-mais" style="font-size:0.8rem">Ver detalhes →</span>
        </div>
      </div>
    </div>`;
}

// ── AUTENTICAÇÃO ──
function abrirModalAuth() {
  document.getElementById('modal-auth').classList.add('aberto');
}

function fecharModalAuth() {
  document.getElementById('modal-auth').classList.remove('aberto');
}

function mudarTab(tab) {
  document.querySelectorAll('.auth-tab').forEach(t => t.classList.toggle('ativo', t.dataset.tab === tab));
  document.querySelectorAll('.auth-form').forEach(f => f.classList.toggle('ativo', f.id === 'form-' + tab));
}

async function fazerLogin() {
  const email = document.getElementById('login-email').value;
  const senha = document.getElementById('login-senha').value;
  const btn = document.getElementById('btn-login-submit');
  btn.disabled = true; btn.textContent = 'A entrar...';
  const dados = await chamarAPI({ action: 'login' }, { email, senha });
  btn.disabled = false; btn.textContent = 'Entrar';
  if (dados.sucesso) {
    estadoApp.sessao = { logado: true, ...dados };
    atualizarUI();
    fecharModalAuth();
    mostrarToast('Bem-vindo de volta, ' + dados.nome + '! 👋', 'sucesso');
    if (dados.role === 'admin' || dados.role === 'editor') {
      setTimeout(() => { if (confirm('Quer aceder ao painel de gestão?')) abrirAdmin(); }, 500);
    }
  } else {
    mostrarToast(dados.mensagem, 'erro');
  }
}

async function fazerRegistar() {
  const nome    = document.getElementById('reg-nome').value;
  const email   = document.getElementById('reg-email').value;
  const senha   = document.getElementById('reg-senha').value;
  const confirma= document.getElementById('reg-confirma').value;
  const btn = document.getElementById('btn-reg-submit');
  btn.disabled = true; btn.textContent = 'A registar...';
  const dados = await chamarAPI({ action: 'registar' }, { nome, email, senha, confirma });
  btn.disabled = false; btn.textContent = 'Criar Conta';
  if (dados.sucesso) {
    mostrarToast(dados.mensagem, 'sucesso');
    mudarTab('login');
    document.getElementById('login-email').value = email;
  } else {
    mostrarToast(dados.mensagem, 'erro');
  }
}

async function fazerLogout() {
  await chamarAPI({ action: 'logout' });
  estadoApp.sessao = null;
  fecharAdmin();
  atualizarUI();
  navegarPara('inicio');
  mostrarToast('Sessão encerrada. Até breve! 👋', 'info');
}

// ── PAINEL ADMIN ──
function abrirAdmin() {
  if (!estadoApp.sessao || (estadoApp.sessao.role !== 'admin' && estadoApp.sessao.role !== 'editor')) {
    mostrarToast('Acesso negado.', 'erro'); return;
  }
  document.getElementById('painel-admin').classList.add('ativo');
  document.getElementById('site-principal').style.display = 'none';
  carregarAdminPagina('dashboard');
}

function fecharAdmin() {
  document.getElementById('painel-admin').classList.remove('ativo');
  document.getElementById('site-principal').style.display = '';
}

function carregarAdminPagina(pagina) {
  document.querySelectorAll('.admin-nav-item').forEach(i => i.classList.toggle('ativo', i.dataset.pagina === pagina));
  document.querySelectorAll('.admin-pagina').forEach(p => p.classList.toggle('ativa', p.id === 'admin-' + pagina));

  switch(pagina) {
    case 'dashboard':    carregarDashboard();    break;
    case 'publicacoes':  carregarAdminPublicacoes(); break;
    case 'utilizadores': carregarAdminUtilizadores(); break;
    case 'nova-pub':     prepararFormPub();       break;
  }
}

async function carregarDashboard() {
  const stats = await chamarAPI({ action: 'estatisticas' });
  if (!stats.sucesso) return;
  const s = stats.stats;

  document.getElementById('stat-pubs').textContent    = s.total_pubs;
  document.getElementById('stat-users').textContent   = s.total_users;
  document.getElementById('stat-views').textContent   = Number(s.total_views || 0).toLocaleString();
  document.getElementById('stat-eventos').textContent = s.total_eventos;

  const recEl = document.getElementById('dashboard-recentes');
  if (recEl && s.recentes) {
    recEl.innerHTML = s.recentes.map(r => `
      <tr>
        <td>${esc(r.titulo)}</td>
        <td><span class="badge badge-${r.tipo}">${capitalize(r.tipo)}</span></td>
        <td>${formatarData(r.criado_em)}</td>
        <td><strong>${r.visualizacoes}</strong></td>
      </tr>`).join('');
  }
}

async function carregarAdminPublicacoes(busca = '') {
  const el = document.getElementById('tabela-publicacoes');
  if (!el) return;
  el.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:30px;">A carregar...</td></tr>';
  const dados = await chamarAPI({ action: 'listar_publicacoes', busca, pagina: 1 });
  if (!dados.sucesso || !dados.publicacoes.length) {
    el.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:30px;">Nenhuma publicação encontrada.</td></tr>';
    return;
  }
  el.innerHTML = dados.publicacoes.map(p => `
    <tr>
      <td style="max-width:280px"><strong>${esc(p.titulo)}</strong></td>
      <td><span class="badge badge-${p.tipo}">${capitalize(p.tipo)}</span></td>
      <td>${esc(p.categoria_nome || '-')}</td>
      <td>${esc(p.autor_nome)}</td>
      <td>${formatarData(p.criado_em)}</td>
      <td>
        <div class="acoes-td">
          <button class="btn-icone editar" onclick="editarPublicacao(${p.id})" title="Editar">✏️</button>
          <button class="btn-icone eliminar" onclick="eliminarPublicacao(${p.id},'${esc(p.titulo).replace(/'/g,"\\'")}' )" title="Eliminar">🗑️</button>
        </div>
      </td>
    </tr>`).join('');
}

async function carregarAdminUtilizadores(busca = '') {
  if (!isAdmin()) return;
  const el = document.getElementById('tabela-utilizadores');
  if (!el) return;
  el.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:30px;">A carregar...</td></tr>';
  const dados = await chamarAPI({ action: 'listar_usuarios', busca });
  if (!dados.sucesso) { el.innerHTML = '<tr><td colspan="6">Erro ao carregar.</td></tr>'; return; }
  if (!dados.usuarios.length) { el.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:30px;">Nenhum utilizador encontrado.</td></tr>'; return; }
  el.innerHTML = dados.usuarios.map(u => `
    <tr>
      <td><strong>${esc(u.nome)}</strong></td>
      <td>${esc(u.email)}</td>
      <td>
        <select class="form-control" style="padding:5px;font-size:0.82rem;width:auto" onchange="alterarRole(${u.id},this.value)" ${u.id == estadoApp.sessao?.id ? 'disabled' : ''}>
          <option value="leitor"  ${u.role==='leitor' ?'selected':''}>Leitor</option>
          <option value="editor"  ${u.role==='editor' ?'selected':''}>Editor</option>
          <option value="admin"   ${u.role==='admin'  ?'selected':''}>Admin</option>
        </select>
      </td>
      <td><span class="badge badge-${u.ativo?'ativo':'inativo'}">${u.ativo?'Activo':'Inactivo'}</span></td>
      <td>${formatarData(u.data_registo)}</td>
      <td>
        <div class="acoes-td">
          <button class="btn-icone editar" onclick="toggleUtilizador(${u.id})" title="${u.ativo?'Desactivar':'Activar'}">${u.ativo?'🔒':'🔓'}</button>
          ${u.id != estadoApp.sessao?.id ? `<button class="btn-icone eliminar" onclick="eliminarUtilizador(${u.id},'${esc(u.nome).replace(/'/g,"\\'")}' )" title="Eliminar">🗑️</button>` : ''}
        </div>
      </td>
    </tr>`).join('');
}

// ── Operações Admin ──
async function prepararFormPub(id = null) {
  const cats = await chamarAPI({ action: 'listar_categorias' });
  const opsCat = cats.sucesso ? cats.categorias.map(c =>
    `<option value="${c.id}">${esc(c.nome)}</option>`).join('') : '';

  document.getElementById('form-pub-titulo').value = '';
  document.getElementById('form-pub-resumo').value = '';
  document.getElementById('form-pub-conteudo').value = '';
  document.getElementById('form-pub-id').value = id || '';
  document.getElementById('form-pub-cat').innerHTML = `<option value="">-- Sem categoria --</option>${opsCat}`;

  if (id) {
    const dados = await chamarAPI({ action: 'obter_publicacao', id });
    if (dados.sucesso) {
      const p = dados.publicacao;
      document.getElementById('form-pub-titulo').value = p.titulo;
      document.getElementById('form-pub-resumo').value = p.resumo || '';
      document.getElementById('form-pub-conteudo').value = p.conteudo;
      document.getElementById('form-pub-tipo').value = p.tipo;
      document.getElementById('form-pub-cat').value = p.categoria_id || '';
      document.getElementById('form-pub-destaque').checked = !!p.destaque;
      document.getElementById('form-pub-publicado').checked = !!p.publicado;
    }
  }

  carregarAdminPagina('nova-pub');
  document.getElementById('admin-nova-pub-titulo').textContent = id ? 'Editar Publicação' : 'Nova Publicação';
}

function editarPublicacao(id) { prepararFormPub(id); }

async function guardarPublicacao() {
  const form = document.getElementById('form-nova-pub');
  const formData = new FormData(form);
  formData.set('action', 'guardar_publicacao');
  formData.set('destaque', document.getElementById('form-pub-destaque').checked ? '1' : '0');
  formData.set('publicado', document.getElementById('form-pub-publicado').checked ? '1' : '0');

  const btn = document.getElementById('btn-guardar-pub');
  btn.disabled = true; btn.textContent = 'A guardar...';

  try {
    const resp = await fetch(API, { method: 'POST', body: formData });
    const dados = await resp.json();
    if (dados.sucesso) {
      mostrarToast(dados.mensagem, 'sucesso');
      carregarAdminPagina('publicacoes');
    } else {
      mostrarToast(dados.mensagem, 'erro');
    }
  } catch(e) {
    mostrarToast('Erro ao guardar.', 'erro');
  }
  btn.disabled = false; btn.textContent = '💾 Guardar Publicação';
}

async function eliminarPublicacao(id, titulo) {
  if (!confirm(`Eliminar "${titulo}"?\nEsta acção não pode ser desfeita.`)) return;
  const dados = await chamarAPI({ action: 'eliminar_publicacao' }, { id });
  if (dados.sucesso) { mostrarToast(dados.mensagem, 'sucesso'); carregarAdminPublicacoes(); }
  else mostrarToast(dados.mensagem, 'erro');
}

async function alterarRole(id, role) {
  const dados = await chamarAPI({ action: 'alterar_role' }, { id, role });
  mostrarToast(dados.mensagem || 'Actualizado.', dados.sucesso ? 'sucesso' : 'erro');
}

async function toggleUtilizador(id) {
  const dados = await chamarAPI({ action: 'toggle_usuario' }, { id });
  if (dados.sucesso) { mostrarToast(dados.mensagem, 'sucesso'); carregarAdminUtilizadores(); }
  else mostrarToast(dados.mensagem, 'erro');
}

async function eliminarUtilizador(id, nome) {
  if (!confirm(`Eliminar o utilizador "${nome}"?\nEsta acção não pode ser desfeita.`)) return;
  const dados = await chamarAPI({ action: 'eliminar_usuario' }, { id });
  if (dados.sucesso) { mostrarToast(dados.mensagem, 'sucesso'); carregarAdminUtilizadores(); }
  else mostrarToast(dados.mensagem, 'erro');
}

// ── Categorias ──
async function carregarCategorias() {
  const dados = await chamarAPI({ action: 'listar_categorias' });
  if (!dados.sucesso) return;
  const navCats = document.getElementById('nav-categorias');
  if (navCats) {
    navCats.innerHTML = dados.categorias.map(c =>
      `<li><a href="#" onclick="filtrarPorCategoria('${esc(c.slug)}')">${esc(c.nome)} <small>(${c.total_pubs})</small></a></li>`
    ).join('');
  }
}

// ── Funções auxiliares ──
async function chamarAPI(params, postData = null) {
  try {
    let url = API, opts = {};
    if (postData) {
      const fd = new URLSearchParams({ ...params, ...postData });
      opts = { method: 'POST', body: fd, headers: { 'Content-Type': 'application/x-www-form-urlencoded' } };
    } else {
      url += '?' + new URLSearchParams(params).toString();
    }
    const resp = await fetch(url, opts);
    return await resp.json();
  } catch(e) {
    console.error('API Error:', e);
    return { sucesso: false, mensagem: 'Erro de comunicação.' };
  }
}

function isAdmin() {
  return estadoApp.sessao && estadoApp.sessao.role === 'admin';
}

function mostrarToast(mensagem, tipo = 'info') {
  const container = document.getElementById('toast-container');
  if (!container) return;
  const icones = { sucesso: '✅', erro: '❌', info: 'ℹ️', aviso: '⚠️' };
  const toast = document.createElement('div');
  toast.className = `toast ${tipo}`;
  toast.innerHTML = `<span class="toast-icone">${icones[tipo]||'ℹ️'}</span><span class="toast-texto">${mensagem}</span>`;
  container.appendChild(toast);
  setTimeout(() => { toast.style.opacity = '0'; toast.style.transform = 'translateX(100px)'; setTimeout(() => toast.remove(), 300); }, 3500);
}

function mostrarLoadingEl(el) {
  el.innerHTML = `<div style="text-align:center;padding:50px;color:var(--texto-medio)">
    <div class="spinner" style="margin:0 auto 14px"></div>
    <p>A carregar...</p>
  </div>`;
}

function erroHTML(msg = 'Ocorreu um erro.') {
  return `<div class="estado-vazio"><div class="icone">⚠️</div><h3>${msg}</h3></div>`;
}

function formatarData(dataStr) {
  if (!dataStr) return '';
  const d = new Date(dataStr);
  return d.toLocaleDateString('pt-AO', { day: '2-digit', month: 'short', year: 'numeric' });
}

function capitalize(str) { return str ? str.charAt(0).toUpperCase() + str.slice(1) : ''; }

function esc(str) {
  if (!str) return '';
  return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');
}

function tipoEmoji(tipo) {
  const emojis = { noticia: '📰', evento: '🗓️', artigo: '📝', actividade: '🎯' };
  return emojis[tipo] || '📄';
}

function partilhar(rede, titulo) {
  const url = encodeURIComponent(window.location.href);
  const texto = encodeURIComponent(titulo);
  const links = {
    facebook: `https://www.facebook.com/sharer/sharer.php?u=${url}`,
    twitter: `https://twitter.com/intent/tweet?text=${texto}&url=${url}`
  };
  if (links[rede]) window.open(links[rede], '_blank', 'width=600,height=400');
}

function configurarEventos() {
  // Hamburger menu
  document.getElementById('hamburger')?.addEventListener('click', () => {
    document.querySelector('nav.main-nav')?.classList.toggle('aberto');
  });

  // Fechar modal ao clicar fora
  document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', function(e) {
      if (e.target === this) this.classList.remove('aberto');
    });
  });

  // Enter na pesquisa
  document.getElementById('input-busca')?.addEventListener('keypress', e => {
    if (e.key === 'Enter') realizarBusca();
  });
  document.getElementById('input-busca-admin-pubs')?.addEventListener('input', e => {
    clearTimeout(window.buscaTimer);
    window.buscaTimer = setTimeout(() => carregarAdminPublicacoes(e.target.value), 400);
  });
  document.getElementById('input-busca-admin-users')?.addEventListener('input', e => {
    clearTimeout(window.buscaTimer2);
    window.buscaTimer2 = setTimeout(() => carregarAdminUtilizadores(e.target.value), 400);
  });
}

function realizarBusca() {
  estadoApp.busca = document.getElementById('input-busca')?.value || '';
  estadoApp.filtroTipo = '';
  navegarPara('noticias');
  carregarLista('noticia');
}

function limparBusca() {
  estadoApp.busca = '';
  estadoApp.filtroCategoria = '';
  if (document.getElementById('input-busca')) document.getElementById('input-busca').value = '';
  carregarLista(estadoApp.filtroTipo || 'noticia');
}
