<?php
require_once '../includes/config.php';
if (!isAdmin()) redirect(SITE_URL . '/login.php');

$db = getDB();

$stats = [
    'posts'    => $db->query("SELECT COUNT(*) FROM posts WHERE status='published'")->fetchColumn(),
    'drafts'   => $db->query("SELECT COUNT(*) FROM posts WHERE status='draft'")->fetchColumn(),
    'comments' => $db->query("SELECT COUNT(*) FROM comments WHERE status='pending'")->fetchColumn(),
    'users'    => $db->query("SELECT COUNT(*) FROM users")->fetchColumn(),
];

$recentPosts = $db->query("
    SELECT p.id, p.title, p.status, p.views, p.created_at, u.full_name AS author
    FROM posts p JOIN users u ON p.author_id = u.id
    ORDER BY p.created_at DESC LIMIT 10
")->fetchAll();

$pageTitle = 'Admin Dashboard';
include '../includes/header.php';
?>

<div class="admin-layout">
    <div class="admin-sidebar">
        <p class="admin-nav-title">Management</p>
        <nav class="admin-nav">
            <a href="<?= SITE_URL ?>/admin/" class="active">📊 Dashboard</a>
            <a href="<?= SITE_URL ?>/admin/posts.php">📝 Posts</a>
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
        <h1 class="admin-page-title">Dashboard</h1>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?= $stats['posts'] ?></div>
                <div class="stat-label">Published Posts</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $stats['drafts'] ?></div>
                <div class="stat-label">Drafts</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $stats['comments'] ?></div>
                <div class="stat-label">Pending Comments</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $stats['users'] ?></div>
                <div class="stat-label">Users</div>
            </div>
        </div>

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h2 style="font-family:var(--font-display);font-size:22px;color:var(--ink);">Recent Posts</h2>
            <a href="<?= SITE_URL ?>/admin/new-post.php" class="btn-action btn-new">+ New Post</a>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Status</th>
                    <th>Views</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentPosts as $p): ?>
                <tr>
                    <td><strong><?= sanitize($p['title']) ?></strong></td>
                    <td><?= sanitize($p['author']) ?></td>
                    <td><span class="badge badge-<?= $p['status'] ?>"><?= $p['status'] ?></span></td>
                    <td><?= number_format($p['views']) ?></td>
                    <td><?= date('M j, Y', strtotime($p['created_at'])) ?></td>
                    <td>
                        <a href="<?= SITE_URL ?>/admin/edit-post.php?id=<?= $p['id'] ?>" class="btn-action btn-edit">Edit</a>
                        <form method="post" action="<?= SITE_URL ?>/admin/delete-post.php" style="display:inline;" onsubmit="return confirm('Delete this post?')">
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
