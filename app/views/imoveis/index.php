<?php
$pageTitle    = 'Imóveis';
$pageSubtitle = $total . ' registro(s) encontrado(s)';
$pageAction   = ['url' => '/imoveis/create', 'label' => 'Novo Imóvel'];
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header">
        <form method="GET" action="<?= APP_URL ?>/imoveis" style="flex:1;display:flex;gap:12px;align-items:center">
            <div class="search-input-wrap" style="flex:1;max-width:400px">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="busca" placeholder="Buscar por logradouro, bairro ou proprietário…"
                       value="<?= htmlspecialchars($busca, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <button type="submit" class="btn btn-ghost btn-sm">Buscar</button>
            <?php if ($busca): ?>
            <a href="<?= APP_URL ?>/imoveis" class="btn btn-ghost btn-sm">Limpar</a>
            <?php endif; ?>
        </form>
    </div>

    <?php if (empty($imoveis)): ?>
    <div class="empty-state">
        <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        <h3>Nenhum imóvel encontrado</h3>
        <p><?= $busca ? 'Tente uma busca diferente.' : 'Comece cadastrando o primeiro imóvel.' ?></p>
        <?php if (!$busca): ?>
        <a href="<?= APP_URL ?>/imoveis/create" class="btn btn-primary">Cadastrar Imóvel</a>
        <?php endif; ?>
    </div>
    <?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Insc. Municipal</th>
                    <th>Logradouro</th>
                    <th>Número</th>
                    <th>Bairro</th>
                    <th>Complemento</th>
                    <th>Proprietário</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($imoveis as $im): ?>
                <tr>
                    <td>
                        <span class="badge badge-blue"><?= str_pad($im['id'], 6, '0', STR_PAD_LEFT) ?></span>
                    </td>
                    <td><strong><?= htmlspecialchars($im['logradouro'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                    <td><?= htmlspecialchars($im['numero'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($im['bairro'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($im['complemento'] ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <span class="badge badge-green">
                            <?= htmlspecialchars($im['proprietario_nome'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <a href="<?= APP_URL ?>/imoveis/edit?id=<?= (int)$im['id'] ?>" class="btn btn-ghost btn-sm">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                Editar
                            </a>
                            <button class="btn btn-danger btn-sm"
                                onclick="openDeleteModal('<?= APP_URL ?>/imoveis/delete', <?= (int)$im['id'] ?>, 'Excluir o imóvel em <?= htmlspecialchars(addslashes($im['logradouro'] . ', ' . $im['numero']), ENT_QUOTES, 'UTF-8') ?>?')">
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
