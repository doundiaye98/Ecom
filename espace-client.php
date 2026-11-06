<?php
declare(strict_types=1);

require __DIR__ . '/includes/customer.php';

customer_boot();
$view = customer_initial_view();
$orderId = customer_order_id();

if ($view === 'order' && $orderId === '') {
    $view = 'track';
}

customer_head('Espace client', $view === 'order' ? 'orders' : $view);
$siteName = storefront_site_name();
?>

<section class="account-auth" id="authGate">
  <div class="account-auth__card">
    <div class="account-auth__logo">
      <img src="logo/native-vita.jpeg?v=20261012" alt="<?= storefront_escape($siteName) ?>" />
    </div>
    <h1 class="account-auth__title">Mon compte</h1>
    <p class="account-auth__lead">Connectez-vous pour suivre vos commandes.</p>

    <div class="account-auth__tabs" role="tablist">
      <button type="button" class="account-auth__tab is-active" data-auth-tab="login" role="tab" aria-selected="true">Connexion</button>
      <button type="button" class="account-auth__tab" data-auth-tab="register" role="tab" aria-selected="false">Créer un compte</button>
    </div>

    <form id="loginForm" class="account-auth__form" autocomplete="on">
      <div class="account-field">
        <label for="loginPhone">Téléphone</label>
        <input id="loginPhone" name="phone" type="tel" placeholder="77 123 45 67" required autocomplete="tel" />
      </div>
      <div class="account-field">
        <label for="loginPassword">Mot de passe</label>
        <input id="loginPassword" name="password" type="password" required minlength="8" autocomplete="current-password" />
      </div>
      <button type="submit" class="btn btn--gold btn--full">Se connecter</button>
    </form>

    <form id="registerForm" class="account-auth__form" hidden autocomplete="on">
      <div class="account-field">
        <label for="regName">Nom complet</label>
        <input id="regName" name="name" required autocomplete="name" />
      </div>
      <div class="account-field">
        <label for="regPhone">Téléphone</label>
        <input id="regPhone" name="phone" type="tel" placeholder="77 123 45 67" required autocomplete="tel" />
      </div>
      <div class="account-field">
        <label for="regEmail">Email (optionnel)</label>
        <input id="regEmail" name="email" type="email" autocomplete="email" />
      </div>
      <div class="account-field">
        <label for="regPassword">Mot de passe</label>
        <input id="regPassword" name="password" type="password" required minlength="8" autocomplete="new-password" />
      </div>
      <div class="account-field">
        <label for="regPassword2">Confirmer</label>
        <input id="regPassword2" name="password2" type="password" required minlength="8" autocomplete="new-password" />
      </div>
      <p class="account-auth__hint">Minimum 8 caractères. Vos anciennes commandes liées à ce numéro seront rattachées.</p>
      <button type="submit" class="btn btn--gold btn--full">Créer mon compte</button>
    </form>
  </div>
</section>

<div id="accountApp" hidden>
<?php
customer_shell_start($view === 'order' ? 'orders' : $view);
?>

<!-- Orders -->
<section class="account-panel<?= in_array($view, ['orders', 'dashboard'], true) ? ' is-active' : '' ?>" id="panelOrders" data-panel="orders">
  <div class="account-section">
    <div class="account-section__head">
      <h2>Mes commandes</h2>
      <a href="index.php#produits" class="account-section__link">Continuer mes achats</a>
    </div>

    <div class="account-filters" id="ordersFilters" hidden>
      <button type="button" class="account-filter is-active" data-filter="all">Toutes</button>
      <button type="button" class="account-filter" data-filter="active">En cours</button>
      <button type="button" class="account-filter" data-filter="completed">Terminées</button>
    </div>

    <div id="ordersList" class="account-orders account-loading">
      <div class="account-skeleton"></div>
      <div class="account-skeleton"></div>
    </div>
  </div>
</section>

<!-- Order detail -->
<section class="account-panel<?= $view === 'order' ? ' is-active' : '' ?>" id="panelOrder" data-panel="order">
  <button type="button" class="account-back" id="orderBack">← Retour</button>
  <div id="orderDetail"></div>
</section>

<!-- Track -->
<section class="account-panel<?= $view === 'track' ? ' is-active' : '' ?>" id="panelTrack" data-panel="track">
  <div class="account-section">
    <div class="account-section__head">
      <h2>Suivre un colis</h2>
    </div>
    <form class="account-track-form" id="trackForm">
      <label class="visually-hidden" for="trackQuery">Numéro de suivi</label>
      <input id="trackQuery" type="search" placeholder="N° commande ou suivi" required />
      <button class="btn btn--gold" type="submit">Rechercher</button>
    </form>
    <p class="account-track-box__hint">Indiquez le numéro reçu par SMS ou email.</p>
    <div id="trackResult" hidden></div>
  </div>
</section>

<!-- Profile -->
<section class="account-panel<?= $view === 'profile' ? ' is-active' : '' ?>" id="panelProfile" data-panel="profile">
  <div class="account-section">
    <div class="account-section__head">
      <h2>Mon profil</h2>
    </div>
    <form id="profileForm" class="account-profile-form">
      <div class="account-profile-grid">
        <div class="account-field">
          <label for="profileName">Nom complet</label>
          <input id="profileName" name="name" autocomplete="name" />
        </div>
        <div class="account-field">
          <label for="profilePhone">Téléphone</label>
          <input id="profilePhone" name="phone" type="tel" readonly disabled />
        </div>
        <div class="account-field">
          <label for="profileEmail">Email</label>
          <input id="profileEmail" name="email" type="email" autocomplete="email" />
        </div>
        <div class="account-field">
          <label for="profileCity">Ville</label>
          <input id="profileCity" name="city" autocomplete="address-level2" />
        </div>
        <div class="account-field account-field--full">
          <label for="profileAddress">Adresse de livraison</label>
          <input id="profileAddress" name="address" autocomplete="street-address" />
        </div>
        <div class="account-field account-field--full">
          <label for="profilePassword">Nouveau mot de passe (optionnel)</label>
          <input id="profilePassword" name="password" type="password" minlength="8" autocomplete="new-password" />
        </div>
      </div>
      <div class="account-profile-actions">
        <button type="submit" class="btn btn--gold">Enregistrer</button>
      </div>
    </form>
  </div>
</section>

<!-- Hidden stubs for JS compatibility -->
<div id="panelDashboard" hidden data-panel="dashboard"></div>
<span id="statActive" hidden>—</span>
<span id="statCompleted" hidden>—</span>
<span id="statSpent" hidden>—</span>
<div id="dashboardOrders" hidden></div>
<div id="accountAvatar" hidden aria-hidden="true">NV</div>
<button type="button" id="accountNavLogout" hidden>Déconnexion</button>

<script>
  window.PEV_ACCOUNT = {
    initialView: <?= json_encode($view === 'dashboard' ? 'orders' : $view, JSON_THROW_ON_ERROR) ?>,
    orderId: <?= json_encode($orderId, JSON_THROW_ON_ERROR) ?>
  };
</script>

<?php
customer_shell_end();
