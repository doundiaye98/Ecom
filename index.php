<?php
declare(strict_types=1);
require __DIR__ . '/includes/storefront.php';
require_once __DIR__ . '/includes/SettingsRepository.php';
storefront_boot();
$contactEmail = 'Silhouettevitabyfaebenediop@gmail.com';
try {
  $contactEmail = SettingsRepository::allPublic()['contactEmail'] ?? $contactEmail;
} catch (Throwable $e) {
  ErrorHandler::log('DB', $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, viewport-fit=cover" />
  <meta name="description" content="Silhouette Vita by Faebene Diop — Compléments alimentaires premium pour votre vitalité, beauté et bien-être." />
  <title>Silhouette Vita — By Faebene Diop</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Great+Vibes&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css?v=20261109" />
  <link rel="stylesheet" href="css/chatbot.css?v=20260921g" />
  <link rel="stylesheet" href="css/consent.css?v=20260921g" />
</head>
<body class="has-page-bg">
  <div class="announcement">
    <p><span class="announcement__full">Silhouette Vita · Made in USA &amp; Asia · Livraison soignée</span><span class="announcement__short">Silhouette Vita · Livraison soignée</span></p>
  </div>

  <header class="header" id="header">
    <div class="container header__inner">
      <button class="nav-toggle" id="navToggle" aria-label="Ouvrir le menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>

      <a href="#accueil" class="brand">
        <img src="logo/native-vita.png?v=20261109" alt="Silhouette Vita by Faebene Diop" class="brand__logo" />
      </a>

      <div class="header__actions">
        <div class="currency-switch" id="currencySwitch" role="group" aria-label="Devise">
          <button type="button" class="currency-switch__btn" data-currency="XOF" aria-pressed="true">FCFA</button>
          <button type="button" class="currency-switch__btn" data-currency="EUR" aria-pressed="false">EUR</button>
          <button type="button" class="currency-switch__btn" data-currency="USD" aria-pressed="false">USD</button>
        </div>
        <button class="icon-btn" id="searchToggle" aria-label="Rechercher">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
        </button>
        <button class="icon-btn cart-btn" id="cartToggle" aria-label="Panier">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M6 6h15l-1.5 9h-12z"/><path d="M6 6L5 3H2"/><circle cx="9" cy="20" r="1.2"/><circle cx="18" cy="20" r="1.2"/></svg>
          <span class="cart-count" id="cartCount">0</span>
        </button>
      </div>
    </div>

    <nav class="nav" id="nav" aria-label="Navigation principale">
      <a href="#accueil" class="nav__link">Accueil</a>
      <a href="#produits" class="nav__link">Produits</a>
      <a href="#bienfaits" class="nav__link">Bienfaits</a>
      <a href="espace-client.php" class="nav__link">Espace client</a>
      <a href="#contact" class="nav__link">Contact</a>
    </nav>

    <div class="search-bar" id="searchBar">
      <div class="container">
        <label class="visually-hidden" for="searchInput">Rechercher un produit</label>
        <input type="search" id="searchInput" name="search" placeholder="Rechercher un produit…" autocomplete="off" />
      </div>
    </div>
  </header>

  <div class="page-bg page-bg--slideshow" aria-hidden="true" data-hero-slideshow data-interval="5000">
    <div class="page-bg__track" data-hero-track>
      <div class="page-bg__slide"><img src="img/native_vita_homme_force_1.jpg" alt="" decoding="async" /></div>
      <div class="page-bg__slide"><img src="img/native_vita_homme_energie_2.jpg" alt="" decoding="async" /></div>
      <div class="page-bg__slide"><img src="img/native_vita_homme_endurance_3.jpg" alt="" decoding="async" /></div>
      <div class="page-bg__slide"><img src="img/native_vita_glow_2.jpg" alt="" decoding="async" /></div>
      <div class="page-bg__slide"><img src="img/native_vita_silhouette_4.jpg" alt="" decoding="async" /></div>
      <div class="page-bg__slide"><img src="img/native_vita_homme_force_1.jpg" alt="" decoding="async" /></div>
    </div>
  </div>

  <main class="page-content page-shell">
    <section class="hero" id="accueil">
      <div class="container hero__content">
        <div class="hero__brand reveal">
          <img src="logo/native-vita.png?v=20261109" alt="Silhouette Vita by Faebene Diop" class="hero__logo" />
        </div>
        <h1 class="hero__title reveal reveal-delay-1">Votre <span class="text-gold">vitalité</span>, <span class="text-green">naturellement</span></h1>
        <p class="hero__byline reveal reveal-delay-1">
          <span class="brand-script">By</span>
          <span class="brand-signature">Faebene Diop</span>
        </p>
        <p class="hero__subtitle reveal reveal-delay-2">
          Multivitamines, collagène, protéines et skin care — Made in USA &amp; Asia.
        </p>
        <div class="hero__cta reveal reveal-delay-3">
          <a href="#produits" class="btn btn--gold">Découvrir la collection</a>
          <a href="#histoire" class="btn btn--ghost btn--light">Notre vision</a>
        </div>
      </div>

      <div class="hero__dots" id="heroDots" aria-label="Diaporama">
        <button type="button" class="hero__dot is-active" data-slide="0" aria-label="Photo 1"></button>
        <button type="button" class="hero__dot" data-slide="1" aria-label="Photo 2"></button>
        <button type="button" class="hero__dot" data-slide="2" aria-label="Photo 3"></button>
        <button type="button" class="hero__dot" data-slide="3" aria-label="Photo 4"></button>
        <button type="button" class="hero__dot" data-slide="4" aria-label="Photo 5"></button>
      </div>

      <div class="hero__scroll" aria-hidden="true">
        <span>Scroll</span>
        <div class="hero__scroll-line"></div>
      </div>
    </section>

    <section class="trust-strip">
      <div class="container trust-strip__grid">
        <div class="trust-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 3l7 3v5c0 5-3 8-7 10-4-2-7-5-7-10V6l7-3z"/></svg>
          <div>
            <strong>Qualité sélectionnée</strong>
            <span>Formules premium</span>
          </div>
        </div>
        <div class="trust-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          <div>
            <strong>Nature & science</strong>
            <span>Ingrédients ciblés</span>
          </div>
        </div>
        <div class="trust-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
          <div>
            <strong>Résultats visibles</strong>
            <span>Routine quotidienne</span>
          </div>
        </div>
        <div class="trust-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 12h18M12 3v18"/><circle cx="12" cy="12" r="9"/></svg>
          <div>
            <strong>Pour toute la famille</strong>
            <span>Beauté · Forme · Énergie</span>
          </div>
        </div>
      </div>
    </section>

    <section class="products" id="produits">
      <div class="container">
        <div class="section-head reveal">
          <p class="eyebrow">Collection</p>
          <h2 class="section-title">Nos <span class="text-gold">essentiels</span></h2>
          <p class="section-desc">Des formules pensées pour sublimer votre peau, soutenir votre énergie et accompagner chaque étape de la vie.</p>
        </div>

        <div class="filters reveal" id="filters" role="tablist" aria-label="Filtrer les produits">
          <button class="filter-btn is-active" data-filter="all">Tous</button>
          <button class="filter-btn" data-filter="femme">Femme</button>
          <button class="filter-btn" data-filter="beaute">Beauté</button>
          <button class="filter-btn" data-filter="homme">Homme</button>
          <button class="filter-btn" data-filter="energie">Énergie</button>
          <button class="filter-btn" data-filter="sante">Santé</button>
          <button class="filter-btn" data-filter="enfants">Enfants</button>
        </div>

        <div class="products__grid" id="productsGrid"></div>
        <p class="products__empty" id="productsEmpty" hidden>Aucun produit ne correspond à votre recherche.</p>
      </div>
    </section>

    <section class="featured" id="coup-de-coeur">
      <div class="container featured__grid">
        <div class="featured__visual reveal">
          <img src="img/02f12830-0345-4693-ae9d-32c823700184.jpeg" alt="Six Star Testosterone Booster" id="featuredImage" />
        </div>
        <div class="featured__content reveal">
          <p class="eyebrow">Nouveauté</p>
          <h2 class="section-title" id="featuredTitle">Six Star Testosterone Booster</h2>
          <p class="featured__text" id="featuredText">
            Force, énergie et vitalité. Une formule puissante à la rhodiola, bore, vitamine D3 et zinc — conçue pour les hommes actifs qui visent des résultats visibles.
          </p>
          <ul class="featured__list" id="featuredList">
            <li>Soutient la testostérone naturellement</li>
            <li>Développe force et masse musculaire</li>
            <li>Boost énergie, endurance et libido</li>
            <li>60 caplets — 2 par jour</li>
          </ul>
          <div class="featured__actions">
            <span class="price" id="featuredPrice">28 900 FCFA</span>
            <button class="btn btn--gold" id="featuredAdd" data-id="six-star-testosterone">Ajouter au panier</button>
          </div>
        </div>
      </div>
    </section>

    <section class="benefits" id="bienfaits">
      <div class="container">
        <div class="section-head reveal">
          <p class="eyebrow">Pourquoi Silhouette Vita</p>
          <h2 class="section-title">Une vitalité qui <span class="text-gold">se voit</span></h2>
          <p class="section-desc">Chaque produit est choisi pour accompagner votre routine avec élégance, efficacité et plaisir au quotidien.</p>
        </div>

        <div class="benefits__grid">
          <article class="benefit-card reveal">
            <div class="benefit-card__icon">
              <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M24 8c6 6 10 12 10 18a10 10 0 11-20 0c0-6 4-12 10-18z"/><path d="M24 26v10"/></svg>
            </div>
            <h3>Beauté intérieure</h3>
            <p>Collagène, glutathion et biotine pour une peau lumineuse, des cheveux forts et des ongles résistants.</p>
          </article>
          <article class="benefit-card reveal reveal-delay-1">
            <div class="benefit-card__icon">
              <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 30c4-8 8-14 12-18 4 4 8 10 12 18"/><path d="M10 34h28"/><circle cx="24" cy="20" r="3"/></svg>
            </div>
            <h3>Énergie naturelle</h3>
            <p>Des boosters à base de plantes et de nutriments essentiels pour soutenir votre rythme sans compromis.</p>
          </article>
          <article class="benefit-card reveal reveal-delay-2">
            <div class="benefit-card__icon">
              <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="24" cy="18" r="8"/><path d="M10 40c2-8 8-12 14-12s12 4 14 12"/></svg>
            </div>
            <h3>Confiance au quotidien</h3>
            <p>Des formules ciblées femme, homme et enfants pour se sentir bien dans son corps, à chaque âge.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="story story--featured" id="histoire">
      <div class="container">
        <div class="story__panel reveal">
          <div class="story__inner">
            <div class="story__content">
              <p class="eyebrow">Notre histoire</p>
              <h2 class="section-title"><span class="brand-script">By</span> Faebene Diop</h2>
              <p>
                Silhouette Vita naît d'une conviction simple : la vraie beauté et la vitalité commencent de l'intérieur.
                Nous sélectionnons des compléments d'exception — collagène, vitamines, formules naturelles — pour vous offrir une expérience premium, sensorielle et authentique.
              </p>
              <p>
                Chaque référence de notre vitrine a été choisie pour sa qualité, son goût et ses bienfaits visibles, afin d'accompagner votre éclat au quotidien.
              </p>
              <a href="#contact" class="btn btn--gold">Nous écrire</a>
            </div>
            <div class="story__stats">
              <div class="stat">
                <span class="stat__num" data-count="28">0</span>
                <span class="stat__label">Produits sélectionnés</span>
              </div>
              <div class="stat">
                <span class="stat__num" data-count="5">0</span>
                <span class="stat__label">Univers de bien-être</span>
              </div>
              <div class="stat">
                <span class="stat__num" data-count="100">0</span>
                <span class="stat__label">% Passion & soin</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="cta-banner">
      <div class="container cta-banner__inner reveal">
        <h2>Prêt à révéler votre vitalité ?</h2>
        <p>Explorez la collection et composez votre routine Silhouette Vita.</p>
        <a href="#produits" class="btn btn--gold">Voir les produits</a>
      </div>
    </section>

    <section class="contact" id="contact">
      <div class="container contact__grid">
        <div class="contact__info reveal">
          <p class="eyebrow">Contact</p>
          <h2 class="section-title">Parlons de votre vitalité</h2>
          <p>Une question sur un produit, une commande ou un conseil personnalisé ? Écrivez-nous, nous vous répondons avec attention.</p>
          <ul class="contact__list">
            <li>
              <strong>Marque</strong>
              <span>Silhouette Vita · By Faebene Diop</span>
            </li>
            <li>
              <strong>Email</strong>
              <a href="mailto:<?= htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8') ?></a>
            </li>
            <li>
              <strong>WhatsApp</strong>
              <a href="https://wa.me/19297258257" target="_blank" rel="noopener">+1 (929) 725-8257</a>
            </li>
          </ul>
        </div>
        <form class="contact__form reveal" id="contactForm">
          <div class="form-row">
            <label for="name">Nom</label>
            <input type="text" id="name" name="name" required placeholder="Votre nom" />
          </div>
          <div class="form-row">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required placeholder="vous@email.com" />
          </div>
          <div class="form-row">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="4" required placeholder="Votre message…"></textarea>
          </div>
          <button type="submit" class="btn btn--gold btn--full">Envoyer</button>
          <p class="form-success" id="formSuccess" hidden>Merci ! Votre message a bien été reçu.</p>
        </form>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container footer__grid">
      <div class="footer__brand">
        <img src="logo/native-vita.png?v=20261109" alt="Silhouette Vita" />
        <p>Compléments premium pour une beauté et une vitalité authentiques.</p>
      </div>
      <div>
        <h4>Navigation</h4>
        <a href="#accueil">Accueil</a>
        <a href="#produits">Produits</a>
        <a href="espace-client.php?view=track">Suivi commande</a>
        <a href="espace-client.php?view=orders">Mes commandes</a>
        <a href="#contact">Contact</a>
      </div>
      <div>
        <h4>Univers</h4>
        <a href="#produits" data-jump="beaute">Beauté</a>
        <a href="#produits" data-jump="energie">Énergie</a>
        <a href="#produits" data-jump="femme">Femme</a>
        <a href="#produits" data-jump="enfants">Enfants</a>
      </div>
    </div>
    <div class="footer__bottom">
      <div class="container">
        <p>© <span id="year"></span> Silhouette Vita by Faebene Diop. Tous droits réservés. · <a href="#" id="footerPrivacyLink" class="footer__privacy">Confidentialité</a></p>
      </div>
    </div>
  </footer>

  <!-- Product Modal -->
  <div class="modal" id="productModal" hidden>
    <div class="modal__backdrop" data-close-modal></div>
    <div class="modal__panel" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
      <button class="modal__close" data-close-modal aria-label="Fermer">&times;</button>
      <div class="modal__grid">
        <div class="modal__media">
          <img id="modalImage" src="" alt="" />
        </div>
        <div class="modal__body">
          <p class="eyebrow" id="modalCategory"></p>
          <h3 id="modalTitle"></h3>
          <p class="modal__price" id="modalPrice"></p>
          <p id="modalDesc"></p>
          <ul class="modal__benefits" id="modalBenefits"></ul>
          <div class="qty-row">
            <label for="modalQty">Quantité</label>
            <div class="qty">
              <button type="button" id="qtyMinus" aria-label="Diminuer">−</button>
              <input type="number" id="modalQty" value="1" min="1" max="20" />
              <button type="button" id="qtyPlus" aria-label="Augmenter">+</button>
            </div>
          </div>
          <button class="btn btn--gold btn--full" id="modalAdd">Ajouter au panier</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Cart Drawer -->
  <aside class="cart-drawer" id="cartDrawer" aria-hidden="true">
    <div class="cart-drawer__header">
      <h3>Votre panier</h3>
      <button class="modal__close" id="cartClose" aria-label="Fermer le panier">&times;</button>
    </div>
    <div class="cart-drawer__body" id="cartItems"></div>
    <div class="cart-drawer__footer">
      <div class="cart-total">
        <span>Total</span>
        <strong id="cartTotal">0 FCFA</strong>
      </div>
      <button class="btn btn--gold btn--full" id="checkoutBtn">Payer en ligne</button>
      <button class="btn btn--ghost btn--full" id="whatsappCheckout">Commander via WhatsApp</button>
      <button class="btn btn--ghost btn--full" id="clearCart">Vider le panier</button>
    </div>
  </aside>
  <div class="overlay" id="overlay" hidden></div>

  <div class="toast" id="toast" role="status" aria-live="polite"></div>

  <script src="js/dom-safe.js?v=20260908c"></script>
  <script src="js/products.js?v=20261012"></script>
  <script src="js/store.js?v=20260908c"></script>
  <script src="js/app.js?v=20260921e"></script>
  <script src="js/consent.js?v=20260908c"></script>
  <script src="js/chatbot.js?v=20260908c"></script>
</body>
</html>
