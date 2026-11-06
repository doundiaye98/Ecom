<?php

declare(strict_types=1);

require_once __DIR__ . '/storefront.php';

function customer_boot(): void
{
    storefront_boot();
}

function customer_initial_view(): string
{
    $view = trim((string) ($_GET['view'] ?? 'orders'));
    $allowed = ['dashboard', 'orders', 'track', 'profile', 'order'];
    if (!in_array($view, $allowed, true)) {
        return 'orders';
    }
    // Ancien "dashboard" → commandes (compte client simple)
    if ($view === 'dashboard') {
        return 'orders';
    }
    return $view;
}

function customer_order_id(): string
{
    return trim((string) ($_GET['id'] ?? ''));
}

function customer_head(string $title, string $active = 'orders'): void
{
    $site = storefront_site_name();
    $fullTitle = $title . ' — ' . $site;
    if ($active === 'dashboard') {
        $active = 'orders';
    }
    ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, viewport-fit=cover" />
  <title><?= storefront_escape($fullTitle) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css?v=20260912e" />
  <link rel="stylesheet" href="css/account.css?v=20260912e" />
  <link rel="stylesheet" href="css/chatbot.css?v=20260912e" />
  <link rel="stylesheet" href="css/consent.css?v=20260912e" />
</head>
<body class="account-page" data-active-nav="<?= storefront_escape($active) ?>">
  <header class="account-topbar">
    <div class="container account-topbar__inner">
      <a href="index.php" class="account-topbar__brand">
        <img src="logo/native-vita.jpeg?v=20261012" alt="<?= storefront_escape($site) ?>" />
      </a>
      <div class="account-topbar__links">
        <a href="index.php#produits">Boutique</a>
        <span class="account-topbar__hello" id="accountNavUser" hidden></span>
        <button type="button" class="account-topbar__logout" id="customerLogoutBtn" hidden>Déconnexion</button>
      </div>
    </div>
  </header>
    <?php
}

function customer_shell_start(string $active = 'orders'): void
{
    if ($active === 'dashboard') {
        $active = 'orders';
    }
    $nav = [
        'orders' => ['label' => 'Mes commandes', 'href' => 'espace-client.php?view=orders'],
        'track' => ['label' => 'Suivre un colis', 'href' => 'espace-client.php?view=track'],
        'profile' => ['label' => 'Mon profil', 'href' => 'espace-client.php?view=profile'],
    ];
    ?>
  <div class="account-wrap container">
    <div class="account-hello">
      <p class="account-hello__eyebrow">Espace client</p>
      <h1 class="account-hello__title" id="dashboardGreeting">Bonjour</h1>
      <p class="account-hello__text" id="dashboardDesc">Retrouvez vos commandes et vos informations en un clin d’œil.</p>
    </div>

    <nav class="account-tabs" aria-label="Navigation compte">
      <?php foreach ($nav as $key => $item): ?>
        <a href="<?= storefront_escape($item['href']) ?>"
           class="account-tabs__link<?= $active === $key || ($active === 'order' && $key === 'orders') ? ' is-active' : '' ?>"
           data-nav="<?= storefront_escape($key) ?>">
          <?= storefront_escape($item['label']) ?>
        </a>
      <?php endforeach; ?>
    </nav>

    <main class="account-main" id="accountMain">
    <?php
}

function customer_shell_end(): void
{
    ?>
    </main>
  </div>
</div>
<div class="toast" id="toast" role="status" aria-live="polite"></div>
<script src="js/dom-safe.js?v=20260912e"></script>
<script src="js/store.js?v=20260912e"></script>
<script src="js/account.js?v=20260912e"></script>
<script src="js/consent.js?v=20260912e"></script>
<script src="js/chatbot.js?v=20260912e"></script>
</body>
</html>
    <?php
}
