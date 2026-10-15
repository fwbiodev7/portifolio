<?php
require_once __DIR__ . '/includes/portfolio-data.php';
require_once __DIR__ . '/includes/portfolio-icons.php';
$perfil = $pdo->query('SELECT * FROM perfil LIMIT 1')->fetch() ?: [];
$nome = $perfil['nome'] ?? 'Fabio';
$subtitulo = $perfil['subtitulo'] ?? 'Desenvolvedor Full Stack';
$descricao = trim($perfil['descricao'] ?? '');
if (!$descricao || $descricao === 'Olá! Sou um desenvolvedor focado em criar soluções incríveis, modernas e performáticas.') {
    $descricao = 'De interfaces web a apps e universos em pixel art. Sou ' . $nome . ' e gosto de transformar ideias em algo que dá vontade de explorar.';
}
$github = $perfil['github'] ?? '';
$linkedin = $perfil['linkedin'] ?? '';
$email = $perfil['email'] ?? '';
$whatsapp = preg_replace('/\D/', '', $perfil['whatsapp'] ?? '');
$projetos = portfolio_projects($pdo);
$habilidades = $pdo->query('SELECT * FROM habilidades ORDER BY ordem ASC')->fetchAll();
$skillGroups = portfolio_skill_groups($habilidades);
$experiencias = $pdo->query('SELECT * FROM experiencias ORDER BY ordem ASC')->fetchAll();
$destaque = $projetos[0] ?? null;
$pageTitle = $nome . ' — Desenvolvimento web & mobile';
$pageDescription = $descricao;
require __DIR__ . '/includes/portfolio-header.php';
?>
<main id="conteudo">
    <section id="inicio" class="hero wrap" aria-labelledby="hero-title">
        <div class="hero-copy">
            <p class="eyebrow hero-eyebrow"><span class="status-dot" aria-hidden="true"></span> Desenvolvedor por curiosidade. Criador por natureza.</p>
            <h1 id="hero-title">Além do código.<br><span class="gradient-text">Dentro da experiência.</span></h1>
            <p class="hero-role"><?= e($subtitulo) ?> <span aria-hidden="true">/</span> Web · Mobile · Games</p>
            <p class="hero-description"><?= e($descricao) ?></p>
            <div class="hero-actions">
                <a class="button button-primary magnetic" href="#projetos">Explorar meu trabalho <span aria-hidden="true">↗</span></a>
                <?php if ($github): ?><a class="text-link" href="<?= e($github) ?>" target="_blank" rel="noopener noreferrer">Meu GitHub <span aria-hidden="true">↗</span></a><?php endif; ?>
            </div>
            <div class="hero-footnote"><span class="code-tag" aria-hidden="true">&lt;/&gt;</span><span>Interfaces que conectam.<br>Experiências que contam histórias.</span><a href="#projetos" class="scroll-cue" aria-label="Rolar para os projetos"><span aria-hidden="true">↓</span></a></div>
        </div>
        <?php if ($destaque): ?>
        <div class="creative-stage">
        <div class="stage-note"><span class="status-dot" aria-hidden="true"></span> Do meu laboratório criativo</div>
        <a class="hero-project tilt-card" href="projeto_detalhes.php?id=<?= (int)$destaque['id'] ?>" aria-label="Conhecer o projeto <?= e($destaque['nome']) ?>">
            <div class="preview-toolbar"><span class="window-dots" aria-hidden="true"><i></i><i></i><i></i></span><span><?= $destaque['status_key'] === 'concluido' ? 'PROJETO CONCLUÍDO' : 'EM DESENVOLVIMENTO' ?></span><span aria-hidden="true">↗</span></div>
            <div class="hero-project-image"><img src="uploads/<?= e($destaque['cover']) ?>" alt="Prévia de <?= e($destaque['nome']) ?>" width="960" height="780" fetchpriority="high"></div>
            <div class="hero-project-caption"><div><span class="eyebrow">Em foco</span><strong><?= e($destaque['nome']) ?></strong></div><span class="round-arrow" aria-hidden="true">↗</span></div>
        </a>
        </div>
        <?php endif; ?>
    </section>

    <section id="projetos" class="section wrap" aria-labelledby="projects-title">
        <div class="section-heading"><div><p class="eyebrow">01 / Trabalhos selecionados</p><h2 id="projects-title">Projetos em <span class="gradient-text">destaque.</span></h2></div><p>Web, aplicativos e games.<br>Conheça os projetos e o código por trás deles.</p></div>
        <div class="project-controls"><div class="filters" role="group" aria-label="Filtrar projetos por status"><button class="filter-button" type="button" data-filter="all" aria-pressed="true">Todos <span><?= count($projetos) ?></span></button><button class="filter-button" type="button" data-filter="concluido" aria-pressed="false">Concluídos</button><button class="filter-button" type="button" data-filter="em_desenvolvimento" aria-pressed="false">Em desenvolvimento</button></div><span class="project-index" aria-hidden="true">DESIGN / BUILD / REPEAT</span></div>
        <p id="filter-status" class="sr-only" aria-live="polite"></p>
        <div class="projects-grid">
            <?php foreach ($projetos as $index => $projeto): ?>
            <?php if ($index === 3): ?><div class="projects-archive-heading"><h3>Outros projetos</h3><span>Mais ideias que saíram do papel.</span></div><?php endif; ?>
            <article class="project-card <?= $index === 0 ? 'project-featured' : '' ?> <?= $index >= 3 ? 'project-compact' : '' ?> <?= $projeto['is_game'] ? 'project-game' : '' ?>" data-status="<?= e($projeto['status_key']) ?>">
                <a class="project-visual <?= e($projeto['visual_class']) ?>" href="projeto_detalhes.php?id=<?= (int)$projeto['id'] ?>" tabindex="-1" aria-hidden="true">
                    <span class="project-number"><?= str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <img src="uploads/<?= e($projeto['cover']) ?>" alt="" loading="lazy" width="960" height="640">
                    <?php if ($projeto['is_game']): ?><span class="game-visual-label">RPG 2D <span aria-hidden="true">/</span> PIXEL ART</span><?php endif; ?><span class="visual-action">Conhecer projeto <span aria-hidden="true">↗</span></span>
                </a>
                <div class="project-info">
                    <div class="project-meta"><span><?= e($projeto['category']) ?></span><span class="project-status <?= $projeto['status_key'] === 'concluido' ? 'is-complete' : '' ?>"><i aria-hidden="true"></i><?= $projeto['status_key'] === 'concluido' ? 'Concluído' : 'Em desenvolvimento' ?></span></div>
                    <h3><a href="projeto_detalhes.php?id=<?= (int)$projeto['id'] ?>"><?= e(trim($projeto['nome'])) ?><span aria-hidden="true">↗</span></a></h3>
                    <p><?= e($projeto['summary']) ?></p>
                    <div class="project-bottom"><ul class="tags" aria-label="Tecnologias"><?php foreach ($projeto['tags'] as $tag): ?><li><?= e($tag) ?></li><?php endforeach; ?></ul><a class="project-open" href="projeto_detalhes.php?id=<?= (int)$projeto['id'] ?>" aria-label="Ver detalhes de <?= e($projeto['nome']) ?>"><span aria-hidden="true">↗</span></a></div>
                </div>
            </article>
            <?php endforeach; ?>
            <?php if (!$projetos): ?><p class="empty-state">Novos projetos estão a caminho. Enquanto isso, vamos conversar?</p><?php endif; ?>
        </div>
    </section>

    <section id="sobre" class="about-section" aria-labelledby="about-title"><div class="wrap section about-layout">
        <div class="about-intro"><p class="eyebrow">02 / Sobre e competências</p><h2 id="about-title">Curiosidade que vira <span class="gradient-text">projeto.</span></h2></div>
        <div class="about-content"><p class="lead">Sou <?= e($nome) ?>, desenvolvedor de experiências web, mobile e jogos. Gosto de unir código, interface e criatividade em projetos que resolvem problemas e contam histórias.</p><p>Tenho explorado educação, sustentabilidade, comércio e games. Aprendo construindo, testando ideias e aprimorando cada projeto — da interface à estrutura que faz tudo funcionar.</p>
        </div>
        <div id="habilidades" class="stack"><div class="stack-heading"><h3>Tecnologias que uso</h3><a class="text-link" href="#projetos">Aplicadas nos projetos <span aria-hidden="true">↗</span></a></div>
            <div class="technology-groups">
                <?php foreach ($skillGroups as $group): if (!$group['items']) continue; ?>
                <section class="technology-group" aria-label="<?= e($group['title']) ?>"><h4><?= e($group['title']) ?></h4><ul class="stack-list">
                    <?php foreach ($group['items'] as $skill): ?><li><span class="technology-icon-wrap"><?= portfolio_tech_icon($skill['nome']) ?></span><span><?= e($skill['nome']) ?></span></li><?php endforeach; ?>
                </ul></section>
                <?php endforeach; ?>
            </div>
        </div>
    </div></section>

    <section id="experiencia" class="section wrap" aria-labelledby="experience-title"><div class="section-heading"><div><p class="eyebrow">03 / Trajetória</p><h2 id="experience-title">Formação e <span class="gradient-text">prática.</span></h2></div><p>Aprendizado técnico e evolução<br>através dos projetos.</p></div>
        <div class="experience-list">
        <?php foreach ($experiencias as $index => $experiencia):
            $experienceDescription = $experiencia['descricao'];
            if (strpos($experienceDescription, 'Nova versao do StarVote') === 0) $experienceDescription = 'Reprogramação do StarVote, com revisão do backend, nova interface e funcionalidades de pesquisa e leitura de QR Code.';
        ?>
        <article class="experience-row"><span class="experience-period"><?= e($experiencia['periodo']) ?></span><div><h3><?= e($experiencia['titulo']) ?></h3><p class="experience-subtitle"><?= e($experiencia['subtitulo']) ?></p><p><?= e($experienceDescription) ?></p></div><span class="experience-number" aria-hidden="true"><?= str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT) ?></span></article>
        <?php endforeach; ?>
        </div>
    </section>

    <section id="contato" class="contact-section" aria-labelledby="contact-title"><div class="wrap section contact-layout">
        <div class="contact-copy">
            <p class="eyebrow">04 / Próxima conversa</p>
            <h2 id="contact-title">Uma ideia em mente?<br><span class="gradient-text">Vamos construir.</span></h2>
            <p>Para conversar sobre um projeto, uma oportunidade ou trocar ideias sobre tecnologia.</p>
            <?php if ($email): ?>
            <a class="contact-email contact-channel" href="mailto:<?= e($email) ?>">
                <span class="contact-icon-wrap"><?= portfolio_icon('email') ?></span>
                <span class="contact-channel-text"><span>Email</span><strong><?= e($email) ?></strong></span>
                <span class="contact-channel-arrow" aria-hidden="true">↗</span>
            </a>
            <?php endif; ?>
            <p class="contact-dock-label">Conexões rápidas <span aria-hidden="true">/</span> escolha uma tecla</p>
            <div class="contact-socials contact-keyboard">
                <?php if ($linkedin): ?><a class="contact-channel" href="<?= e($linkedin) ?>" target="_blank" rel="noopener noreferrer"><span class="contact-icon-wrap"><?= portfolio_icon('linkedin') ?></span><span>LinkedIn</span><span class="contact-channel-arrow" aria-hidden="true">↗</span></a><?php endif; ?>
                <?php if ($github): ?><a class="contact-channel" href="<?= e($github) ?>" target="_blank" rel="noopener noreferrer"><span class="contact-icon-wrap"><?= portfolio_icon('github') ?></span><span>GitHub</span><span class="contact-channel-arrow" aria-hidden="true">↗</span></a><?php endif; ?>
                <?php if ($whatsapp): ?><a class="contact-channel" href="https://wa.me/<?= e($whatsapp) ?>" target="_blank" rel="noopener noreferrer"><span class="contact-icon-wrap"><?= portfolio_icon('whatsapp') ?></span><span>WhatsApp</span><span class="contact-channel-arrow" aria-hidden="true">↗</span></a><?php endif; ?>
                <?php if (!empty($perfil['instagram'])): ?><a class="contact-channel" href="<?= e($perfil['instagram']) ?>" target="_blank" rel="noopener noreferrer"><span class="contact-icon-wrap"><?= portfolio_icon('instagram') ?></span><span>Instagram</span><span class="contact-channel-arrow" aria-hidden="true">↗</span></a><?php endif; ?>
            </div>
        </div>
        <div class="contact-form-panel">
        <?php if (!empty($staticExport)): ?>
            <p class="eyebrow">O próximo passo começa aqui</p><h3 class="direct-contact-title">De uma boa conversa<br>pode nascer um projeto.</h3><p class="form-note">Escolha um canal e me conte o que você tem em mente.</p><div class="direct-contact-actions"><?php if ($email): ?><a class="button button-primary" href="mailto:<?= e($email) ?>">Enviar um email <span aria-hidden="true">↗</span></a><?php endif; ?><?php if ($whatsapp): ?><a class="button button-secondary" href="https://wa.me/<?= e($whatsapp) ?>" target="_blank" rel="noopener noreferrer">Conversar no WhatsApp <span aria-hidden="true">↗</span></a><?php endif; ?></div>
        <?php else: ?>
            <h3>Deixe uma mensagem</h3><p class="form-note">Ou use um dos contatos ao lado.</p><form id="contactForm" action="processa_contato.php" method="post"><div class="form-row"><div class="form-field"><label for="contact-name">Seu nome</label><input id="contact-name" name="nome" autocomplete="name" placeholder="Como posso te chamar?" required maxlength="100"></div><div class="form-field"><label for="contact-email">Seu email</label><input id="contact-email" type="email" name="email" autocomplete="email" placeholder="voce@exemplo.com" required maxlength="254"></div></div><div class="form-field"><label for="contact-message">Sua mensagem</label><textarea id="contact-message" name="mensagem" rows="4" placeholder="Me conta um pouco sobre sua ideia…" required maxlength="5000"></textarea></div><button class="button button-primary" type="submit">Enviar mensagem <span aria-hidden="true">↗</span></button><p id="contact-feedback" class="form-feedback" role="status" aria-live="polite" hidden></p></form>
        <?php endif; ?>
        </div>
    </div></section>
</main>
<?php require __DIR__ . '/includes/portfolio-footer.php'; ?>
