</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="<?= SITE_URL ?>/index.php" class="footer-logo"><?= SITE_NAME ?></a>
                <p>A place for thoughtful writing, curated stories, and ideas worth sharing.</p>
            </div>
            <div class="footer-links">
                <h4>Navigate</h4>
                <ul>
                    <li><a href="<?= SITE_URL ?>/index.php">Home</a></li>
                    <li><a href="<?= SITE_URL ?>/about.php">About</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="<?= SITE_URL ?>/logout.php">Sign Out</a></li>
                    <?php else: ?>
                        <li><a href="<?= SITE_URL ?>/login.php">Sign In</a></li>
                        <li><a href="<?= SITE_URL ?>/register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="footer-links">
                <h4>Categories</h4>
                <ul>
                    <?php
                    $db = getDB();
                    $cats = $db->query("SELECT name, slug FROM categories LIMIT 5")->fetchAll();
                    foreach ($cats as $c):
                    ?>
                    <li><a href="<?= SITE_URL ?>/category.php?slug=<?= $c['slug'] ?>"><?= sanitize($c['name']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="footer-newsletter">
                <h4>Stay Updated</h4>
                <p>Get the latest stories delivered to your inbox.</p>
                <form class="newsletter-form" onsubmit="return false;">
                    <input type="email" placeholder="your@email.com">
                    <button type="submit">Subscribe</button>
                </form>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= SITE_NAME ?>. Made by Chrishna and Kunal Chaudhary.</p>
        </div>
    </div>
</footer>

<script src="<?= SITE_URL ?>/js/main.js"></script>
</body>
</html>
