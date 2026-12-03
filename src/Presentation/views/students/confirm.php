<div class="subpage">
    <nav class="breadcrumb" aria-label="Localização">
        <a href="/">Alunos</a><span aria-hidden="true">/</span><span aria-current="page">Excluir cadastro</span>
    </nav>
    <section class="panel confirmation" aria-labelledby="confirm-title">
        <span class="empty-icon danger-tint"><?= icon('trash') ?></span>
        <h1 id="confirm-title">Excluir cadastro?</h1>
        <p>O cadastro de <strong><?= e($student->name) ?></strong> será removido permanentemente.</p>
        <dl class="record-summary">
            <div><dt>Matrícula</dt><dd><?= e($student->enrollment) ?></dd></div>
            <div><dt>Turma</dt><dd><?= e($student->className) ?></dd></div>
        </dl>
        <form class="form-actions" method="post" action="<?= e(url('delete', $student->id)) ?>">
            <input type="hidden" name="csrf" value="<?= e($token) ?>">
            <a class="button button-secondary" href="/">Cancelar</a>
            <button class="button button-danger" type="submit"><?= icon('trash') ?> Excluir cadastro</button>
        </form>
    </section>
</div>
