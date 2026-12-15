<?= $this->extend('main') ?>
<?= $this->section('content') ?>
<style>
    .stock-cards-page { --stock-ink:#172b4d; --stock-muted:#718096; --stock-line:#e7edf4; --stock-blue:#2563eb; }
    .stock-page-heading { display:flex; align-items:center; justify-content:space-between; gap:1rem; margin:0 0 1.35rem; }
    .stock-page-heading h2 { color:var(--stock-ink); font-size:1.65rem; font-weight:700; margin:.2rem 0 .25rem; letter-spacing:-.025em; }
    .stock-page-heading p { color:var(--stock-muted); margin:0; }
    .stock-eyebrow { color:var(--stock-blue); font-size:.7rem; font-weight:700; letter-spacing:.12em; }
    .stock-page-heading .btn { border-radius:.55rem; box-shadow:0 4px 10px rgba(37,99,235,.15); padding:.65rem .9rem; }
    .stock-summary-row { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)) auto; align-items:stretch; gap:.8rem; margin-bottom:1rem; }
    .stock-summary-card { display:flex; align-items:center; gap:.8rem; min-height:86px; padding:.9rem 1rem; background:#fff; border:1px solid var(--stock-line); border-radius:.75rem; box-shadow:0 3px 14px rgba(22,42,70,.035); }
    .stock-summary-icon { width:42px; height:42px; display:grid; place-items:center; border-radius:.7rem; font-size:1.1rem; }
    .icon-blue { color:#2563eb; background:#eff6ff; } .icon-red { color:#dc3545; background:#fff1f2; } .icon-slate { color:#64748b; background:#f1f5f9; }
    .stock-summary-label { display:block; color:var(--stock-muted); font-size:.78rem; }
    .stock-summary-card strong { display:block; color:var(--stock-ink); font-size:1.25rem; line-height:1.3; }
    .stock-summary-scope { align-self:end; color:var(--stock-muted); font-size:.74rem; padding:0 0 .45rem .25rem; white-space:nowrap; }
    .stock-list-panel { background:#fff; border:1px solid var(--stock-line); border-radius:.8rem; box-shadow:0 5px 22px rgba(22,42,70,.045); overflow:hidden; }
    .stock-list-toolbar { display:flex; justify-content:space-between; align-items:center; gap:1rem; padding:1.1rem 1.2rem; border-bottom:1px solid var(--stock-line); }
    .stock-list-toolbar h3 { color:var(--stock-ink); font-size:1rem; font-weight:700; margin:0 0 .2rem; }
    .stock-list-toolbar p { color:var(--stock-muted); font-size:.82rem; margin:0; }
    .stock-search-form { display:flex; align-items:center; justify-content:flex-end; gap:.55rem; width:min(690px,65%); }
    .stock-project-filter { flex:0 0 190px; min-width:0; }
    .stock-keyword-filter { flex:1 1 auto; min-width:180px; }
    .stock-search-form .form-control, .stock-search-form .input-group-text, .stock-search-button { min-height:39px; border-color:#dbe3ec; }
    .stock-search-form .input-group-text { background:#f8fafc; color:#718096; }
    .stock-search-button { border-radius:.35rem; padding:0 .9rem; }
    .stock-card-table { margin:0; color:#34445b; }
    .stock-card-table thead th { background:#f7f9fc; color:#718096; border-top:0; border-bottom:1px solid var(--stock-line); font-size:.69rem; text-transform:uppercase; letter-spacing:.055em; padding:.85rem 1rem; white-space:nowrap; }
    .stock-card-table tbody td { border-top:1px solid #edf1f6; padding:.9rem 1rem; vertical-align:middle; }
    .stock-card-table tbody tr:hover { background:#f9fbfe; }
    .stock-card-table tbody tr.stock-row-low { background:#fffafa; }
    .stock-project-link { color:#315f9f; font-weight:600; white-space:nowrap; }
    .stock-project-link .bi { opacity:.45; font-size:.72rem; margin-left:.15rem; }
    .stock-item-name { color:var(--stock-ink); font-weight:600; line-height:1.35; }
    .stock-status { display:inline-flex; align-items:center; gap:.3rem; margin-top:.25rem; font-size:.72rem; font-weight:600; }
    .stock-status-low { color:#b42332; } .stock-status-empty { color:#64748b; } .stock-status-ok { color:#21805a; }
    .stock-quantity { color:#526176; font-variant-numeric:tabular-nums; white-space:nowrap; }
    .stock-quantity-low { color:#b42332; font-weight:700; }
    .stock-actions { white-space:nowrap; }
    .stock-actions .btn { width:33px; height:32px; padding:.25rem; margin-left:.15rem; }
    .stock-empty-state { text-align:center; padding:3rem 1rem; }
    .stock-empty-state > span { display:grid; place-items:center; margin:0 auto .8rem; width:48px; height:48px; border-radius:50%; background:#eff6ff; color:#2563eb; font-size:1.2rem; }
    .stock-empty-state h4 { color:var(--stock-ink); font-size:1rem; font-weight:700; }
    .stock-empty-state p { color:var(--stock-muted); margin:0; }
    .stock-loader { display:flex; align-items:center; justify-content:center; gap:.7rem; padding:1.2rem; color:var(--stock-muted); }
    .stock-pagination { padding:.75rem 1rem; border-top:1px solid var(--stock-line); }
    @media (max-width: 900px) { .stock-summary-row { grid-template-columns:repeat(3,minmax(0,1fr)); } .stock-summary-scope { grid-column:1/-1; justify-self:end; } .stock-list-toolbar { align-items:flex-start; flex-direction:column; } .stock-search-form { width:100%; justify-content:flex-start; } }
    @media (max-width: 575px) { .stock-page-heading { align-items:flex-start; flex-direction:column; } .stock-summary-row { grid-template-columns:1fr; } .stock-summary-scope { grid-column:auto; justify-self:start; } .stock-search-form { flex-wrap:wrap; } .stock-project-filter, .stock-keyword-filter { flex:1 1 100%; } .stock-search-button { width:100%; } .stock-card-table thead th, .stock-card-table tbody td { padding:.7rem .65rem; } }
</style>
<?php
$stockcards = $stockcards ?? [];
$pageCardCount = count($stockcards);
$pageReorderCount = count(array_filter($stockcards, static fn ($card) => !empty($card['requires_reorder'])));
$pageNoMovementCount = count(array_filter($stockcards, static fn ($card) => empty($card['has_movements'])));
?>
<div class="module-list-page stock-cards-page">
    <div class="stock-page-heading">
        <div>
            <div class="stock-eyebrow"><i class="bi bi-box-seam"></i> INVENTORY</div>
            <h2><?= esc($title ?? $page_name ?? 'Stock Cards') ?></h2>
            <p>Review project stock balances, reorder points, and card actions.</p>
        </div>
        <a href="#" class="btn btn-primary generate_sc <?= GotAccess('RS', 0, 0, 1) ?>">
            <i class="bi bi-arrow-repeat mr-1"></i> Generate / Re-generate Stock Cards
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success" role="status"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="stock-summary-row" aria-label="Current page summary">
        <div class="stock-summary-card">
            <span class="stock-summary-icon icon-blue"><i class="bi bi-card-list"></i></span>
            <div><span class="stock-summary-label">Cards on this page</span><strong><?= number_format($pageCardCount) ?></strong></div>
        </div>
        <div class="stock-summary-card">
            <span class="stock-summary-icon icon-red"><i class="bi bi-exclamation-triangle"></i></span>
            <div><span class="stock-summary-label">Reorder required</span><strong><?= number_format($pageReorderCount) ?></strong></div>
        </div>
        <div class="stock-summary-card">
            <span class="stock-summary-icon icon-slate"><i class="bi bi-clock-history"></i></span>
            <div><span class="stock-summary-label">Without movements</span><strong><?= number_format($pageNoMovementCount) ?></strong></div>
        </div>
        <span class="stock-summary-scope">Counts reflect the current page</span>
    </div>

    <section class="stock-list-panel">
        <div class="stock-list-toolbar">
            <div>
                <h3>Inventory cards</h3>
                <p>Search by item or narrow the list to a project.</p>
            </div>
            <?= form_open(base_url('stock-cards/search'), ['class' => 'stock-search-form']) ?>
                <div class="stock-project-filter">
                    <label class="sr-only" for="project">Filter by project</label>
                    <select class="form-control" name="project" id="project" style="width:100%"></select>
                </div>
                <div class="stock-keyword-filter">
                    <label class="sr-only" for="search">Search item name or description</label>
                    <div class="input-group">
                        <div class="input-group-prepend"><span class="input-group-text"><i class="bi bi-search"></i></span></div>
                        <input type="text" class="form-control" name="search" id="search" value="<?= esc($search ?? '') ?>" placeholder="Search item name or description">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary stock-search-button">Search</button>
            <?= form_close() ?>
        </div>

        <div class="table-responsive">
            <table class="table stock-card-table" id="itemTable">
                <thead>
                    <tr>
                        <th class="d-none">ID</th>
                        <th>Project</th>
                        <th>Item</th>
                        <th class="text-right">Reorder point</th>
                        <th class="text-right">On-hand balance</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($stockcards as $stockcard): ?>
                    <?php
                        $onHand = (float) ($stockcard['on-hand-qty'] ?? 0);
                        $reorderPoint = (float) ($stockcard['reorder_point'] ?? 0);
                        $requiresReorder = !empty($stockcard['requires_reorder']);
                    ?>
                    <tr class="<?= $requiresReorder ? 'stock-row-low' : '' ?>">
                        <td class="d-none"><?= esc($stockcard['id']) ?></td>
                        <td>
                            <a class="stock-project-link" href="<?= base_url('projects/edit/' . (int) ($stockcard['project']['id'] ?? 0)) ?>" target="_blank" rel="noopener">
                                <?= esc($stockcard['project']['code'] ?? '—') ?>
                                <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                            </a>
                        </td>
                        <td>
                            <div class="stock-item-name"><?= esc($stockcard['item']['description'] ?? '') ?></div>
                            <?php if ($requiresReorder): ?>
                                <span class="stock-status stock-status-low"><i class="bi bi-exclamation-circle-fill"></i> Reorder required</span>
                            <?php elseif (empty($stockcard['has_movements'])): ?>
                                <span class="stock-status stock-status-empty"><i class="bi bi-info-circle-fill"></i> No movements yet</span>
                            <?php elseif ($onHand <= 0): ?>
                                <span class="stock-status stock-status-empty"><i class="bi bi-dash-circle-fill"></i> Out of stock</span>
                            <?php else: ?>
                                <span class="stock-status stock-status-ok"><i class="bi bi-check-circle-fill"></i> In stock</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-right stock-quantity"><?= number_format($reorderPoint, 2) ?></td>
                        <td class="text-right stock-quantity <?= $requiresReorder ? 'stock-quantity-low' : '' ?>"><?= number_format($onHand, 2) ?></td>
                        <td class="text-right stock-actions">
                            <a href="<?= base_url('stock-cards/edit/' . (int) $stockcard['id']) ?>" class="btn btn-sm btn-outline-primary" title="Edit stock card" aria-label="Edit stock card">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            <?php if (empty($stockcard['has_movements'])): ?>
                                <a href="<?= base_url('stock-cards/delete/' . (int) $stockcard['id']) ?>" class="btn btn-sm btn-outline-danger" title="Delete empty stock card" aria-label="Delete empty stock card" onclick="return confirm('Are you sure you want to delete this empty stock card?');">
                                    <i class="bi bi-trash-fill"></i>
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if (empty($stockcards)): ?>
            <div class="stock-empty-state">
                <span><i class="bi bi-search"></i></span>
                <h4>No stock cards found</h4>
                <p>Try changing the project filter or search terms.</p>
            </div>
        <?php endif; ?>

        <div id="loader" class="stock-loader" style="display:none;">
            <div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>
            <span>Generating stock cards…</span>
        </div>

        <?php if ($pager->getPageCount() > 1): ?>
            <div class="stock-pagination"><?= $pager->links() ?></div>
        <?php endif; ?>
    </section>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function() {
        let selectedValue = "<?= $project ?>";

        $('.generate_sc').on('click', function() {
            console.log('Generate button pressed!');

            $('#loader').show();
            $('.generate_sc').prop('disabled', true);
            $('.stock-pagination .pagination').hide();
            $('#itemTable tbody').html('');
            $.ajax({
                url: "<?= base_url('stock-cards/generate'); ?>",
                method: "POST",
                contentType: "application/json",
                success: function() {
                    $('#loader').hide();
                    $('.generate_sc').prop('disabled', false);
                    window.location.href = "<?= base_url('stock-cards/'); ?>";
                }
            });
        });

        $('#project').select2({
            placeholder: 'Filter by project',
            allowClear: true,
            width: 'resolve',
            containerCssClass: 'form-control select2-custom',
            ajax: {
                url: '<?= base_url("projects/get-projects") ?>',
                dataType: 'json',
                data: function(params) { return { search: params.term }; },
                processResults: function(data) {
                    return { results: data.map(project => ({ id: project.id, text: project.code })) };
                },
                cache: true
            }
        });

        if (selectedValue) projectDetail(selectedValue);

        function projectDetail(id) {
            $.ajax({
                url: '<?= base_url('projects/get-project-detail-by-id') ?>',
                type: 'GET',
                data: { id: id },
                dataType: 'json',
                success: function(response) {
                    let option = new Option(response.code, id, true, true);
                    $('#project').append(option).trigger('change');
                },
                error: function(xhr, status, error) { console.error('Error:', error); }
            });
        }
    });
</script>
<?= $this->endSection() ?>
