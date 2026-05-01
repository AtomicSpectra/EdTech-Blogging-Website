<?php
require_once '../includes/config.php';
if (!isAdmin()) redirect(SITE_URL . '/login.php');

$db = getDB();
$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect(SITE_URL . '/admin/');

$post = $db->prepare("SELECT * FROM posts WHERE id = ?");
$post->execute([$id]);
$post = $post->fetch();
if (!$post) redirect(SITE_URL . '/admin/');

$categories = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();

$error = '';
$success = isset($_GET['saved']) ? 'Post saved successfully!' : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = sanitize($_POST['title'] ?? '');
    $content  = $_POST['content'] ?? '';
    $excerpt  = sanitize($_POST['excerpt'] ?? '');
    $catId    = (int)($_POST['category_id'] ?? 0) ?: null;
    $coverImg = sanitize($_POST['cover_image'] ?? '');
    $status   = in_array($_POST['status'] ?? '', ['draft','published']) ? $_POST['status'] : 'draft';

    if (!$title || !$content) {
        $error = 'Title and content are required.';
    } else {
        $stmt = $db->prepare("UPDATE posts SET title=?, excerpt=?, content=?, cover_image=?, category_id=?, status=?, updated_at=NOW() WHERE id=?");
        $stmt->execute([$title, $excerpt, $content, $coverImg ?: null, $catId, $status, $id]);
        $success = 'Post updated successfully!';
        $post = array_merge($post, compact('title','content','excerpt','status'));
        $post['category_id'] = $catId;
        $post['cover_image'] = $coverImg;
    }
}

$pageTitle = 'Edit Post';
include '../includes/header.php';
?>

<div class="admin-layout">
    <div class="admin-sidebar">
        <p class="admin-nav-title">Management</p>
        <nav class="admin-nav">
            <a href="<?= SITE_URL ?>/admin/">📊 Dashboard</a>
            <a href="<?= SITE_URL ?>/admin/posts.php" class="active">📝 Posts</a>
            <a href="<?= SITE_URL ?>/admin/new-post.php">✏️ New Post</a>
            <a href="<?= SITE_URL ?>/admin/comments.php">💬 Comments</a>
            <a href="<?= SITE_URL ?>/admin/categories.php">📁 Categories</a>
        </nav>
        <p class="admin-nav-title" style="margin-top:24px;">Account</p>
        <nav class="admin-nav">
            <a href="<?= SITE_URL ?>/index.php">🏠 View Site</a>
            <a href="<?= SITE_URL ?>/logout.php">🚪 Sign Out</a>
        </nav>
    </div>

    <div class="admin-content">
        <h1 class="admin-page-title">Edit Post</h1>

        <?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

        <p style="margin-bottom:24px;font-size:13px;">
            <a href="<?= SITE_URL ?>/post.php?slug=<?= $post['slug'] ?>" target="_blank" style="color:var(--gold);">View post →</a>
        </p>

        <form method="post">
            <div style="display:grid;grid-template-columns:1fr 280px;gap:32px;">
                <div>
                    <div class="form-group">
                        <label>Post Title *</label>
                        <input type="text" name="title" required value="<?= sanitize($post['title']) ?>" style="font-size:20px;">
                    </div>
                    <div class="form-group">
                        <label>Excerpt</label>
                        <textarea name="excerpt" style="min-height:80px;"><?= sanitize($post['excerpt']) ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Content * (HTML supported)</label>
                        <textarea name="content" required class="editor-area"><?= htmlspecialchars($post['content']) ?></textarea>
                    </div>
                </div>
                <div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="draft" <?= $post['status']==='draft'?'selected':'' ?>>Draft</option>
                            <option value="published" <?= $post['status']==='published'?'selected':'' ?>>Published</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id">
                            <option value="">— No Category —</option>
                            <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $post['category_id']==$c['id']?'selected':'' ?>><?= sanitize($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Cover Image URL</label>
                        <input type="url" name="cover_image" value="<?= sanitize($post['cover_image'] ?? '') ?>">
                    </div>
                    <button type="submit" class="btn-submit" style="width:100%;">Update Post</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
