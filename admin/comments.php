<?php
require_once '../includes/config.php';
if (!isAdmin()) redirect(SITE_URL . '/login.php');
$db = getDB();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cid    = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($cid && in_array($action, ['approved', 'spam'])) {
        $db->prepare("UPDATE comments SET status = ? WHERE id = ?")->execute([$action, $cid]);
    } elseif ($cid && $action === 'delete') {
        $db->prepare("DELETE FROM comments WHERE id = ?")->execute([$cid]);
    }
    redirect(SITE_URL . '/admin/comments.php');
}

$status = $_GET['status'] ?? 'pending';
$allowed = ['pending', 'approved', 'spam'];
if (!in_array($status, $allowed)) $status = 'pending';

$comments = $db->prepare("
    SELECT c.*, p.title AS post_title, p.slug AS post_slug
    FROM comments c JOIN posts p ON c.post_id = p.id
    WHERE c.status = ?
    ORDER BY c.created_at DESC
");
$comments->execute([$status]);
$comments = $comments->fetchAll();

$pageTitle = 'Comments';
include '../includes/header.php';
?>
<div class="admin-layout">
    <div class="admin-sidebar">
        <p class="admin-nav-title">Management</p>
        <nav class="admin-nav">
            <a href="<?= SITE_URL ?>/admin/">📊 Dashboard</a>
            <a href="<?= SITE_URL ?>/admin/posts.php">📝 Posts</a>
            <a href="<?= SITE_URL ?>/admin/new-post.php">✏️ New Post</a>
            <a href="<?= SITE_URL ?>/admin/comments.php" class="active">💬 Comments</a>
            <a href="<?= SITE_URL ?>/admin/categories.php">📁 Categories</a>
        </nav>
        <p class="admin-nav-title" style="margin-top:24px;">Account</p>
        <nav class="admin-nav">
            <a href="<?= SITE_URL ?>/index.php">🏠 View Site</a>
            <a href="<?= SITE_URL ?>/logout.php">🚪 Sign Out</a>
        </nav>
    </div>
    <div class="admin-content">
        <h1 class="admin-page-title">Comments</h1>
        <div style="display:flex;gap:12px;margin-bottom:24px;">
            <?php foreach (['pending','approved','spam'] as $s): ?>
            <a href="?status=<?= $s ?>" style="padding:8px 18px;font-size:13px;text-transform:capitalize;background:<?= $s===$status?'var(--ink)':'var(--cream)' ?>;color:<?= $s===$status?'var(--cream)':'var(--text-muted)' ?>;border:1px solid var(--divider);"><?= $s ?></a>
            <?php endforeach; ?>
        </div>
        <?php if ($comments): ?>
        <table class="data-table">
            <thead><tr><th>Author</th><th>Comment</th><th>Post</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($comments as $c): ?>
                <tr>
                    <td><strong><?= sanitize($c['name']) ?></strong><br><small><?= sanitize($c['email']) ?></small></td>
                    <td style="max-width:320px;"><?= sanitize(truncate($c['content'], 120)) ?></td>
                    <td><a href="<?= SITE_URL ?>/post.php?slug=<?= $c['post_slug'] ?>" style="color:var(--gold);"><?= sanitize(truncate($c['post_title'], 40)) ?></a></td>
                    <td><?= timeAgo($c['created_at']) ?></td>
                    <td>
                        <?php if ($c['status'] !== 'approved'): ?>
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <input type="hidden" name="action" value="approved">
                            <button type="submit" class="btn-action btn-edit">Approve</button>
                        </form>
                        <?php endif; ?>
                        <?php if ($c['status'] !== 'spam'): ?>
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <input type="hidden" name="action" value="spam">
                            <button type="submit" class="btn-action" style="background:#fdf0f0;color:var(--text-muted);">Spam</button>
                        </form>
                        <?php endif; ?>
                        <form method="post" style="display:inline;" onsubmit="return confirm('Delete?')">
                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <input type="hidden" name="action" value="delete">
                            <button type="submit" class="btn-action btn-delete">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p style="color:var(--text-muted);font-style:italic;padding:32px 0;">No <?= $status ?> comments.</p>
        <?php endif; ?>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
