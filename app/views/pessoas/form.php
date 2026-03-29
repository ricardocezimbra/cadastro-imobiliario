<?php
$editando  = $editando ?? false;
$pageTitle = $editando ? 'Editar Pessoa' : 'Nova Pessoa';
$pageSubtitle = $editando ? 'Atualize os dados da pessoa' : 'Preencha os dados para cadastrar';
require_once __DIR__ . '/../layouts/header.php';
?>

<?php if (!empty($errors)): ?>
<div class="alert alert-error">
    <div>
        <strong>Corrija os erros abaixo:</strong>
        <ul style="margin-top:6px">
            <?php foreach ($errors as $err): ?>
            <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <span class="card-title"><?= $editando ? 'Editar dados' : 'Dados da Pessoa' ?></span>
        <a href="<?= APP_URL ?>/pessoas" class="btn btn-ghost btn-sm">← Voltar</a>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= APP_URL . ($editando ? '/pessoas/update' : '/pessoas/store') ?>">
            <?php if ($editando): ?>
            <input type="hidden" name="id" value="<?= (int)($pessoa['id'] ?? 0) ?>">
            <?php endif; ?>

            <div class="form-grid form-grid-2">

                <div class="form-group full">
                    <label for="nome">Nome Completo <span class="required">*</span></label>
                    <input type="text" id="nome" name="nome" maxlength="150"
                           value="<?= htmlspecialchars($pessoa['nome'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                           placeholder="Digite o nome completo" required>
                </div>

                <div class="form-group">
                    <label for="cpf">CPF <span class="required">*</span></label>
                    <input type="text" id="cpf" name="cpf"
                           class="cpf-mask mono"
                           value="<?= htmlspecialchars(Pessoa::formatarCpf($pessoa['cpf'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                           placeholder="000.000.000-00"
                           maxlength="14" required>
                </div>

                <div class="form-group">
                    <label for="data_nascimento">Data de Nascimento <span class="required">*</span></label>
                    <input type="date" id="data_nascimento" name="data_nascimento"
                           value="<?= htmlspecialchars($pessoa['data_nascimento'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                           max="<?= date('Y-m-d') ?>" required>
                </div>

                <div class="form-group">
                    <label for="sexo">Sexo <span class="required">*</span></label>
                    <select id="sexo" name="sexo" required>
                        <option value="">Selecione…</option>
                        <option value="M" <?= ($pessoa['sexo'] ?? '') === 'M' ? 'selected' : '' ?>>♂ Masculino</option>
                        <option value="F" <?= ($pessoa['sexo'] ?? '') === 'F' ? 'selected' : '' ?>>♀ Feminino</option>
                        <option value="O" <?= ($pessoa['sexo'] ?? '') === 'O' ? 'selected' : '' ?>>⚧ Outro</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="telefone">Telefone</label>
                    <input type="tel" id="telefone" name="telefone"
                           class="tel-mask"
                           value="<?= htmlspecialchars($pessoa['telefone'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                           placeholder="(00) 00000-0000">
                </div>

                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" maxlength="150"
                           value="<?= htmlspecialchars($pessoa['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                           placeholder="email@exemplo.com">
                </div>

            </div>

            <div style="display:flex;gap:10px;margin-top:28px;padding-top:20px;border-top:1px solid var(--border)">
                <button type="submit" class="btn btn-primary">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    <?= $editando ? 'Salvar Alterações' : 'Cadastrar Pessoa' ?>
                </button>
                <a href="<?= APP_URL ?>/pessoas" class="btn btn-ghost">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
