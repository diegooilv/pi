CREATE DATABASE IF NOT EXISTS noesis CHARACTER
SET
    utf8mb4 COLLATE utf8mb4_unicode_ci;

USE noesis;

CREATE TABLE
    users (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        username VARCHAR(50) NOT NULL UNIQUE,
        email VARCHAR(150) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        bio TEXT,
        image_url VARCHAR(500),
        role ENUM ('user', 'admin') NOT NULL DEFAULT 'user',
        active BOOLEAN NOT NULL DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        disabled_at DATETIME DEFAULT NULL
    );

CREATE TABLE
    session_tokens (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT UNSIGNED NOT NULL,
        token_hash CHAR(64) NOT NULL,
        expires_at TIMESTAMP NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uq_session_token_hash (token_hash),
        KEY idx_session_tokens_expires (expires_at),
        CONSTRAINT fk_session_tokens_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
    );

CREATE TABLE
    reset_tokens (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT UNSIGNED NOT NULL,
        token_hash CHAR(64) NOT NULL,
        expires_at TIMESTAMP NOT NULL,
        used BOOLEAN NOT NULL DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uq_reset_token_hash (token_hash),
        KEY idx_reset_tokens_expires (expires_at),
        CONSTRAINT fk_reset_tokens_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
    );

CREATE TABLE
    categories (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL UNIQUE
    );

CREATE TABLE
    preferences (
        user_id INT UNSIGNED NOT NULL,
        category_id INT UNSIGNED NOT NULL,
        PRIMARY KEY (user_id, category_id),
        CONSTRAINT fk_preferences_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
        CONSTRAINT fk_preferences_category FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE CASCADE
    );

CREATE TABLE
    posts (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        body TEXT NOT NULL,
        image VARCHAR(500),
        reading_time TINYINT UNSIGNED,
        status ENUM ('published', 'archived') NOT NULL DEFAULT 'published',
        author_id INT UNSIGNED NOT NULL,
        category_id INT UNSIGNED NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        deleted_at DATETIME DEFAULT NULL,
        KEY idx_posts_author (author_id),
        KEY idx_posts_category (category_id),
        KEY idx_posts_status (status),
        CONSTRAINT fk_posts_author FOREIGN KEY (author_id) REFERENCES users (id) ON DELETE CASCADE,
        CONSTRAINT fk_posts_category FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE RESTRICT
    );

CREATE TABLE
    materials (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        image VARCHAR(500),
        type ENUM ('pdf', 'link', 'book') NOT NULL,
        url VARCHAR(500),
        author_id INT UNSIGNED NOT NULL,
        category_id INT UNSIGNED NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        deleted_at DATETIME DEFAULT NULL,
        KEY idx_materials_author (author_id),
        KEY idx_materials_category (category_id),
        CONSTRAINT fk_materials_author FOREIGN KEY (author_id) REFERENCES users (id) ON DELETE CASCADE,
        CONSTRAINT fk_materials_category FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE RESTRICT
    );

CREATE TABLE
    reports_posts (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT UNSIGNED NOT NULL,
        post_id INT UNSIGNED NOT NULL,
        reason TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uq_report_post_user (user_id, post_id),
        KEY idx_reports_posts_post (post_id),
        CONSTRAINT fk_reports_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
        CONSTRAINT fk_reports_post FOREIGN KEY (post_id) REFERENCES posts (id) ON DELETE CASCADE
    );

CREATE TABLE
    reports_materials (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT UNSIGNED NOT NULL,
        material_id INT UNSIGNED NOT NULL,
        reason TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uq_report_material_user (user_id, material_id),
        KEY idx_reports_materials_material (material_id),
        CONSTRAINT fk_reports_material_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
        CONSTRAINT fk_reports_material FOREIGN KEY (material_id) REFERENCES materials (id) ON DELETE CASCADE
    );

CREATE TABLE
    suggestions (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT UNSIGNED NOT NULL,
        title VARCHAR(255) NOT NULL,
        description TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        KEY idx_suggestions_user (user_id),
        CONSTRAINT fk_suggestions_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
    );

CREATE TABLE
    contacts (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(150) NOT NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        KEY idx_contacts_email (email)
    );

-- Seed
INSERT INTO
    categories (id, name)
VALUES
    (1, 'Filosofia Antiga'),
    (2, 'Filosofia Medieval'),
    (3, 'Filosofia Moderna'),
    (4, 'Filosofia Contemporânea'),
    (5, 'Ética'),
    (6, 'Lógica'),
    (7, 'Epistemologia'),
    (8, 'Estética'),
    (9, 'Política'),
    (10, 'Metafísica');

INSERT INTO
    users (
        id,
        name,
        username,
        email,
        password_hash,
        bio,
        role
    )
VALUES
    (
        1,
        'Administrador Noesis',
        'admin',
        'admin@noesis.local',
        '$2y$12$LWHtbq5wkR3dZa9f1Imh/uWlHqi12SPVDPltfedGlZs36s8cQyVOS',
        'Administrador da plataforma Noesis.',
        'admin'
    ),
    (
        2,
        'Lucas Ferreira',
        'lucasferreira',
        'lucas@noesis.local',
        '$2y$12$LWHtbq5wkR3dZa9f1Imh/uWlHqi12SPVDPltfedGlZs36s8cQyVOS',
        'Estudante interessado em filosofia antiga, ética e pensamento político.',
        'user'
    ),
    (
        3,
        'Mariana Costa',
        'marianacosta',
        'mariana@noesis.local',
        '$2y$12$LWHtbq5wkR3dZa9f1Imh/uWlHqi12SPVDPltfedGlZs36s8cQyVOS',
        'Interessada em filosofia moderna, conhecimento e pensamento crítico.',
        'user'
    ),
    (
        4,
        'Rafael Mendes',
        'rafael.mendes',
        'rafael@noesis.local',
        '$2y$12$LWHtbq5wkR3dZa9f1Imh/uWlHqi12SPVDPltfedGlZs36s8cQyVOS',
        'Entusiasta de filosofia política e filosofia contemporânea.',
        'user'
    ),
    (
        5,
        'Sofia Almeida',
        'sofiaalmeida',
        'sofia@noesis.local',
        '$2y$12$LWHtbq5wkR3dZa9f1Imh/uWlHqi12SPVDPltfedGlZs36s8cQyVOS',
        'Interessada em estética, literatura e filosofia medieval.',
        'user'
    );

INSERT INTO
    posts (title, body, reading_time, author_id, category_id)
VALUES
    (
        'Conhecer a si mesmo: o ponto de partida da filosofia',
        'A inscrição "Conhece-te a ti mesmo", associada à tradição do Oráculo de Delfos, representa uma das questões fundamentais da filosofia. Sócrates utilizava o questionamento como instrumento para examinar crenças, opiniões e convicções.

O autoconhecimento não significa apenas reconhecer características pessoais, mas também investigar os motivos pelos quais pensamos e agimos de determinada maneira.

Quando questionamos nossas próprias certezas, abrimos espaço para reconhecer limitações e desenvolver uma compreensão mais profunda sobre o mundo.

Talvez a filosofia comece justamente quando deixamos de aceitar nossas ideias como verdades absolutas.',
        5,
        2,
        1
    ),
    (
        'A alegoria da caverna e a realidade que enxergamos',
        'Em A República, Platão apresenta a alegoria da caverna para discutir a relação entre aparência e realidade.

Na narrativa, prisioneiros permanecem acorrentados dentro de uma caverna, observando sombras projetadas em uma parede. Como nunca conheceram outra realidade, acreditam que aquelas imagens representam tudo o que existe.

Quando um dos prisioneiros consegue sair, descobre um mundo diferente daquele que conhecia. Inicialmente, a luz provoca desconforto, mas gradualmente ele consegue compreender aquilo que antes estava oculto.

A alegoria permite refletir sobre conhecimento, educação e pensamento crítico. Quantas das nossas próprias convicções são resultado de experiências limitadas?

Aprender também pode significar questionar aquilo que sempre consideramos verdadeiro.',
        6,
        2,
        7
    ),
    (
        'A liberdade individual possui limites?',
        'A liberdade é um dos conceitos centrais da filosofia política. Entretanto, viver em sociedade significa compartilhar espaços, direitos e responsabilidades com outras pessoas.

John Stuart Mill, em sua obra Sobre a Liberdade, defendeu que a intervenção sobre a liberdade individual deveria ser justificada principalmente pela necessidade de evitar danos a terceiros.

Essa perspectiva apresenta uma questão importante: até que ponto podemos agir livremente sem prejudicar outras pessoas?

A liberdade não precisa ser compreendida como ausência completa de limites. Ela também envolve responsabilidade, convivência e respeito aos direitos individuais.

O desafio está em encontrar um equilíbrio entre autonomia pessoal e vida coletiva.',
        5,
        4,
        9
    ),
    (
        'Descartes e a dúvida como caminho para o conhecimento',
        'René Descartes desenvolveu um método filosófico baseado na dúvida metódica. Sua proposta consistia em questionar conhecimentos que pudessem apresentar alguma possibilidade de erro.

Ao colocar em dúvida suas percepções e crenças, Descartes procurava encontrar uma certeza que resistisse a qualquer questionamento.

Nesse processo, chegou à conhecida formulação: penso, logo existo.

A existência do pensamento seria uma certeza impossível de negar enquanto o próprio ato de duvidar estivesse acontecendo.

A proposta cartesiana influenciou profundamente a filosofia moderna e continua relevante para discussões sobre conhecimento, razão e certeza.',
        5,
        3,
        3
    ),
    (
        'O que torna uma ação moralmente correta?',
        'A ética investiga os fundamentos das nossas ações e os critérios utilizados para avaliar o comportamento humano.

Immanuel Kant defendia que a moralidade não deveria depender exclusivamente das consequências de uma ação, mas também dos princípios que orientam nossa vontade.

Seu imperativo categórico propõe que nossas máximas de ação possam ser universalizadas, isto é, que possamos desejar que todos ajam segundo o mesmo princípio.

Essa perspectiva levanta questões sobre honestidade, responsabilidade e respeito às pessoas.

Uma ação continua sendo correta quando ninguém está observando? A intenção importa tanto quanto o resultado?

Essas perguntas demonstram como a reflexão ética está presente nas decisões cotidianas.',
        6,
        3,
        5
    ),
    (
        'A filosofia ainda é necessária na sociedade atual?',
        'Em uma sociedade marcada pela velocidade da informação, pela tecnologia e pela circulação constante de opiniões, a filosofia continua desempenhando um papel importante.

Pensar filosoficamente significa investigar argumentos, questionar pressupostos e analisar diferentes perspectivas antes de aceitar uma conclusão.

O desenvolvimento tecnológico amplia nossas possibilidades, mas também cria questões sobre privacidade, inteligência artificial, responsabilidade e desigualdade.

Esses problemas não são exclusivamente técnicos. Eles envolvem decisões humanas e valores sociais.

A filosofia não oferece respostas definitivas para todos os problemas, mas fornece instrumentos para compreender melhor as perguntas que precisamos enfrentar.

Pensar criticamente continua sendo uma necessidade.',
        5,
        4,
        4
    ),
    (
        'A beleza depende de quem observa?',
        'A estética é o campo da filosofia dedicado à investigação da beleza, da arte e da experiência estética.

Durante a história da filosofia, diferentes pensadores procuraram compreender se a beleza possui características universais ou se depende das experiências e percepções individuais.

Platão relacionava a beleza a uma dimensão ideal, enquanto outras perspectivas valorizam a experiência sensível e a interpretação de cada observador.

Uma obra pode provocar admiração em uma pessoa e indiferença em outra. Isso significa que qualquer julgamento estético é válido?

A discussão demonstra que a experiência artística envolve percepção, cultura, contexto e reflexão.',
        4,
        5,
        8
    );

-- --------------------------------------------------------
-- Noesis – Posts adicionais (com imagem)
-- Categorias: 1 Antiga | 2 Medieval | 3 Moderna | 4 Contemporânea | 5 Ética
--             6 Lógica | 7 Epistemologia | 8 Estética | 9 Política | 10 Metafísica
-- Imagens: Wikimedia Commons (domínio público) via Special:FilePath
-- --------------------------------------------------------

INSERT INTO
    posts (
        title,
        body,
        image,
        reading_time,
        author_id,
        category_id
    )
VALUES
    (
        'Deus está morto: o que Nietzsche quis dizer com isso?',
        'A frase "Deus está morto" aparece em A Gaia Ciência, de Friedrich Nietzsche, e é uma das mais citadas e mais mal compreendidas da história da filosofia. Ela não é, antes de tudo, uma declaração de ateísmo militante.

Nietzsche descreve um acontecimento cultural: a fé cristã deixou de ser o fundamento incontestável da moral, da política e do sentido da vida na Europa. Ciência, secularização e crítica histórica haviam corroído as bases sobre as quais os valores ocidentais repousavam.

O problema, para ele, é o que vem depois. Se os valores eram sustentados por uma crença que já não se sustenta, o que impede o colapso de tudo o que foi construído sobre ela? Nietzsche chama esse risco de niilismo: a sensação de que nada tem valor ou direção.

A saída que ele propõe não é voltar ao passado, mas criar novos valores, afirmando a vida em vez de negá-la. É nesse contexto que surgem ideias como a do eterno retorno e a do além-do-homem.

Mesmo para quem discorda de suas conclusões, a pergunta permanece atual: de onde tiramos o sentido quando as antigas certezas já não bastam?',
        'https://commons.wikimedia.org/wiki/Special:FilePath/Nietzsche1882_detail.jpg?width=1000',
        6,
        4,
        4
    ),
    (
        'Aristóteles e a busca pela vida boa',
        'Para Aristóteles, toda ação humana visa algum bem. Mas existe um bem que desejamos por si mesmo e não como meio para outra coisa? Na Ética a Nicômaco, ele responde que sim: a eudaimonia, termo geralmente traduzido como felicidade ou florescimento.

Ao contrário da ideia moderna de felicidade como sensação agradável, a eudaimonia é uma atividade. Consiste em viver bem de acordo com a razão e com a excelência própria do ser humano, aquilo que os gregos chamavam de virtude.

As virtudes, segundo Aristóteles, não nascem prontas. Tornamo-nos corajosos praticando atos corajosos e justos praticando atos justos. O caráter se forma pelo hábito, e é por isso que a educação e a convivência importam tanto.

Outra ideia central é a do meio-termo. A coragem, por exemplo, fica entre a covardia e a temeridade. Não se trata de uma média matemática, mas de encontrar a ação adequada para cada situação, o que exige prudência.

Essa visão convida a uma pergunta simples e difícil: que tipo de pessoa estamos nos tornando com as escolhas que repetimos todos os dias?',
        'https://commons.wikimedia.org/wiki/Special:FilePath/Aristotle-Raphael.JPG?width=800',
        5,
        2,
        1
    ),
    (
        'O que é justiça? A pergunta que atravessa A República',
        'Antes de descrever a cidade ideal, Platão faz uma pergunta aparentemente simples em A República: o que é a justiça? O livro inteiro nasce da tentativa de responder a ela.

No primeiro livro, o sofista Trasímaco afirma que a justiça nada mais é do que o interesse do mais forte. Em seguida, Glauco propõe o conto do anel de Giges: se alguém pudesse ficar invisível e agir sem ser punido, ainda assim escolheria ser justo?

Para responder, Platão compara a alma à cidade. Assim como a cidade é justa quando cada classe cumpre sua função, a alma é justa quando razão, coragem e desejo estão em harmonia, com a razão no comando.

Nessa visão, a justiça não é apenas um conjunto de regras externas, mas uma ordem interior que faz bem a quem a possui. Ser injusto seria viver em conflito consigo mesmo.

É possível discordar do modelo político que Platão desenha a partir disso, mas o desafio do anel de Giges continua incômodo: agimos bem por convicção ou por medo das consequências?',
        'https://commons.wikimedia.org/wiki/Special:FilePath/Plato_by_Raphael.png?width=800',
        6,
        4,
        9
    ),
    (
        'Ousar saber: Kant e o que é o esclarecimento',
        'Em 1784, Immanuel Kant publicou um pequeno texto respondendo a uma pergunta de uma revista: o que é o esclarecimento? Sua resposta ficou famosa: é a saída do ser humano de uma menoridade da qual ele próprio é culpado.

Menoridade, para Kant, é a incapacidade de usar o próprio entendimento sem a direção de outra pessoa. E ele destaca que a causa não é falta de inteligência, mas de decisão e coragem. Daí o lema retirado de Horácio: Sapere aude, ou seja, ousa saber.

Kant reconhece que pensar por conta própria dá trabalho. É mais cômodo ter um livro que pense por nós, um guia que decida por nós. Por isso, tantas pessoas permanecem na menoridade com a ajuda de tutores que se oferecem para dirigi-las.

A condição para sair desse estado, segundo ele, é a liberdade de fazer uso público da razão: discutir, criticar e publicar ideias.

Mais de dois séculos depois, em um mundo saturado de informação pronta, o convite continua valendo: antes de adotar uma opinião, vale perguntar se pensamos sobre ela ou apenas a herdamos.',
        'https://commons.wikimedia.org/wiki/Special:FilePath/Immanuel_Kant_portrait_c1790.jpg?width=800',
        5,
        3,
        3
    ),
    (
        'O sublime e o viajante diante da névoa',
        'Algumas experiências estéticas não são exatamente belas. Diante de uma tempestade no mar ou de uma montanha imensa, sentimos ao mesmo tempo fascínio e certo temor. A filosofia chama esse sentimento de sublime.

No século XVIII, Edmund Burke associou o sublime ao que nos ameaça de longe, como o vasto, o escuro e o poderoso. Kant, por sua vez, via nele a percepção de que algo em nós, a razão, ultrapassa a grandeza da natureza que nos intimida.

O Romantismo fez dessa ideia um tema central. A pintura Der Wanderer über dem Nebelmeer, de Caspar David Friedrich, de cerca de 1818, mostra um homem de costas, em pé sobre uma rocha, contemplando um mar de névoa. Quem olha o quadro ocupa o lugar dele.

A cena costuma ser lida como símbolo de contemplação e de introspecção. A paisagem não é apenas cenário: ela provoca perguntas sobre o lugar do indivíduo diante de algo que o excede.

Talvez por isso a imagem continue tão reproduzida. Ela lembra que a experiência estética pode ser menos sobre agradar e mais sobre nos colocar diante do que não controlamos.',
        'https://commons.wikimedia.org/wiki/Special:FilePath/Caspar_David_Friedrich_-_Wanderer_above_the_sea_of_fog.jpg?width=900',
        5,
        5,
        8
    ),
    (
        'Todos os seres humanos são mortais: uma introdução ao silogismo',
        'A lógica estuda a forma dos bons argumentos. Um de seus exemplos mais clássicos vem de Aristóteles: o silogismo, uma estrutura em que duas premissas levam a uma conclusão.

O exemplo tradicional é conhecido: todos os seres humanos são mortais; Sócrates é um ser humano; logo, Sócrates é mortal. Se as premissas forem verdadeiras e a forma estiver correta, a conclusão necessariamente decorre delas.

Isso mostra uma distinção importante: validade e verdade não são a mesma coisa. Um argumento pode ser válido e ter uma conclusão falsa, se alguma premissa for falsa. E uma conclusão pode ser verdadeira mesmo em um argumento mal construído.

Aprender a reconhecer essa forma ajuda a identificar falhas em discussões do dia a dia, como generalizações apressadas ou conclusões que não decorrem do que foi dito antes.

A lógica não diz o que devemos pensar, mas oferece um método para examinar se aquilo que concluímos realmente se segue do que assumimos.',
        'https://commons.wikimedia.org/wiki/Special:FilePath/Sanzio_01_cropped.png?width=1000',
        4,
        3,
        6
    ),
    (
        'A Escola de Atenas: um retrato do diálogo filosófico',
        'Entre 1509 e 1511, Rafael pintou um afresco no Vaticano que se tornou um dos retratos mais célebres da filosofia: A Escola de Atenas. Nele, pensadores de épocas diferentes aparecem reunidos em um mesmo espaço, conversando, escrevendo e debatendo.

No centro, estão Platão e Aristóteles. Segundo uma leitura tradicional, Platão aponta para o alto, em direção ao mundo das ideias, enquanto Aristóteles estende a mão à frente, voltada para o mundo concreto e a experiência.

O gesto resume uma tensão que atravessa a história do pensamento: de onde vem o conhecimento, do raciocínio puro ou da observação do mundo? Essa pergunta ainda orienta debates sobre ciência, educação e linguagem.

O mais interessante na cena, porém, é que ninguém está sozinho. Grupos se formam, alguém ensina, outros discordam. A filosofia aparece como atividade coletiva, feita de conversa e de crítica.

Talvez essa seja a lição principal do afresco: pensar bem raramente é um ato isolado. Costuma nascer do encontro entre perspectivas que se questionam.',
        'https://commons.wikimedia.org/wiki/Special:FilePath/Sanzio_01.jpg?width=1200',
        5,
        2,
        1
    );

UPDATE posts
SET
    image = 'https://commons.wikimedia.org/wiki/Special:FilePath/Sanzio_01_Plato_Aristotle.jpg?width=800'
WHERE
    id = 2;

UPDATE posts
SET
    image = 'https://commons.wikimedia.org/wiki/Special:FilePath/Frans_Hals_-_Portret_van_Ren%C3%A9_Descartes.jpg?width=800'
WHERE
    id = 4;

UPDATE posts
SET
    image = 'https://commons.wikimedia.org/wiki/Special:FilePath/Kant_gemaelde_3.jpg?width=800'
WHERE
    id = 5;

INSERT INTO
    materials (title, description, image, type, url, author_id, category_id)
VALUES
    (
        'A República – Platão (tradução de Benjamin Jowett)',
        'Diálogo central da filosofia política e da ética antiga. Discute a natureza da justiça, a organização da cidade ideal e a alegoria da caverna. Edição em inglês, de domínio público, disponível para leitura online ou download em EPUB e Kindle.',
        'https://commons.wikimedia.org/wiki/Special:FilePath/Plato_by_Raphael.png?width=600',
        'book',
        'https://www.gutenberg.org/ebooks/55201',
        4,
        9
    ),
    (
        'Ética a Nicômaco – Aristóteles (tradução de W. D. Ross)',
        'Principal obra de Aristóteles sobre ética. Trata da felicidade (eudaimonia), das virtudes de caráter, do meio-termo e da amizade. Texto completo em inglês, com navegação por livros e capítulos.',
        'https://commons.wikimedia.org/wiki/Special:FilePath/Aristotle-Raphael.JPG?width=600',
        'link',
        'https://classics.mit.edu/Aristotle/nicomachaen.html',
        2,
        5
    ),
    (
        'Discurso do Método – René Descartes',
        'Texto fundador da filosofia moderna, em que Descartes expõe sua dúvida metódica e a busca por uma certeza indubitável. Leitura clássica para quem quer entender as origens do racionalismo. Edição em inglês, de domínio público.',
        'https://commons.wikimedia.org/wiki/Special:FilePath/Frans_Hals_-_Portret_van_Ren%C3%A9_Descartes.jpg?width=600',
        'book',
        'https://www.gutenberg.org/ebooks/59',
        3,
        3
    ),
    (
        'Fundamentação da Metafísica dos Costumes – Immanuel Kant',
        'Obra em que Kant formula o imperativo categórico e defende que a moralidade se funda na razão e no dever. Leitura essencial para estudar ética deontológica. Tradução em inglês de Thomas Kingsmill Abbott, de domínio público.',
        'https://commons.wikimedia.org/wiki/Special:FilePath/Immanuel_Kant_portrait_c1790.jpg?width=600',
        'book',
        'https://www.gutenberg.org/ebooks/5682',
        3,
        5
    ),
    (
        'Sobre a Liberdade – John Stuart Mill',
        'Ensaio de 1859 sobre os limites do poder da sociedade sobre o indivíduo. Apresenta o princípio do dano e defende a liberdade de pensamento e de expressão. Edição em inglês, de domínio público.',
        NULL,
        'book',
        'https://www.gutenberg.org/ebooks/34901',
        4,
        9
    ),
    (
        'Confissões – Santo Agostinho',
        'Obra autobiográfica e filosófica escrita por volta do ano 400, em que Agostinho reflete sobre a memória, o tempo, a vontade e a busca pela verdade. Marco da filosofia medieval. Tradução em inglês de E. B. Pusey, de domínio público.',
        NULL,
        'book',
        'https://www.gutenberg.org/ebooks/3296',
        5,
        2
    ),
    (
        'Stanford Encyclopedia of Philosophy – Aristotle''s Ethics',
        'Verbete acadêmico que explica a ética aristotélica: a função humana, as virtudes, a doutrina do meio-termo, a prudência (phronesis) e a amizade. Ótimo complemento à leitura da Ética a Nicômaco. Em inglês.',
        NULL,
        'link',
        'https://plato.stanford.edu/entries/aristotle-ethics/',
        1,
        5
    ),
    (
        'Stanford Encyclopedia of Philosophy – Kant''s Moral Philosophy',
        'Verbete que apresenta a filosofia moral de Kant, com foco no imperativo categórico, nas fórmulas da lei universal e da humanidade, na autonomia e no dever. Em inglês.',
        NULL,
        'link',
        'https://plato.stanford.edu/entries/kant-moral/',
        1,
        5
    );


-- Senhas: Noesis@2026