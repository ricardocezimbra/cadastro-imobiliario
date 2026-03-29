<?php
$pageTitle    = 'Pessoas';
$pageSubtitle = $total . ' registro(s) encontrado(s)';
$pageAction   = ['url' => '/pessoas/create', 'label' => 'Nova Pessoa'];
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header">
        <form method="GET" action="<?= APP_URL ?>/pessoas" style="flex:1;display:flex;gap:12px;align-items:center">
            <div class="search-input-wrap" style="flex:1;max-width:400px">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="busca" placeholder="Buscar por nome ou CPF…"
                       value="<?= htmlspecialchars($busca, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <button type="submit" class="btn btn-ghost btn-sm">Buscar</button>
            <?php if ($busca): ?>
            <a href="<?= APP_URL ?>/pessoas" class="btn btn-ghost btn-sm">Limpar</a>
            <?php endif; ?>
        </form>
    </div>

    <?php if (empty($pessoas)): ?>
    <div class="empty-state">
        <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        <h3>Nenhuma pessoa encontrada</h3>
        <p><?= $busca ? 'Tente uma busca diferente.' : 'Comece cadastrando a primeira pessoa.' ?></p>
        <?php if (!$busca): ?>
        <a href="<?= APP_URL ?>/pessoas/create" class="btn btn-primary">Cadastrar Pessoa</a>
        <?php endif; ?>
    </div>
    <?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nome</th>
                    <th>CPF</th>
                    <th>Sexo</th>
                    <th>Telefone</th>
                    <th>E-mail</th>
                    <th>Nascimento</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pessoas as $p): ?>
                <tr>
                    <td style="color:var(--muted);font-size:12px"><?= (int)$p['id'] ?></td>
                    <td><strong><?= htmlspecialchars($p['nome'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                    <td class="mono"><?= Pessoa::formatarCpf($p['cpf']) ?></td>
                    <td>
                        <?php
                        $sexoMap = ['M' => '♂ Masc.', 'F' => '♀ Fem.', 'O' => '⚧ Outro'];
                        echo $sexoMap[$p['sexo']] ?? $p['sexo'];
                        ?>
                    </td>
                    <td><?= htmlspecialchars($p['telefone'] ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($p['email'] ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= $p['data_nascimento'] ? date('d/m/Y', strtotime($p['data_nascimento'])) : '—' ?></td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <a href="<?= APP_URL ?>/pessoas/edit?id=<?= (int)$p['id'] ?>" class="btn btn-ghost btn-sm">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                Editar
                            </a>
                            <button class="btn btn-danger btn-sm"
                                onclick="openDeleteModal('<?= APP_URL ?>/pessoas/delete', <?= (int)$p['id'] ?>, 'Excluir a pessoa <?= htmlspecialchars(addslashes($p['nome']), ENT_QUOTES, 'UTF-8') ?>? Ela não pode ter imóveis vinculados.')">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                Excluir
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPaginas > 1): ?>
    <div style="padding:16px 24px;border-top:1px solid var(--border)">
        <div class="pagination">
            <?php if ($pagina > 1): ?>
            <a href="?<?= http_build_query(['busca' => $busca, 'pagina' => $pagina - 1]) ?>">‹</a>
            <?php endif; ?>

            <?php for ($i = max(1, $pagina - 2); $i <= min($totalPaginas, $pagina + 2); $i++): ?>
            <?php if ($i == $pagina): ?>
            <span class="active"><?= $i ?></span>
            <?php else: ?>
            <a href="?<?= http_build_query(['busca' => $busca, 'pagina' => $i]) ?>"><?= $i ?></a>
            <?php endif; ?>
            <?php endfor; ?>

            <?php if ($pagina < $totalPaginas): ?>
            <a href="?<?= http_build_query(['busca' => $busca, 'pagina' => $pagina + 1]) ?>">›</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
