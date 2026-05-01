<?php
require_once 'includes/config.php';
$db = getDB();

$pageTitle = 'Home';
$pageDesc = SITE_TAGLINE;

$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * POSTS_PER_PAGE;

$featured = $db->query("
    SELECT p.*, u.full_name AS author_name, c.name AS category_name
    FROM posts p
    JOIN users u ON p.author_id = u.id
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.status = 'published'
    ORDER BY p.created_at DESC
    LIMIT 1
")->fetch();


$totalPosts = $db->query("SELECT COUNT(*) FROM posts WHERE status='published'")->fetchColumn();
$totalPages = ceil($totalPosts / POSTS_PER_PAGE);


$stmt = $db->prepare("
    SELECT p.*, u.full_name AS author_name, c.name AS category_name, c.slug AS category_slug
    FROM posts p
    JOIN users u ON p.author_id = u.id
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.status = 'published'
    ORDER BY p.created_at DESC
    LIMIT ? OFFSET ?
");
$stmt->execute([POSTS_PER_PAGE, $offset]);
$posts = $stmt->fetchAll();


$popular = $db->query("
    SELECT p.title, p.slug, u.full_name AS author_name, p.views, p.created_at
    FROM posts p JOIN users u ON p.author_id = u.id
    WHERE p.status = 'published'
    ORDER BY p.views DESC
    LIMIT 5
")->fetchAll();


$catCounts = $db->query("
    SELECT c.name, c.slug, COUNT(p.id) AS post_count
    FROM categories c
    LEFT JOIN posts p ON p.category_id = c.id AND p.status = 'published'
    GROUP BY c.id
    ORDER BY post_count DESC
")->fetchAll();

include 'includes/header.php';
?>


<?php if ($featured): ?>
<section class="hero-section">
    <div class="container hero-inner">
        <span class="hero-label">✦ Featured Story</span>
        <h1 class="hero-title">
            <a href="<?= SITE_URL ?>/post.php?slug=<?= $featured['slug'] ?>"><?= sanitize($featured['title']) ?></a>
        </h1>
        <p class="hero-excerpt"><?= truncate($featured['excerpt'] ?: $featured['content'], 160) ?></p>
        <div class="hero-meta" style="margin-bottom: 24px;">
            <span class="author"><?= sanitize($featured['author_name']) ?></span>
            <span class="sep">·</span>
            <span><?= timeAgo($featured['created_at']) ?></span>
            <?php if ($featured['category_name']): ?>
            <span class="sep">·</span>
            <span><?= sanitize($featured['category_name']) ?></span>
            <?php endif; ?>
        </div>
        <a href="<?= SITE_URL ?>/post.php?slug=<?= $featured['slug'] ?>" class="read-more-btn">
            Read Story <span class="arrow">→</span>
        </a>
    </div>
</section>
<?php endif; ?>

<div class="container">
    <div class="blog-layout">

        
        <div>
            <div class="posts-grid">
                <?php foreach ($posts as $post): ?>
                <article class="post-card">
                    <div class="post-card-image">
                        <?php if ($post['cover_image']): ?>
                            <img src="<?= sanitize($post['cover_image']) ?>" alt="<?= sanitize($post['title']) ?>">
                        <?php else: ?>
                            📝
                        <?php endif; ?>
                    </div>
                    <div class="post-card-body">
                        <?php if ($post['category_name']): ?>
                        <a href="<?= SITE_URL ?>/category.php?slug=<?= $post['category_slug'] ?>" class="post-category">
                            <?= sanitize($post['category_name']) ?>
                        </a>
                        <?php endif; ?>
                        <h2 class="post-card-title">
                            <a href="<?= SITE_URL ?>/post.php?slug=<?= $post['slug'] ?>"><?= sanitize($post['title']) ?></a>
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

            <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?>">‹</a>
                <?php endif; ?>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i == $page): ?>
                        <span class="current"><?= $i ?></span>
                    <?php else: ?>
                        <a href="?page=<?= $i ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?= $page + 1 ?>">›</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>

        
        <aside class="sidebar">
            <div class="sidebar-widget">
                <h3 class="sidebar-widget-title">Most Read</h3>
                <?php foreach ($popular as $i => $p): ?>
                <div class="sidebar-post">
                    <div class="sidebar-post-num"><?= str_pad($i+1, 2, '0', STR_PAD_LEFT) ?></div>
                    <div>
                        <a href="<?= SITE_URL ?>/post.php?slug=<?= $p['slug'] ?>" class="sidebar-post-title">
                            <?= sanitize($p['title']) ?>
                        </a>
                        <div class="sidebar-post-meta"><?= sanitize($p['author_name']) ?> · <?= $p['views'] ?> views</div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="sidebar-widget">
                <h3 class="sidebar-widget-title">Categories</h3>
                <ul class="category-list">
                    <?php foreach ($catCounts as $cat): ?>
                    <li>
                        <a href="<?= SITE_URL ?>/category.php?slug=<?= $cat['slug'] ?>"><?= sanitize($cat['name']) ?></a>
                        <span class="count"><?= $cat['post_count'] ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </aside>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
