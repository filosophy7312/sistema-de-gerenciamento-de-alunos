<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#132b29">
    <title><?= e($title) ?> | Caderno</title>
    <link rel="icon" href="/assets/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/assets/app.css">
</head>
<body>
<a class="skip-link" href="#conteudo">Pular para o conteúdo</a>
<div class="shell">
    <aside class="sidebar">
        <a class="brand" href="/" aria-label="Caderno, lista de alunos">
            <span class="brand-icon"><?= icon('book') ?></span>
            <span><strong>Caderno</strong><small>Secretaria escolar</small></span>
        </a>
        <nav aria-label="Navegação principal">
            <a class="nav-link" href="/" <?= $template === 'students/list' ? 'aria-current="page"' : '' ?>>
                <?= icon('users') ?> Alunos
            </a>
        </nav>
        <div class="sidebar-footer">EETEPA <span>·</span> Desenvolvimento Web</div>
    </aside>
    <main id="conteudo" class="main" tabindex="-1">
        <?php require __DIR__ . '/' . $template . '.php'; ?>
    </main>
</div>
</body>
</html>
