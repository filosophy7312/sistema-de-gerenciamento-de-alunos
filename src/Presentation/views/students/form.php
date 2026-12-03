<div class="subpage">
    <nav class="breadcrumb" aria-label="Localização">
        <a href="/">Alunos</a><span aria-hidden="true">/</span><span aria-current="page"><?= e($title) ?></span>
    </nav>
    <header class="page-heading">
        <h1><?= e($title) ?></h1>
        <p><?= $id === null ? 'Preencha os dados para incluir o aluno na lista.' : 'Revise os dados e salve quando terminar.' ?></p>
    </header>
    <form class="panel editor" method="post" action="<?= e(url($id === null ? 'create' : 'update', $id)) ?>">
        <input type="hidden" name="csrf" value="<?= e($token) ?>">
        <?php if ($requestKey !== null): ?>
            <input type="hidden" name="request_key" value="<?= e($requestKey) ?>">
        <?php endif; ?>
        <header class="panel-heading">
            <div>
                <h2>Dados do aluno</h2>
                <?php if ($enrollment === null): ?>
                    <p>A matrícula será gerada automaticamente ao salvar.</p>
                <?php else: ?>
                    <p>Matrícula <strong><?= e($enrollment) ?></strong></p>
                <?php endif; ?>
            </div>
        </header>
        <?php if ($errors !== []): ?>
            <div role="alert" class="notice notice-error"><?= icon('alert') ?> Revise os campos indicados antes de salvar.</div>
        <?php endif; ?>
        <div class="fields">
            <?php foreach ([
                'name' => ['Nome completo', 'text', 'Beatriz Nunes', 120, 2],
                'email' => ['E-mail', 'email', 'aluno@exemplo.com', 254, 1],
                'class_name' => ['Turma', 'text', 'Desenvolvimento Web A', 60, 1],
            ] as $field => [$label, $type, $placeholder, $max, $min]): ?>
                <div class="field">
                    <label for="<?= e($field) ?>"><?= e($label) ?></label>
                    <input id="<?= e($field) ?>" name="<?= e($field) ?>" type="<?= e($type) ?>" value="<?= e($values[$field]) ?>"
                           placeholder="<?= e($placeholder) ?>" maxlength="<?= $max ?>" minlength="<?= $min ?>" required
                        <?= $field === 'email' ? 'pattern="[^\s@]+@[^\s@]+\.[^\s@]+" title="Use o formato aluno@exemplo.com."' : '' ?>
                        <?= isset($errors[$field]) ? 'aria-invalid="true" aria-describedby="' . e($field) . '-error"' : '' ?>>
                    <?php if (isset($errors[$field])): ?>
                        <p class="field-error" id="<?= e($field) ?>-error"><?= e($errors[$field]) ?></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            <div class="field">
                <label for="status">Situação</label>
                <select id="status" name="status" required <?= isset($errors['status']) ? 'aria-invalid="true" aria-describedby="status-error"' : '' ?>>
                    <?php if (!isset($statuses[$values['status']])): ?>
                        <option value="">Selecione uma situação</option>
                    <?php endif; ?>
                    <?php foreach ($statuses as $value => $label): ?>
                        <option value="<?= e($value) ?>" <?= $values['status'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['status'])): ?>
                    <p class="field-error" id="status-error"><?= e($errors['status']) ?></p>
                <?php endif; ?>
            </div>
        </div>
        <div class="form-actions">
            <a class="button button-secondary" href="/">Cancelar</a>
            <button class="button button-primary" type="submit"><?= icon('check') ?> <?= $id === null ? 'Cadastrar aluno' : 'Salvar alterações' ?></button>
        </div>
    </form>
</div>
