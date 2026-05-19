-- IPIL NEWS - Base de Dados
-- Criado para MySQL

CREATE DATABASE IF NOT EXISTS ipil_news_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ipil_news_portal;

-- Tabela de utilizadores
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'editor', 'leitor') DEFAULT 'leitor',
    avatar VARCHAR(255) DEFAULT NULL,
    data_registo DATETIME DEFAULT CURRENT_TIMESTAMP,
    ultimo_login DATETIME DEFAULT NULL,
    ativo TINYINT(1) DEFAULT 1
);

-- Tabela de categorias
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(80) NOT NULL,
    slug VARCHAR(80) NOT NULL UNIQUE,
    descricao TEXT,
    cor VARCHAR(20) DEFAULT '#E87722',
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de publicações (notícias, eventos, artigos, actividades)
CREATE TABLE IF NOT EXISTS publicacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    resumo TEXT,
    conteudo LONGTEXT NOT NULL,
    tipo ENUM('noticia', 'evento', 'artigo', 'actividade') NOT NULL DEFAULT 'noticia',
    categoria_id INT,
    autor_id INT NOT NULL,
    imagem VARCHAR(255) DEFAULT NULL,
    destaque TINYINT(1) DEFAULT 0,
    publicado TINYINT(1) DEFAULT 1,
    visualizacoes INT DEFAULT 0,
    data_evento DATE DEFAULT NULL,
    local_evento VARCHAR(255) DEFAULT NULL,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL,
    FOREIGN KEY (autor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabela de comentários
CREATE TABLE IF NOT EXISTS comentarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    publicacao_id INT NOT NULL,
    user_id INT,
    nome VARCHAR(100),
    email VARCHAR(150),
    conteudo TEXT NOT NULL,
    aprovado TINYINT(1) DEFAULT 0,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (publicacao_id) REFERENCES publicacoes(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Tabela de configurações do site
CREATE TABLE IF NOT EXISTS configuracoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    chave VARCHAR(100) NOT NULL UNIQUE,
    valor TEXT,
    descricao VARCHAR(255)
);

-- Inserir admin padrão (senha: admin123)
INSERT INTO users (nome, email, password, role) VALUES 
('Administrador', 'admin@ipil.ao', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Editor IPIL', 'editor@ipil.ao', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'editor'),
('Maria António', 'maria@ipil.ao', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'leitor'),
('João Domingos', 'joao@ipil.ao', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'leitor');

-- Inserir categorias
INSERT INTO categorias (nome, slug, descricao, cor) VALUES 
('Académico', 'academico', 'Notícias e informações académicas', '#E87722'),
('Institucional', 'institucional', 'Comunicados e informações institucionais', '#8B4513'),
('Desporto', 'desporto', 'Actividades desportivas e competições', '#D2691E'),
('Cultura', 'cultura', 'Eventos culturais e artísticos', '#A0522D'),
('Tecnologia', 'tecnologia', 'Inovação e tecnologia no IPIL', '#CD853F'),
('Internacional', 'internacional', 'Parcerias e intercâmbios internacionais', '#B8860B');

-- Inserir publicações de exemplo
INSERT INTO publicacoes (titulo, slug, resumo, conteudo, tipo, categoria_id, autor_id, destaque, data_evento, local_evento) VALUES 
(
    'IPIL recebe acreditação internacional de excelência académica',
    'ipil-acreditacao-internacional',
    'O Instituto Politécnico Industrial de Luanda recebeu esta semana a acreditação internacional que reconhece a qualidade do ensino técnico e profissional.',
    '<p>O <strong>Instituto Politécnico Industrial de Luanda (IPIL)</strong> alcançou um marco histórico ao receber a acreditação internacional de excelência académica, concedida pela Associação Internacional de Instituições de Ensino Técnico e Profissional.</p><p>Esta distinção reconhece a qualidade do corpo docente, a modernização das infraestruturas e o índice de empregabilidade dos graduados, que atinge os 78% nos primeiros seis meses após a formatura.</p><p>O Director-Geral do IPIL, Prof. Dr. António Luvualu, declarou que este é o resultado de anos de investimento na qualidade do ensino. "Estamos a formar profissionais qualificados que Angola precisa para o seu desenvolvimento," afirmou.</p><p>A cerimónia de entrega do certificado decorrerá no próximo mês no auditório principal da instituição, com a presença de entidades governamentais e parceiros internacionais.</p>',
    'noticia', 1, 1, 1, NULL, NULL
),
(
    'Inscrições abertas para o ano lectivo 2025/2026',
    'inscricoes-abertas-2025-2026',
    'O IPIL abre oficialmente as inscrições para os cursos técnicos e profissionais do ano lectivo 2025/2026. Conheça os requisitos e prazos.',
    '<p>O Instituto Politécnico Industrial de Luanda (IPIL) informa que estão abertas as inscrições para o <strong>ano lectivo 2025/2026</strong>.</p><p>As inscrições decorrem de 1 de Fevereiro a 30 de Março de 2025, nas secretarias de cada departamento, de segunda a sexta-feira, das 8h às 16h.</p><h3>Cursos disponíveis:</h3><ul><li>Electrotecnia e Electrónica</li><li>Mecânica Industrial</li><li>Informática e Sistemas</li><li>Construção Civil</li><li>Gestão e Administração</li><li>Energias Renováveis</li></ul><p><strong>Documentos necessários:</strong> Certificado de habilitações, Bilhete de Identidade, 2 fotografias tipo passe e comprovativo de residência.</p>',
    'noticia', 1, 2, 1, NULL, NULL
),
(
    'I Feira de Ciência e Inovação IPIL 2025',
    'feira-ciencia-inovacao-2025',
    'O IPIL organiza a sua primeira Feira de Ciência e Inovação, onde alunos e docentes apresentarão projectos de investigação aplicada.',
    '<p>O Instituto Politécnico Industrial de Luanda tem o prazer de anunciar a realização da <strong>I Feira de Ciência e Inovação IPIL 2025</strong>, um evento que celebra o talento e a criatividade dos nossos estudantes e docentes.</p><p>Durante dois dias, o campus do IPIL transformar-se-á num espaço de partilha de conhecimento, inovação e empreendedorismo tecnológico.</p><p>Poderão participar alunos de todos os cursos, individualmente ou em grupo, com projectos nas áreas de engenharia, tecnologia, sustentabilidade e gestão.</p><p><strong>Prémios:</strong> Os três melhores projectos receberão bolsas de estudo e materiais para desenvolvimento dos seus protótipos.</p>',
    'evento', 5, 1, 1, '2025-05-15', 'Campus Principal do IPIL, Luanda'
),
(
    'Torneio Desportivo Inter-Departamentos 2025',
    'torneio-desportivo-inter-departamentos',
    'Arranca a terceira edição do Torneio Desportivo Inter-Departamentos com competições de futebol, basquetebol e atletismo.',
    '<p>O Departamento de Desporto e Bem-Estar do IPIL anuncia o início do <strong>III Torneio Desportivo Inter-Departamentos</strong>, uma iniciativa que promove a integração, o espírito de equipa e a vida saudável entre a comunidade académica.</p><p>As competições terão lugar nos campos desportivos do IPIL durante o mês de Abril, com participação esperada de mais de 300 estudantes.</p><p><strong>Modalidades:</strong> Futebol 7, Basquetebol 3x3, Atletismo (100m e 400m), Voleibol e Xadrez.</p><p>As inscrições das equipas devem ser feitas junto dos Delegados de Turma até 20 de Março.</p>',
    'evento', 3, 2, 0, '2025-04-01', 'Campos Desportivos do IPIL'
),
(
    'Parceria com universidade portuguesa abre portas a intercâmbios',
    'parceria-universidade-portuguesa',
    'O IPIL assinou um protocolo de cooperação com o Instituto Politécnico de Leiria que permitirá intercâmbios de estudantes e docentes.',
    '<p>O Instituto Politécnico Industrial de Luanda assinou esta semana um <strong>Protocolo de Cooperação</strong> com o Instituto Politécnico de Leiria, Portugal, abrindo novas oportunidades para estudantes e docentes de ambas as instituições.</p><p>O acordo prevê intercâmbio de estudantes por períodos de seis meses, missões de docentes visitantes, desenvolvimento conjunto de materiais didácticos e investigação aplicada nas áreas de engenharia e tecnologia.</p><p>Num primeiro momento, serão disponibilizadas 10 vagas para estudantes angolanos realizarem um semestre em Leiria, com bolsas parciais de apoio.</p>',
    'noticia', 6, 1, 0, NULL, NULL
),
(
    'Workshop de Energias Renováveis para docentes',
    'workshop-energias-renovaveis-docentes',
    'O IPIL promove uma formação intensiva sobre energias renováveis e sustentabilidade para actualização do corpo docente.',
    '<p>O IPIL, em parceria com a Agência Nacional de Energia (ANENE), promove um <strong>Workshop Intensivo sobre Energias Renováveis e Sustentabilidade</strong> destinado ao corpo docente da área tecnológica.</p><p>A formação, com duração de três dias, abordará temas como energia solar fotovoltaica, energia eólica, eficiência energética e gestão de mini-redes eléctricas.</p><p>Os formadores são especialistas nacionais e internacionais com vasta experiência prática no sector energético angolano e africano.</p>',
    'actividade', 5, 2, 0, '2025-03-20', 'Laboratório de Energias, Bloco C'
),
(
    'Exposição fotográfica "IPIL: 40 anos de história"',
    'exposicao-fotografica-ipil-40-anos',
    'Uma exposição fotográfica celebra os 40 anos de história do IPIL com imagens raras do arquivo institucional.',
    '<p>Para celebrar os <strong>40 anos de existência</strong> do Instituto Politécnico Industrial de Luanda, a Biblioteca Central organiza uma exposição fotográfica que percorre a história da instituição desde a sua fundação.</p><p>A exposição reúne mais de 150 fotografias do arquivo histórico do IPIL, cedidas por ex-alunos, docentes e funcionários, retratando momentos marcantes da vida académica e institucional ao longo de quatro décadas.</p><p>A entrada é livre para toda a comunidade académica e o público em geral.</p>',
    'actividade', 4, 1, 0, '2025-04-10', 'Biblioteca Central do IPIL'
),
(
    'A Importância da Formação Técnica no Desenvolvimento de Angola',
    'importancia-formacao-tecnica-angola',
    'Artigo de opinião sobre o papel estratégico do ensino técnico e profissional no processo de desenvolvimento económico e social de Angola.',
    '<p>Angola atravessa um período de transformação económica profunda. A diversificação da economia, a industrialização e a modernização dos serviços exigem um capital humano qualificado e tecnicamente preparado. Neste contexto, o ensino técnico e profissional emerge como uma das alavancas mais poderosas do desenvolvimento sustentável.</p><p>O <strong>Instituto Politécnico Industrial de Luanda</strong> tem sido, ao longo das últimas décadas, um pilar fundamental na formação de técnicos especializados que hoje trabalham nos mais diversos sectores da economia angolana.</p><p>A aposta na formação dual — que combina a teoria com a prática em ambiente empresarial — tem-se revelado particularmente eficaz na preparação de jovens para o mercado de trabalho. Os dados mostram que os graduados do ensino técnico têm maiores taxas de empregabilidade e adaptabilidade profissional.</p><p>Para o futuro, é necessário continuar a investir na modernização dos laboratórios e equipamentos, na formação contínua dos docentes e no reforço das parcerias com o sector privado.</p>',
    'artigo', 1, 2, 0, NULL, NULL
);

-- Inserir configurações
INSERT INTO configuracoes (chave, valor, descricao) VALUES
('site_nome', 'IPIL NEWS', 'Nome do portal de notícias'),
('site_descricao', 'Portal de Notícias do Instituto Politécnico Industrial de Luanda', 'Descrição do site'),
('email_contacto', 'info@ipil.ao', 'Email de contacto'),
('telefone', '+244 222 000 000', 'Telefone de contacto'),
('endereco', 'Rua Principal, Luanda, Angola', 'Endereço da instituição'),
('noticias_por_pagina', '9', 'Número de notícias por página'),
('comentarios_auto_aprovacao', '0', 'Aprovar comentários automaticamente');
