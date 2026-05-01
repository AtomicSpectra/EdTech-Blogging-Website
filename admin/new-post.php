<?php
require_once '../includes/config.php';
if (!isAdmin()) redirect(SITE_URL . '/login.php');

$db = getDB();
$categories = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title      = sanitize($_POST['title'] ?? '');
    $content    = $_POST['content'] ?? '';  // Allow HTML in content
    $excerpt    = sanitize($_POST['excerpt'] ?? '');
    $catId      = (int)($_POST['category_id'] ?? 0) ?: null;
    $coverImg   = sanitize($_POST['cover_image'] ?? '');
    $status     = in_array($_POST['status'] ?? '', ['draft','published']) ? $_POST['status'] : 'draft';
    $slug       = slugify($title);

    if (!$title || !$content) {
        $error = 'Title and content are required.';
    } else {
        // Make slug unique
        $origSlug = $slug;
        $i = 1;
        while ($db->prepare("SELECT id FROM posts WHERE slug = ?")->execute([$slug]) &&
               $db->prepare("SELECT id FROM posts WHERE slug = ?")->execute([$slug]) &&
               $db->query("SELECT id FROM posts WHERE slug = '$slug'")->fetch()) {
            $slug = $origSlug . '-' . $i++;
        }
        $stmt = $db->prepare("INSERT INTO posts (title, slug, excerpt, content, cover_image, author_id, category_id, status) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->execute([$title, $slug, $excerpt, $content, $coverImg ?: null, $_SESSION['user_id'], $catId, $status]);
        $newId = $db->lastInsertId();
        redirect(SITE_URL . '/admin/edit-post.php?id=' . $newId . '&saved=1');
    }
}

$pageTitle = 'New Post';
include '../includes/header.php';
?>

<div class="admin-layout">
    <div class="admin-sidebar">
        <p class="admin-nav-title">Management</p>
        <nav class="admin-nav">
            <a href="<?= SITE_URL ?>/admin/">📊 Dashboard</a>
            <a href="<?= SITE_URL ?>/admin/posts.php">📝 Posts</a>
            <a href="<?= SITE_URL ?>/admin/new-post.php" class="active">✏️ New Post</a>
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
        <h1 class="admin-page-title">Write New Post</h1>

        <?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>

        <form method="post">
            <div style="display:grid;grid-template-columns:1fr 280px;gap:32px;">
                <div>
                    <div class="form-group">
                        <label>Post Title *</label>
                        <input type="text" name="title" required placeholder="Enter a compelling title..." style="font-size:20px;">
                    </div>
                    <div class="form-group">
                        <label>Excerpt (short summary)</label>
                        <textarea name="excerpt" style="min-height:80px;" placeholder="A brief summary shown in listings..."></textarea>
                    </div>
                    <div class="form-group">
                        <label>Content * (HTML supported)</label>
                        <textarea name="content" required class="editor-area" placeholder="Write your post content here. You can use HTML tags like &lt;h2&gt;, &lt;p&gt;, &lt;blockquote&gt;, &lt;ul&gt; etc."></textarea>
                    </div>
                </div>
                <div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id">
                            <option value="">— No Category —</option>
                            <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= sanitize($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Cover Image URL</label>
                        <input type="url" name="cover_image" placeholder="https://example.com/image.jpg">
                    </div>
                    <button type="submit" class="btn-submit" style="width:100%;">Publish Post</button>
                    <button type="submit" name="status" value="draft" class="btn-submit" style="width:100%;margin-top:8px;background:var(--text-muted);">Save Draft</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
