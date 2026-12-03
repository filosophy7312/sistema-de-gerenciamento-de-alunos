<section class="hero" aria-labelledby="page-title">
    <div class="hero-content">
        <h1 id="page-title">Alunos</h1>
        <p>Cadastre alunos e encontre as informações da sua turma em um só lugar.</p>
        <a class="button button-primary" href="<?= e(url('new')) ?>"><?= icon('plus') ?> Novo aluno</a>
    </div>
    <div class="hero-decoration" aria-hidden="true">
        <div class="notebook notebook-back"></div>
        <div class="notebook notebook-front">
            <span class="notebook-mark"><?= icon('users') ?></span>
            <i></i><i></i><i></i>
        </div>
        <span class="decoration-plus">+</span>
        <span class="decoration-dot"></span>
    </div>
</section>

<dl class="stats" aria-label="Resumo dos cadastros">
    <?php foreach ([
        ['total', 'Alunos cadastrados', 'users', 'mint'],
        ['active', 'Ativos', 'check', 'green'],
        ['inactive', 'Inativos', 'pause', 'sand'],
    ] as [$key, $label, $symbol, $tone]): ?>
        <div class="stat">
            <span class="stat-icon <?= e($tone) ?>"><?= icon($symbol) ?></span>
            <div><dt><?= e($label) ?></dt><dd><?= number_format($totals[$key], 0, ',', '.') ?></dd></div>
        </div>
    <?php endforeach; ?>
</dl>

<?php if ($flash !== null): ?>
    <p class="notice notice-success" role="status"><?= icon('check') ?> <?= e($flash) ?></p>
<?php endif; ?>

<section class="panel roster" aria-labelledby="roster-title">
    <header class="panel-heading">
        <div>
            <h2 id="roster-title">Lista de alunos</h2>
            <?php $count = count($students); ?>
            <p><?= $count === 1 ? '1 cadastro encontrado' : number_format($count, 0, ',', '.') . ' cadastros encontrados' ?></p>
        </div>
    </header>
    <form class="filters" method="get" action="/">
        <label class="search">
            <span class="sr-only">Buscar por aluno, matrícula, e-mail ou turma</span>
            <?= icon('search') ?>
            <input type="search" name="q" value="<?= e($search) ?>" maxlength="120" placeholder="Buscar por nome, matrícula, e-mail ou turma">
        </label>
        <div class="status-filter">
            <label class="sr-only" for="filter-status">Situação</label>
            <select name="status" id="filter-status">
                <option value="">Todas as situações</option>
                <?php foreach ($statuses as $value => $label): ?>
                    <option value="<?= e($value) ?>" <?= $value === $status ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="button button-secondary" type="submit"><?= icon('filter') ?> Filtrar</button>
        <?php if ($search !== '' || $status !== ''): ?>
            <a class="button button-plain" href="/">Limpar filtros</a>
        <?php endif; ?>
    </form>

    <?php if ($students === []): ?>
        <div class="empty">
            <span class="empty-icon"><?= icon($totals['total'] === 0 ? 'users' : 'search') ?></span>
            <?php if ($totals['total'] === 0): ?>
                <h3>Nenhum aluno cadastrado</h3>
                <p>Cadastre o primeiro aluno para começar a organizar sua lista.</p>
            <?php else: ?>
                <h3>Nenhum aluno encontrado</h3>
                <p>Tente buscar com outro termo ou limpar os filtros.</p>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <table class="student-table">
            <caption class="sr-only">Cadastros de alunos</caption>
            <thead><tr>
                <th scope="col">Aluno</th>
                <th scope="col">Matrícula</th>
                <th scope="col">Turma</th>
                <th scope="col">Situação</th>
                <th scope="col" class="actions-heading">Ações</th>
            </tr></thead>
            <tbody>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td data-label="Aluno">
                        <div class="student-identity">
                            <span class="avatar" aria-hidden="true"><?= e(initials($student->name)) ?></span>
                            <div><strong><?= e($student->name) ?></strong><span><?= e($student->email) ?></span></div>
                        </div>
                    </td>
                    <td data-label="Matrícula" class="enrollment"><?= e($student->enrollment) ?></td>
                    <td data-label="Turma"><?= e($student->className) ?></td>
                    <td data-label="Situação"><span class="badge <?= e($student->status) ?>"><?= e($statuses[$student->status]) ?></span></td>
                    <td data-label="Ações">
                        <div class="row-actions">
                            <a class="icon-button" href="<?= e(url('edit', $student->id)) ?>" title="Editar" aria-label="Editar <?= e($student->name) ?>"><?= icon('edit') ?></a>
                            <a class="icon-button icon-danger" href="<?= e(url('confirm', $student->id)) ?>" title="Excluir" aria-label="Excluir <?= e($student->name) ?>"><?= icon('trash') ?></a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
