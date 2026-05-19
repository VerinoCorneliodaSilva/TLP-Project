# 📰 IPIL NEWS — Portal de Notícias

**Portal oficial de notícias, eventos, artigos e actividades do Instituto Politécnico Industrial de Luanda.**

---

## 🗂️ Estrutura de Ficheiros

```
ipil_news/
├── index.html              ← Página principal (frontend SPA)
├── api.php                 ← API backend (todas as operações)
├── config.php              ← Configurações e conexão à BD
├── assets/
│   ├── css/
│   │   └── estilo.css      ← Folha de estilos completa
│   └── js/
│       └── app.js          ← JavaScript principal
├── uploads/                ← Imagens enviadas (criado automaticamente)
└── database/
    └── ipil_news.sql       ← Script de criação da base de dados
```

---

## ⚙️ Instalação Passo a Passo

### 1. Pré-requisitos
- **XAMPP**, **WAMP**, **LAMP** ou qualquer servidor com:
  - PHP 7.4 ou superior
  - MySQL 5.7 ou superior
  - Apache

### 2. Copiar os ficheiros
Copie a pasta `ipil_news/` para dentro de:
- **XAMPP (Windows):** `C:\xampp\htdocs\ipil_news\`
- **WAMP (Windows):** `C:\wamp64\www\ipil_news\`
- **Linux/Mac:** `/var/www/html/ipil_news/`

### 3. Criar a base de dados
1. Abra o **phpMyAdmin** em `http://localhost/phpmyadmin`
2. Clique em **"Nova"** (ou "New") para criar uma base de dados
3. Em alternativa, vá a **"Importar"** e seleccione o ficheiro `database/ipil_news.sql`
4. O script cria tudo automaticamente (tabelas + dados de exemplo)

### 4. Configurar a ligação à base de dados
Abra o ficheiro `config.php` e edite as credenciais:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // ← O seu utilizador MySQL
define('DB_PASS', '');            // ← A sua senha MySQL (vazio no XAMPP por padrão)
define('DB_NAME', 'ipil_news');
define('SITE_URL', 'http://localhost/ipil_news');  // ← URL do seu servidor
```

### 5. Criar pasta de uploads
Crie a pasta `uploads/` dentro de `ipil_news/` e dê permissões de escrita:
```bash
mkdir uploads
chmod 755 uploads    # Linux/Mac
```
No Windows, a pasta é criada automaticamente pelo PHP.

### 6. Aceder ao portal
Abra o navegador e vá a:
```
http://localhost/ipil_news/
```

---

## 🔐 Contas de Acesso (Pré-definidas)

| Email | Senha | Papel |
|-------|-------|-------|
| `admin@ipil.ao` | `password` | Administrador |
| `editor@ipil.ao` | `password` | Editor |
| `maria@ipil.ao` | `password` | Leitor |
| `joao@ipil.ao` | `password` | Leitor |

> ⚠️ **Mude as senhas após o primeiro acesso!**

---

## 👥 Papéis de Utilizador

| Papel | Permissões |
|-------|-----------|
| **Admin** | Acesso total: gerir utilizadores, publicações, configurações |
| **Editor** | Criar, editar e publicar conteúdo |
| **Leitor** | Apenas leitura do portal público |

---

## 🌟 Funcionalidades

### Portal Público
- ✅ Página inicial com destaques e notícias recentes
- ✅ Secções separadas: Notícias, Eventos, Artigos, Actividades
- ✅ Filtros por categoria e pesquisa
- ✅ Artigo completo com partilha social
- ✅ Paginação de resultados
- ✅ Sidebar com categorias e publicações recentes
- ✅ Calendário de eventos com data e local
- ✅ Design responsivo (mobile, tablet, desktop)

### Autenticação
- ✅ Login e logout seguros
- ✅ Registo de novos utilizadores
- ✅ Gestão de sessões PHP

### Painel Administrador
- ✅ Dashboard com estatísticas
- ✅ Listar, criar, editar e eliminar publicações
- ✅ Upload de imagens para publicações
- ✅ Gerir utilizadores (alterar papel, activar/desactivar, eliminar)
- ✅ Pesquisa em tempo real de publicações e utilizadores
- ✅ Controlo de acesso por papel (admin/editor)

---

## 🎨 Paleta de Cores

| Cor | Código | Uso |
|-----|--------|-----|
| Laranja Principal | `#E87722` | Botões, destaques, links |
| Laranja Escuro | `#C45E0A` | Hover states |
| Castanho | `#6B3A1F` | Fundo do header, sidebar admin |
| Castanho Médio | `#8B4513` | Textos secundários |
| Branco | `#FFFFFF` | Fundo principal, cards |
| Creme | `#FDF6EF` | Fundo alternativo |

---

## 🛠️ Tecnologias Utilizadas

- **Frontend:** HTML5, CSS3, JavaScript (Vanilla ES6+)
- **Backend:** PHP 7.4+ (PDO para base de dados)
- **Base de Dados:** MySQL 5.7+
- **Tipografia:** Google Fonts (Playfair Display + Source Sans 3)
- **Arquitectura:** SPA (Single Page Application) com API REST em PHP

---

## 🔧 Personalização

### Alterar o nome da instituição
Edite em `config.php`:
```php
define('SITE_NAME', 'IPIL NEWS');
define('SITE_DESC', 'Portal de Notícias do Instituto Politécnico Industrial de Luanda');
```

### Alterar cores
Edite as variáveis CSS no início de `assets/css/estilo.css`:
```css
:root {
  --laranja: #E87722;
  --castanho: #6B3A1F;
  /* ... */
}
```

### Adicionar categorias
Insira directamente na base de dados:
```sql
INSERT INTO categorias (nome, slug, descricao) 
VALUES ('Nova Categoria', 'nova-categoria', 'Descrição');
```

---

## 🐛 Resolução de Problemas

**"Erro de conexão à base de dados"**
→ Verifique as credenciais em `config.php`

**"As imagens não aparecem"**
→ Verifique se a pasta `uploads/` existe e tem permissões de escrita

**"Página em branco"**
→ Active a exibição de erros PHP ou verifique o log do Apache

**"Login não funciona"**
→ Certifique-se que o MySQL está a correr e que importou o ficheiro SQL

---

## 📞 Suporte

Para questões técnicas, contacte o Departamento de Informática do IPIL:
- 📧 ti@ipil.ao
- 📞 +244 222 000 000

---

*IPIL NEWS © 2025 — Desenvolvido pelo Departamento de Informática do IPIL*
