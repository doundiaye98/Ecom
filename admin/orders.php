<?php
declare(strict_types=1);
require __DIR__ . '/_init.php';
require_once dirname(__DIR__) . '/includes/OrderRepository.php';

admin_require_login();

$labels = order_status_labels();
$nextMap = [
    'pending_payment' => 'paid',
    'paid' => 'processing',
    'processing' => 'shipped',
    'shipped' => 'in_transit',
    'in_transit' => 'out_for_delivery',
    'out_for_delivery' => 'delivered',
    'delivered' => 'completed',
];

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_verify_csrf_post();
    $id = trim($_POST['id'] ?? '');
    $status = trim($_POST['status'] ?? '');
    $note = trim($_POST['note'] ?? '');
    if ($id && $status && isset($labels[$status])) {
        try {
            OrderRepository::updateStatus(
                $id,
                $status,
                $note !== '' ? $note : ('Mise à jour admin → ' . $labels[$status])
            );
            header('Location: orders.php?id=' . urlencode($id) . '&updated=1');
            exit;
        } catch (Throwable $e) {
            $error = $e->getMessage();
        }
    } else {
        $error = 'Statut invalide.';
    }
}

$selectedId = trim($_GET['id'] ?? '');
$orders = OrderRepository::listAll();
$selected = $selectedId ? OrderRepository::findFormatted($selectedId) : null;

ob_start();
?>
<h1 class="section-title">Commandes</h1>
<?php if (!empty($_GET['updated'])): ?><p class="admin-flash">Statut mis à jour.</p><?php endif; ?>
<?php if ($error !== ''): ?><p class="admin-flash is-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>

<?php if ($selected): ?>
  <div class="track-card" style="margin-bottom:1.5rem">
    <h2><?= htmlspecialchars($selected['id']) ?></h2>
    <p><strong><?= htmlspecialchars($selected['customer']['name'] ?? '') ?></strong> · <?= htmlspecialchars($selected['customer']['phone'] ?? '') ?></p>
    <p><?= number_format((int)$selected['total'], 0, ',', ' ') ?> FCFA · <span class="pill"><?= htmlspecialchars($labels[$selected['status']] ?? $selected['status']) ?></span></p>
    <p>Suivi : <strong><?= htmlspecialchars($selected['trackingNumber'] ?? '') ?></strong></p>
    <?php if (!empty($selected['customer']['address'])): ?>
      <p>Adresse : <?= htmlspecialchars($selected['customer']['address']) ?><?= !empty($selected['customer']['city']) ? ', ' . htmlspecialchars($selected['customer']['city']) : '' ?></p>
    <?php endif; ?>
    <ul>
      <?php foreach ($selected['items'] as $item): ?>
        <li><?= htmlspecialchars($item['name']) ?> × <?= (int)$item['qty'] ?> — <?= number_format((int)$item['price'] * (int)$item['qty'], 0, ',', ' ') ?> FCFA</li>
      <?php endforeach; ?>
    </ul>

    <form method="post" class="form-grid" style="margin-top:1.25rem">
      <?= Csrf::field() ?>
      <input type="hidden" name="id" value="<?= htmlspecialchars($selected['id']) ?>" />
      <div class="form-row">
        <label>Changer le statut</label>
        <select name="status" required>
          <?php foreach ($labels as $key => $label): ?>
            <option value="<?= htmlspecialchars($key) ?>" <?= $selected['status'] === $key ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-row">
        <label>Note (optionnel)</label>
        <input name="note" placeholder="Ex: Colis remis au transporteur" />
      </div>
      <div class="form-row form-row--full form-actions">
        <button class="btn btn--gold" type="submit">Enregistrer le statut</button>
        <?php $next = $nextMap[$selected['status']] ?? null; if ($next): ?>
          <button class="btn btn--ghost" type="submit" name="status" value="<?= htmlspecialchars($next) ?>">Passer à : <?= htmlspecialchars($labels[$next]) ?></button>
        <?php endif; ?>
        <a class="btn btn--ghost" href="../espace-client.php?view=order&id=<?= urlencode($selected['id']) ?>" target="_blank">Voir côté client</a>
        <a class="btn btn--ghost" href="orders.php">Retour liste</a>
      </div>
    </form>
  </div>
<?php endif; ?>

<?php if (!$orders): ?>
  <div class="track-card"><p>Aucune commande.</p></div>
<?php else: ?>
  <table class="admin-table">
    <thead><tr><th>Commande</th><th>Client</th><th>Total</th><th>Statut</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($orders as $order): ?>
        <tr>
          <td><a href="orders.php?id=<?= urlencode($order['id']) ?>"><?= htmlspecialchars($order['id']) ?></a></td>
          <td><?= htmlspecialchars($order['customer']['name'] ?? '') ?><br><small><?= htmlspecialchars($order['customer']['phone'] ?? '') ?></small></td>
          <td><?= number_format((int)$order['total'], 0, ',', ' ') ?> FCFA</td>
          <td><?= htmlspecialchars($labels[$order['status']] ?? $order['status']) ?></td>
          <td>
            <div class="admin-actions-inline">
              <a class="btn btn--ghost btn--sm" href="orders.php?id=<?= urlencode($order['id']) ?>">Modifier</a>
              <?php $next = $nextMap[$order['status']] ?? null; if ($next): ?>
                <form method="post">
                  <?= Csrf::field() ?>
                  <input type="hidden" name="id" value="<?= htmlspecialchars($order['id']) ?>" />
                  <input type="hidden" name="status" value="<?= htmlspecialchars($next) ?>" />
                  <button class="btn btn--gold btn--sm" type="submit">→ <?= htmlspecialchars($labels[$next]) ?></button>
                </form>
              <?php endif; ?>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>
<?php
admin_layout('Commandes', ob_get_clean(), 'orders');
