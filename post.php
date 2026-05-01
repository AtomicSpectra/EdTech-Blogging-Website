<?php
require_once 'includes/config.php';
$db = getDB();

$slug = $_GET['slug'] ?? '';
if (!$slug) { redirect(SITE_URL . '/index.php'); }

// Fetch post
$stmt = $db->prepare("
    SELECT p.*, u.full_name AS author_name, u.bio AS author_bio, c.name AS category_name, c.slug AS category_slug
    FROM posts p
    JOIN users u ON p.author_id = u.id
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.slug = ? AND p.status = 'published'
");
$stmt->execute([$slug]);
$post = $stmt->fetch();

if (!$post) {
    http_response_code(404);
    die('<p style="text-align:center;padding:60px;">Post not found. <a href="' . SITE_URL . '/index.php">← Back home</a></p>');
}

// Increment views
$db->prepare("UPDATE posts SET views = views + 1 WHERE id = ?")->execute([$post['id']]);

// Fetch approved comments
$comments = $db->prepare("SELECT * FROM comments WHERE post_id = ? AND status = 'approved' ORDER BY created_at ASC");
$comments->execute([$post['id']]);
$comments = $comments->fetchAll();

// Handle comment submission
$commentMsg = '';
$commentError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment_submit'])) {
    $cName    = sanitize($_POST['name'] ?? '');
    $cEmail   = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $cContent = trim($_POST['content'] ?? '');

    if (!$cName || !$cEmail || !$cContent) {
        $commentError = 'Please fill in all required fields.';
    } elseif (strlen($cContent) < 5) {
        $commentError = 'Comment is too short.';
    } else {
        $userId = $_SESSION['user_id'] ?? null;
        $status = isAdmin() ? 'approved' : 'pending';
        $stmt2 = $db->prepare("INSERT INTO comments (post_id, user_id, name, email, content, status) VALUES (?,?,?,?,?,?)");
        $stmt2->execute([$post['id'], $userId, $cName, $cEmail, $cContent, $status]);
        $commentMsg = isAdmin() ? 'Comment posted!' : 'Your comment is pending approval. Thank you!';
    }
}

// Related posts
$related = $db->prepare("
    SELECT title, slug, created_at FROM posts
    WHERE category_id = ? AND id != ? AND status='published'
    ORDER BY RAND() LIMIT 3
");
$related->execute([$post['category_id'], $post['id']]);
$related = $related->fetchAll();

$pageTitle = $post['title'];
$pageDesc = truncate($post['excerpt'] ?: $post['content'], 160);
include 'includes/header.php';
?>

<!-- POST HEADER -->
<div class="post-header">
    <div class="container">
        <?php if ($post['category_name']): ?>
        <a href="<?= SITE_URL ?>/category.php?slug=<?= $post['category_slug'] ?>" class="post-category">
            ✦ <?= sanitize($post['category_name']) ?>
        </a>
        <?php endif; ?>
        <h1 class="post-title-large"><?= sanitize($post['title']) ?></h1>
        <div class="post-byline">
            <span>By <strong class="author"><?= sanitize($post['author_name']) ?></strong></span>
            <span>·</span>
            <span><?= date('F j, Y', strtotime($post['created_at'])) ?></span>
            <span>·</span>
            <span><?= $post['views'] ?> views</span>
            <span>·</span>
            <span><?= count($comments) ?> comments</span>
        </div>
    </div>
</div>

<!-- COVER IMAGE -->
<div class="post-cover-image">
    <?php if ($post['cover_image']): ?>
        <img src="<?= sanitize($post['cover_image']) ?>" alt="<?= sanitize($post['title']) ?>">
    <?php else: ?>
        📖
    <?php endif; ?>
</div>

<div class="container">
    <div class="post-body-layout">

        <!-- POST CONTENT -->
        <div>
            <div class="post-content">
                <?= $post['content'] ?>
            </div>

            <!-- AUTHOR BIO -->
            <div style="background:var(--parchment-dark);border:1px solid var(--divider);padding:28px;margin-top:48px;display:flex;gap:20px;align-items:flex-start;">
                <div style="width:60px;height:60px;background:var(--ink);border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:var(--font-display);font-size:24px;color:var(--gold);flex-shrink:0;">
                    <?= strtoupper(substr($post['author_name'], 0, 1)) ?>
                </div>
                <div>
                    <strong style="font-family:var(--font-display);font-size:18px;"><?= sanitize($post['author_name']) ?></strong>
                    <p style="margin-top:8px;font-size:14px;color:var(--text-muted);"><?= sanitize($post['author_bio'] ?: 'Writer at ' . SITE_NAME) ?></p>
                </div>
            </div>

            <!-- RELATED POSTS -->
            <?php if ($related): ?>
            <div style="margin-top:48px;">
                <h3 style="font-family:var(--font-display);font-size:24px;color:var(--ink);margin-bottom:20px;border-bottom:2px solid var(--ink);padding-bottom:12px;">Related Stories</h3>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;">
                    <?php foreach ($related as $r): ?>
                    <a href="<?= SITE_URL ?>/post.php?slug=<?= $r['slug'] ?>" style="display:block;background:var(--cream);border:1px solid var(--divider);padding:20px;transition:all .2s;">
                        <div style="font-family:var(--font-display);font-size:16px;color:var(--ink);margin-bottom:8px;"><?= sanitize($r['title']) ?></div>
                        <div style="font-size:12px;color:var(--text-muted);"><?= timeAgo($r['created_at']) ?></div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- COMMENTS -->
            <div class="comments-section">
                <h2 class="comments-title">Comments (<?= count($comments) ?>)</h2>

                <?php if ($comments): ?>
                    <?php foreach ($comments as $c): ?>
                    <div class="comment">
                        <div class="comment-avatar"><?= strtoupper(substr($c['name'], 0, 1)) ?></div>
                        <div>
                            <div class="comment-meta">
                                <strong><?= sanitize($c['name']) ?></strong> ·
                                <?= timeAgo($c['created_at']) ?>
                            </div>
                            <div class="comment-body"><?= nl2br(sanitize($c['content'])) ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color:var(--text-muted);font-style:italic;">No comments yet. Be the first to share your thoughts!</p>
                <?php endif; ?>

                <!-- COMMENT FORM -->
                <div class="comment-form">
                    <h3>Leave a Comment</h3>
                    <?php if ($commentMsg): ?><div class="alert alert-success"><?= sanitize($commentMsg) ?></div><?php endif; ?>
                    <?php if ($commentError): ?><div class="alert alert-error"><?= sanitize($commentError) ?></div><?php endif; ?>

                    <form method="post">
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Your Name *</label>
                                <input type="text" name="name" required
                                    value="<?= isLoggedIn() ? sanitize(getCurrentUser()['full_name'] ?? '') : '' ?>">
                            </div>
                            <div class="form-group">
                                <label>Email Address *</label>
                                <input type="email" name="email" required
                                    value="<?= isLoggedIn() ? sanitize(getCurrentUser()['email'] ?? '') : '' ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Comment *</label>
                            <textarea name="content" required></textarea>
                        </div>
                        <button type="submit" name="comment_submit" class="btn-submit">Post Comment</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- POST SIDEBAR -->
        <aside class="sidebar">
            <div class="sidebar-widget">
                <h3 class="sidebar-widget-title">Share This</h3>
                <div style="display:flex;gap:10px;flex-direction:column;">
                    <?php $shareUrl = urlencode(SITE_URL . '/post.php?slug=' . $post['slug']); ?>
                    <a href="https://twitter.com/intent/tweet?url=<?= $shareUrl ?>&text=<?= urlencode($post['title']) ?>"
                       target="_blank" style="background:#1da1f2;color:white;padding:10px 16px;text-align:center;font-size:13px;border-radius:2px;">
                        Share on Twitter
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $shareUrl ?>"
                       target="_blank" style="background:#1877f2;color:white;padding:10px 16px;text-align:center;font-size:13px;border-radius:2px;">
                        Share on Facebook
                    </a>
                </div>
            </div>
        </aside>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
