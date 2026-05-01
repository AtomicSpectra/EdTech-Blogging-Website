
<?php
require_once '../includes/config.php';
if (!isAdmin()) redirect(SITE_URL . '/login.php');
$db = getDB();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_category'])) {
        $name = sanitize($_POST['name'] ?? '');
        $desc = sanitize($_POST['description'] ?? '');
        $slug = slugify($name);
        if (!$name) { 
            $error = 'Category name is required.'; 
        } else {
            // Make slug unique
            $origSlug = $slug;
            $i = 1;
            $checkSlug = $db->prepare("SELECT id FROM categories WHERE slug = ?");
            $checkSlug->execute([$slug]);
            while ($checkSlug->fetch()) {
                $slug = $origSlug . '-' . $i++;
                $checkSlug->execute([$slug]);
            }
            $checkName = $db->prepare("SELECT id FROM categories WHERE name = ?");
            $checkName->execute([$name]);
            if ($checkName->fetch()) {
                $error = 'A category with this name already exists.';
            } else {
                $db->prepare("INSERT INTO categories (name, slug, description) VALUES (?,?,?)")->execute([$name, $slug, $desc]);
                $success = 'Category "' . $name . '" added successfully!';
            }
        }
    } elseif (isset($_POST['delete_cat'])) {
        $db->prepare("DELETE FROM categories WHERE id = ?")->execute([(int)$_POST['cat_id']]);
        $success = 'Category deleted.';
    }
}

$cats = $db->query("
    SELECT c.id, c.name, c.slug, c.description, c.created_at, COUNT(p.id) AS post_count
    FROM categories c
    LEFT JOIN posts p ON p.category_id = c.id
    GROUP BY c.id, c.name, c.slug, c.description, c.created_at
    ORDER BY c.name
")->fetchAll();

$pageTitle = 'Categories';
include '../includes/header.php';
?>
<div class="admin-layout">
    <div class="admin-sidebar">
        <p class="admin-nav-title">Management</p>
        <nav class="admin-nav">
            <a href="<?= SITE_URL ?>/admin/">📊 Dashboard</a>
            <a href="<?= SITE_URL ?>/admin/posts.php">📝 Posts</a>
            <a href="<?= SITE_URL ?>/admin/new-post.php">✏️ New Post</a>
            <a href="<?= SITE_URL ?>/admin/comments.php">💬 Comments</a>
            <a href="<?= SITE_URL ?>/admin/categories.php" class="active">📁 Categories</a>
        </nav>
        <p class="admin-nav-title" style="margin-top:24px;">Account</p>
        <nav class="admin-nav">
            <a href="<?= SITE_URL ?>/index.php">🏠 View Site</a>
            <a href="<?= SITE_URL ?>/logout.php">🚪 Sign Out</a>
        </nav>
    </div>
    <div class="admin-content">
        <h1 class="admin-page-title">Categories</h1>
        <?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:40px;">
            <div>
                <h2 style="font-family:var(--font-display);font-size:20px;margin-bottom:20px;">Add Category</h2>
                <form method="post">
                    <div class="form-group">
                        <label>Category Name *</label>
                        <input type="text" name="name" required placeholder="e.g. Science">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" style="min-height:80px;" placeholder="Optional description..."></textarea>
                    </div>
                    <button type="submit" name="add_category" class="btn-submit">Add Category</button>
                </form>
            </div>
            <div>
                <h2 style="font-family:var(--font-display);font-size:20px;margin-bottom:20px;">Existing Categories</h2>
                <?php if ($cats): ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Posts</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cats as $c): ?>
                        <tr>
                            <td><strong><?= sanitize($c['name']) ?></strong></td>
                            <td><small style="color:var(--text-muted);"><?= sanitize($c['slug']) ?></small></td>
                            <td><?= (int)$c['post_count'] ?></td>
                            <td>
                                <form method="post" onsubmit="return confirm('Delete this category? Posts in this category will become uncategorised.')">
                                    <input type="hidden" name="cat_id" value="<?= (int)$c['id'] ?>">
                                    <button type="submit" name="delete_cat" class="btn-action btn-delete">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <p style="color:var(--text-muted);font-style:italic;">No categories yet. Add one on the left.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>