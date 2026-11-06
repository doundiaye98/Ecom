<?php
declare(strict_types=1);
require __DIR__ . '/_init.php';

admin_require_login();

$message = '';
$error = '';
$user = Auth::user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_verify_csrf_post();
    $current = (string) ($_POST['current_password'] ?? '');
    $new = (string) ($_POST['new_password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');
    if ($new !== $confirm) {
        $error = 'La confirmation ne correspond pas.';
    } else {
        $result = Auth::changePassword($current, $new);
        if (!empty($result['ok'])) {
            $message = 'Mot de passe mis à jour.';
        } else {
            $error = $result['error'] ?? 'Impossible de modifier le mot de passe.';
        }
    }
}

ob_start();
?>
<h1 class="section-title">Mon compte admin</h1>
<?php if ($message): ?><p class="admin-flash"><?= htmlspecialchars($message) ?></p><?php endif; ?>
<?php if ($error): ?><p class="admin-flash is-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>

<div class="track-card" style="margin-bottom:1.25rem">
  <h2>Identifiant</h2>
  <p>Connecté en tant que <strong><?= htmlspecialchars($user['username'] ?? '') ?></strong></p>
</div>

<div class="track-card">
  <h2>Changer le mot de passe</h2>
  <form method="post" class="form-grid">
    <?= Csrf::field() ?>
    <div class="form-row form-row--full">
      <label>Mot de passe actuel</label>
      <input type="password" name="current_password" required autocomplete="current-password" />
    </div>
    <div class="form-row">
      <label>Nouveau mot de passe</label>
      <input type="password" name="new_password" required minlength="8" autocomplete="new-password" />
    </div>
    <div class="form-row">
      <label>Confirmer</label>
      <input type="password" name="confirm_password" required minlength="8" autocomplete="new-password" />
    </div>
    <div class="form-row form-row--full form-actions">
      <button class="btn btn--gold" type="submit">Mettre à jour</button>
    </div>
  </form>
</div>
<?php
admin_layout('Mon compte', ob_get_clean(), 'account');
