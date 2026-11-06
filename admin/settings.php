<?php
declare(strict_types=1);
require __DIR__ . '/_init.php';
require_once dirname(__DIR__) . '/includes/SettingsRepository.php';

admin_require_login();

$message = '';
$error = '';
$public = SettingsRepository::allPublic();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_verify_csrf_post();
    try {
        SettingsRepository::set('site_name', trim($_POST['site_name'] ?? 'Native Vita'));
        SettingsRepository::set('whatsapp', preg_replace('/\D+/', '', (string) ($_POST['whatsapp'] ?? '')) ?: '19297258257');
        SettingsRepository::set('contact_email', trim($_POST['contact_email'] ?? ''));
        SettingsRepository::set('shipping_fee', (string) max(0, (int) ($_POST['shipping_fee'] ?? 0)));
        SettingsRepository::set('free_shipping_from', (string) max(0, (int) ($_POST['free_shipping_from'] ?? 0)));
        $message = 'Réglages enregistrés.';
        $public = SettingsRepository::allPublic();
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

ob_start();
?>
<h1 class="section-title">Réglages du site</h1>
<?php if ($message): ?><p class="admin-flash"><?= htmlspecialchars($message) ?></p><?php endif; ?>
<?php if ($error): ?><p class="admin-flash is-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>

<div class="track-card">
  <form method="post" class="form-grid">
    <?= Csrf::field() ?>
    <div class="form-row">
      <label>Nom du site</label>
      <input name="site_name" required value="<?= htmlspecialchars($public['siteName'] ?? 'Native Vita') ?>" />
    </div>
    <div class="form-row">
      <label>Email de contact</label>
      <input name="contact_email" type="email" value="<?= htmlspecialchars($public['contactEmail'] ?? '') ?>" />
    </div>
    <div class="form-row">
      <label>WhatsApp (chiffres uniquement)</label>
      <input name="whatsapp" value="<?= htmlspecialchars($public['whatsapp'] ?? '') ?>" placeholder="19297258257" />
    </div>
    <div class="form-row">
      <label>Frais de livraison (FCFA)</label>
      <input name="shipping_fee" type="number" min="0" value="<?= (int)($public['shippingFee'] ?? 2000) ?>" />
    </div>
    <div class="form-row">
      <label>Livraison gratuite dès (FCFA)</label>
      <input name="free_shipping_from" type="number" min="0" value="<?= (int)($public['freeShippingFrom'] ?? 50000) ?>" />
    </div>
    <div class="form-row form-row--full form-actions">
      <button class="btn btn--gold" type="submit">Enregistrer</button>
    </div>
  </form>
</div>
<?php
admin_layout('Réglages', ob_get_clean(), 'settings');
