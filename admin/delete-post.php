<?php
require_once '../includes/config.php';
if (!isAdmin()) redirect(SITE_URL . '/login.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        getDB()->prepare("DELETE FROM posts WHERE id = ?")->execute([$id]);
    }
}
redirect(SITE_URL . '/admin/posts.php');
