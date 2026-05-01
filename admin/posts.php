<?php
// posts.php
require_once '../includes/config.php';
if (!isAdmin()) redirect(SITE_URL . '/login.php');
$db = getDB();
$posts = $db->query("
    SELECT p.*, u.full_name AS author, c.name AS category_name
    FROM posts p
    JOIN users u ON p.author_id = u.id
    LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY p.created_at DESC
")->fetchAll();
$pageTitle = 'All Posts';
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
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
            <h1 class="admin-page-title" style="margin:0;">All Posts</h1>
            <a href="<?= SITE_URL ?>/admin/new-post.php" class="btn-action btn-new">+ New Post</a>
        </div>
        <table class="data-table">
            <thead><tr><th>Title</th><th>Author</th><th>Category</th><th>Status</th><th>Views</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($posts as $p): ?>
                <tr>
                    <td><strong><?= sanitize($p['title']) ?></strong></td>
                    <td><?= sanitize($p['author']) ?></td>
                    <td><?= sanitize($p['category_name'] ?? '—') ?></td>
                    <td><span class="badge badge-<?= $p['status'] ?>"><?= $p['status'] ?></span></td>
                    <td><?= number_format($p['views']) ?></td>
                    <td><?= date('M j, Y', strtotime($p['created_at'])) ?></td>
                    <td>
                        <a href="<?= SITE_URL ?>/admin/edit-post.php?id=<?= $p['id'] ?>" class="btn-action btn-edit">Edit</a>
                        <form method="post" action="<?= SITE_URL ?>/admin/delete-post.php" style="display:inline;" onsubmit="return confirm('Delete?')">
                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            <button type="submit" class="btn-action btn-delete">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
