<?php
$pageTitle    = 'Dashboard';
$pageSubtitle = 'Visão geral do sistema';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">
            <svg class="stat-icon" width="20" height="20" fill="none" stroke="#4f7cff" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
            Total de Pessoas
        </div>
        <div class="stat-value"><?= number_format($totalPessoas) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">
            <svg class="stat-icon" width="20" height="20" fill="none" stroke="#7c5cfc" stroke-width="2" viewBox="0 0 24 24"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
            Total de Imóveis
        </div>
        <div class="stat-value"><?= number_format($totalImoveis) ?></div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">

    <div class="card">
        <div class="card-header">
            <span class="card-title">Pessoas Recentes</span>
            <a href="<?= APP_URL ?>/pessoas" class="btn btn-ghost btn-sm">Ver todas</a>
        </div>
        <?php if (empty($ultimasPessoas)): ?>
        <div class="empty-state">
            <p>Nenhuma pessoa cadastrada ainda.</p>
            <a href="<?= APP_URL ?>/pessoas/create" class="btn btn-primary btn-sm">Cadastrar Pessoa</a>
        </div>
        <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nome</th><th>CPF</th></tr></thead>
                <tbody>
                    <?php foreach ($ultimasPessoas as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p['nome'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="mono"><?= Pessoa::formatarCpf($p['cpf']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title">Imóveis Recentes</span>
            <a href="<?= APP_URL ?>/imoveis" class="btn btn-ghost btn-sm">Ver todos</a>
        </div>
        <?php if (empty($ultimosImoveis)): ?>
        <div class="empty-state">
            <p>Nenhum imóvel cadastrado ainda.</p>
            <a href="<?= APP_URL ?>/imoveis/create" class="btn btn-primary btn-sm">Cadastrar Imóvel</a>
        </div>
        <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Endereço</th><th>Proprietário</th></tr></thead>
                <tbody>
                    <?php foreach ($ultimosImoveis as $i): ?>
                    <tr>
                        <td><?= htmlspecialchars($i['logradouro'] . ', ' . $i['numero'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($i['proprietario_nome'], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
