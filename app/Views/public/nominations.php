<?php
$pageTitle = 'Nominaciones | MTV Awards';
require __DIR__ . '/../partials/header_public.php';
?>
<div class="card">
  <div class="card-header">
    <h3 class="card-title">Todas las nominaciones</h3>
  </div>
  <div class="card-body">
    <div class="row">
      <?php if (empty($nominations)): ?>
        <div class="col-12"><p class="text-muted mb-0">No hay nominaciones disponibles.</p></div>
      <?php endif; ?>
      <?php foreach ($nominations as $nomination): ?>
        <div class="col-lg-6">
          <div class="card card-outline card-primary">
            <div class="card-body">
              <h4><?= htmlspecialchars($nomination['title']) ?></h4>
              <p class="mb-1"><strong>Categoria:</strong> <?= htmlspecialchars($nomination['category'] ?? 'Sin categoria') ?></p>
              <p class="mb-1"><strong>Tipo:</strong> <?= htmlspecialchars(ucfirst($nomination['type'])) ?></p>
              <p class="mb-3"><strong>Vigencia:</strong> <?= htmlspecialchars(($nomination['start_date'] ?? 'Sin inicio') . ' / ' . ($nomination['end_date'] ?? 'Sin fin')) ?></p>
              <a href="/nomination?id=<?= (int) $nomination['id'] ?>" class="btn btn-primary">Ver detalle</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../partials/footer_public.php'; ?>
