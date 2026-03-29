<?php
$editando  = $editando ?? false;
$pageTitle = $editando ? 'Editar Imóvel' : 'Novo Imóvel';
$pageSubtitle = $editando ? 'Atualize os dados do imóvel' : 'Preencha os dados do imóvel';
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
        <span class="card-title"><?= $editando ? 'Editar Imóvel' : 'Dados do Imóvel' ?></span>
        <a href="<?= APP_URL ?>/imoveis" class="btn btn-ghost btn-sm">← Voltar</a>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= APP_URL . ($editando ? '/imoveis/update' : '/imoveis/store') ?>">
            <?php if ($editando): ?>
            <input type="hidden" name="id" value="<?= (int)($imovel['id'] ?? 0) ?>">
            <?php endif; ?>

            <?php if ($editando): ?>
            <div style="margin-bottom:20px;padding:12px 16px;background:var(--bg3);border-radius:8px;display:flex;align-items:center;gap:10px">
                <span style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;color:var(--muted)">Inscrição Municipal:</span>
                <span class="badge badge-blue" style="font-size:14px"><?= str_pad($imovel['id'], 6, '0', STR_PAD_LEFT) ?></span>
                <span style="font-size:12px;color:var(--muted)">(gerado automaticamente)</span>
            </div>
            <?php endif; ?>

            <div class="form-grid form-grid-2">

                <div class="form-group full">
                    <label for="logradouro">Logradouro <span class="required">*</span></label>
                    <input type="text" id="logradouro" name="logradouro" maxlength="200"
                           value="<?= htmlspecialchars($imovel['logradouro'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                           placeholder="Rua, Avenida, Travessa…" required>
                </div>

                <div class="form-group">
                    <label for="numero">Número <span class="required">*</span></label>
                    <input type="text" id="numero" name="numero" maxlength="20"
                           value="<?= htmlspecialchars($imovel['numero'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                           placeholder="Ex: 123 ou S/N" required>
                </div>

                <div class="form-group">
                    <label for="bairro">Bairro <span class="required">*</span></label>
                    <input type="text" id="bairro" name="bairro" maxlength="100"
                           value="<?= htmlspecialchars($imovel['bairro'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                           placeholder="Nome do bairro" required>
                </div>

                <div class="form-group">
                    <label for="complemento">Complemento</label>
                    <input type="text" id="complemento" name="complemento" maxlength="100"
                           value="<?= htmlspecialchars($imovel['complemento'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                           placeholder="Apto, Bloco, Sala…">
                </div>

                <div class="form-group full">
                    <label for="pessoa_id">Proprietário <span class="required">*</span></label>
                    <select id="pessoa_id" name="pessoa_id" required>
                        <option value="">Selecione o proprietário…</option>
                        <?php foreach ($pessoas as $p): ?>
                        <option value="<?= (int)$p['id'] ?>"
                            <?= (int)($imovel['pessoa_id'] ?? 0) === (int)$p['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['nome'], ENT_QUOTES, 'UTF-8') ?>
                            — CPF: <?= Pessoa::formatarCpf($p['cpf']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <small style="color:var(--muted);font-size:12px;margin-top:4px">
                        Não encontrou o proprietário?
                        <a href="<?= APP_URL ?>/pessoas/create" style="color:var(--accent)">Cadastrar nova pessoa →</a>
                    </small>
                </div>

            </div>

            <div style="display:flex;gap:10px;margin-top:28px;padding-top:20px;border-top:1px solid var(--border)">
                <button type="submit" class="btn btn-primary">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    <?= $editando ? 'Salvar Alterações' : 'Cadastrar Imóvel' ?>
                </button>
                <a href="<?= APP_URL ?>/imoveis" class="btn btn-ghost">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
