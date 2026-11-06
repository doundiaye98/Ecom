<?php
declare(strict_types=1);
require __DIR__ . '/_init.php';
require_once dirname(__DIR__) . '/includes/ProductRepository.php';

admin_require_login();

$categories = [
    'femme' => 'Femme',
    'beaute' => 'Beauté',
    'homme' => 'Homme',
    'energie' => 'Énergie',
    'enfants' => 'Enfants',
];

$images = [];
$imgDir = dirname(__DIR__) . '/img';
if (is_dir($imgDir)) {
    foreach (scandir($imgDir) ?: [] as $file) {
        if (preg_match('/\.(jpe?g|png|webp|gif)$/i', $file)) {
            $images[] = 'img/' . $file;
        }
    }
    sort($images);
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_verify_csrf_post();
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'save') {
            $cat = trim($_POST['category'] ?? 'beaute');
            $label = trim($_POST['category_label'] ?? '');
            if ($label === '' && isset($categories[$cat])) {
                $label = $categories[$cat];
            }
            $id = trim($_POST['id'] ?? '');
            if ($id === '') {
                $id = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', trim($_POST['name'] ?? 'produit')) ?? 'produit', '-'));
            }
            ProductRepository::upsert([
                'id' => $id,
                'name' => trim($_POST['name'] ?? ''),
                'category' => $cat,
                'categoryLabel' => $label !== '' ? $label : ucfirst($cat),
                'price' => (int) ($_POST['price'] ?? 0),
                'badge' => trim($_POST['badge'] ?? '') ?: null,
                'image' => trim($_POST['image'] ?? ''),
                'short' => trim($_POST['short'] ?? ''),
                'desc' => trim($_POST['desc'] ?? ''),
                'benefits' => array_values(array_filter(array_map('trim', explode("\n", (string) ($_POST['benefits'] ?? ''))))),
                'stock' => (int) ($_POST['stock'] ?? 100),
                'isActive' => isset($_POST['is_active']) ? 1 : 0,
                'sortOrder' => (int) ($_POST['sort_order'] ?? 0),
            ]);
            $message = 'Produit enregistré.';
            header('Location: products.php?edit=' . urlencode($id) . '&saved=1');
            exit;
        }
        if ($action === 'delete') {
            ProductRepository::delete(trim($_POST['id'] ?? ''));
            $message = 'Produit désactivé.';
        }
        if ($action === 'activate') {
            $id = trim($_POST['id'] ?? '');
            $stmt = Database::pdo()->prepare('UPDATE products SET is_active = 1 WHERE id = ?');
            $stmt->execute([$id]);
            $message = 'Produit réactivé.';
        }
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

if (!empty($_GET['saved'])) {
    $message = 'Produit enregistré.';
}

$products = ProductRepository::listAll();
$editId = trim($_GET['edit'] ?? '');
$edit = $editId ? ProductRepository::findById($editId, false) : null;

ob_start();
?>
<h1 class="section-title">Produits</h1>
<?php if ($message): ?><p class="admin-flash"><?= htmlspecialchars($message) ?></p><?php endif; ?>
<?php if ($error): ?><p class="admin-flash is-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>

<div class="track-card" style="margin-bottom:1.5rem">
  <h2><?= $edit ? 'Modifier : ' . htmlspecialchars($edit['name']) : 'Ajouter un produit' ?></h2>
  <form method="post" class="form-grid">
    <?= Csrf::field() ?>
    <input type="hidden" name="action" value="save" />
    <div class="form-row">
      <label>ID (slug)</label>
      <input name="id" value="<?= htmlspecialchars($edit['id'] ?? '') ?>" <?= $edit ? 'readonly' : '' ?> placeholder="ex: raising-hips" />
    </div>
    <div class="form-row">
      <label>Nom</label>
      <input name="name" required value="<?= htmlspecialchars($edit['name'] ?? '') ?>" />
    </div>
    <div class="form-row">
      <label>Catégorie</label>
      <select name="category" required>
        <?php foreach ($categories as $key => $label): ?>
          <option value="<?= htmlspecialchars($key) ?>" <?= ($edit['category'] ?? 'beaute') === $key ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-row">
      <label>Label catégorie (optionnel)</label>
      <input name="category_label" value="<?= htmlspecialchars($edit['categoryLabel'] ?? '') ?>" placeholder="auto si vide" />
    </div>
    <div class="form-row">
      <label>Prix (FCFA)</label>
      <input name="price" type="number" min="0" step="100" required value="<?= (int)($edit['price'] ?? 0) ?>" />
    </div>
    <div class="form-row">
      <label>Stock</label>
      <input name="stock" type="number" min="0" value="<?= (int)($edit['stock'] ?? 100) ?>" />
    </div>
    <div class="form-row">
      <label>Badge</label>
      <input name="badge" value="<?= htmlspecialchars($edit['badge'] ?? '') ?>" placeholder="Nouveau, Best-seller…" />
    </div>
    <div class="form-row">
      <label>Ordre d’affichage</label>
      <input name="sort_order" type="number" value="<?= (int)($edit['sortOrder'] ?? $edit['sort_order'] ?? 0) ?>" />
    </div>
    <div class="form-row form-row--full">
      <label>Image — choisir un fichier existant</label>
      <select name="image_pick" onchange="if(this.value){this.form.image.value=this.value}">
        <option value="">— Sélectionner —</option>
        <?php foreach ($images as $img): ?>
          <option value="<?= htmlspecialchars($img) ?>" <?= ($edit['image'] ?? '') === $img ? 'selected' : '' ?>><?= htmlspecialchars($img) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-row form-row--full">
      <label>Chemin image</label>
      <input name="image" required value="<?= htmlspecialchars($edit['image'] ?? 'img/') ?>" />
    </div>
    <div class="form-row form-row--full">
      <label>Résumé court</label>
      <input name="short" value="<?= htmlspecialchars($edit['short'] ?? '') ?>" />
    </div>
    <div class="form-row form-row--full">
      <label>Description</label>
      <textarea name="desc" rows="3"><?= htmlspecialchars($edit['desc'] ?? '') ?></textarea>
    </div>
    <div class="form-row form-row--full">
      <label>Bienfaits (1 par ligne)</label>
      <textarea name="benefits" rows="4"><?= htmlspecialchars(implode("\n", $edit['benefits'] ?? [])) ?></textarea>
    </div>
    <div class="form-row form-row--full">
      <label><input type="checkbox" name="is_active" <?= ($edit['isActive'] ?? true) ? 'checked' : '' ?> /> Produit actif (visible sur la boutique)</label>
    </div>
    <div class="form-row form-row--full form-actions">
      <button class="btn btn--gold" type="submit">Enregistrer</button>
      <?php if ($edit): ?>
        <a class="btn btn--ghost" href="products.php">Nouveau produit</a>
      <?php endif; ?>
    </div>
  </form>
</div>

<table class="admin-table">
  <thead>
    <tr>
      <th>Produit</th>
      <th>Catégorie</th>
      <th>Prix</th>
      <th>Stock</th>
      <th>Statut</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($products as $product): ?>
      <tr>
        <td>
          <strong><?= htmlspecialchars($product['name']) ?></strong><br>
          <small><?= htmlspecialchars($product['id']) ?></small>
        </td>
        <td><?= htmlspecialchars($product['categoryLabel']) ?></td>
        <td><?= number_format((int)$product['price'], 0, ',', ' ') ?> FCFA</td>
        <td><?= (int)$product['stock'] ?></td>
        <td><?= !empty($product['isActive']) ? 'Actif' : 'Inactif' ?></td>
        <td>
          <div class="admin-actions-inline">
            <a class="btn btn--ghost btn--sm" href="products.php?edit=<?= urlencode($product['id']) ?>">Modifier</a>
            <?php if (!empty($product['isActive'])): ?>
              <form method="post" onsubmit="return confirm('Désactiver ce produit ?');">
                <?= Csrf::field() ?>
                <input type="hidden" name="action" value="delete" />
                <input type="hidden" name="id" value="<?= htmlspecialchars($product['id']) ?>" />
                <button class="btn btn--danger btn--sm" type="submit">Désactiver</button>
              </form>
            <?php else: ?>
              <form method="post">
                <?= Csrf::field() ?>
                <input type="hidden" name="action" value="activate" />
                <input type="hidden" name="id" value="<?= htmlspecialchars($product['id']) ?>" />
                <button class="btn btn--gold btn--sm" type="submit">Réactiver</button>
              </form>
            <?php endif; ?>
          </div>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php
admin_layout('Produits', ob_get_clean(), 'products');
