<?php
require_once 'includes/config.php';
$db = getDB();

$slug = $_GET['slug'] ?? '';
if (!$slug) redirect(SITE_URL . '/index.php');

// Fetch category by slug
$catStmt = $db->prepare("SELECT id, name, slug, description FROM categories WHERE slug = ?");
$catStmt->execute([$slug]);
$cat = $catStmt->fetch();
if (!$cat) redirect(SITE_URL . '/index.php');

$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * POSTS_PER_PAGE;

// Count posts for THIS category only
$totalStmt = $db->prepare("SELECT COUNT(*) FROM posts WHERE category_id = ? AND status = 'published'");
$totalStmt->execute([$cat['id']]);
$totalPosts = (int)$totalStmt->fetchColumn();
$totalPages = ceil($totalPosts / POSTS_PER_PAGE);

// Fetch posts for THIS category only
$stmt = $db->prepare("
    SELECT 
        p.id, p.title, p.slug, p.excerpt, p.content, p.cover_image,
        p.views, p.created_at,
        u.full_name AS author_name,
        c.name AS category_name,
        c.slug AS category_slug
    FROM posts p
    JOIN users u ON p.author_id = u.id
    JOIN categories c ON p.category_id = c.id
    WHERE p.category_id = ? AND p.status = 'published'
    ORDER BY p.created_at DESC
    LIMIT ? OFFSET ?
");
$stmt->execute([$cat['id'], POSTS_PER_PAGE, $offset]);
$posts = $stmt->fetchAll();

$pageTitle = $cat['name'];
include 'includes/header.php';
?>

<div class="page-hero">
    <div class="container">
        <p style="font-size:13px;text-transform:uppercase;letter-spacing:.12em;color:var(--gold);margin-bottom:8px;">Category</p>
        <h1 class="page-hero-title"><?= sanitize($cat['name']) ?></h1>
        <?php if ($cat['description']): ?>
        <p class="page-hero-desc"><?= sanitize($cat['description']) ?></p>
        <?php endif; ?>
        <p style="font-size:13px;color:var(--text-muted);margin-top:12px;"><?= $totalPosts ?> article<?= $totalPosts !== 1 ? 's' : '' ?></p>
    </div>
</div>

<div class="container" style="padding-bottom:80px;">
    <?php if ($posts): ?>
    <div class="posts-grid">
        <?php foreach ($posts as $post): ?>
        <article class="post-card">
            <div class="post-card-image">
                <?php if ($post['cover_image']): ?>
                    <img src="<?= sanitize($post['cover_image']) ?>" alt="<?= sanitize($post['title']) ?>">
                <?php else: ?>📝<?php endif; ?>
            </div>
            <div class="post-card-body">
                <span class="post-category"><?= sanitize($post['category_name']) ?></span>
                <h2 class="post-card-title">
                    <a href="<?= SITE_URL ?>/post.php?slug=<?= urlencode($post['slug']) ?>">
                        <?= sanitize($post['title']) ?>
                    </a>
                </h2>
                <p class="post-card-excerpt">
                    <?= truncate($post['excerpt'] ?: $post['content'], 120) ?>
                </p>
                <div class="post-card-meta">
                    <span class="author"><?= sanitize($post['author_name']) ?></span>
                    <span><?= timeAgo($post['created_at']) ?></span>
                </div>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <p style="text-align:center;padding:60px;color:var(--text-muted);font-style:italic;">
        No posts in this category yet.
    </p>
    <?php endif; ?>

    <?php if ($totalPages > 1): ?>
    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="?slug=<?= urlencode($slug) ?>&page=<?= $page - 1 ?>">‹</a>
        <?php endif; ?>
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <?php if ($i == $page): ?>
                <span class="current"><?= $i ?></span>
            <?php else: ?>
                <a href="?slug=<?= urlencode($slug) ?>&page=<?= $i ?>"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>
        <?php if ($page < $totalPages): ?>
            <a href="?slug=<?= urlencode($slug) ?>&page=<?= $page + 1 ?>">›</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>