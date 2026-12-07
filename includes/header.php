<?php
$pageTitle = $pageTitle ?? APP_NAME;
$flashes = $_SESSION['flash'] ?? [];
unset($_SESSION['flash']);
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title><link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/style.css"></head><body>
<header class="site-header"><a class="brand" href="<?= e(BASE_URL) ?>/index.php"><span class="brand-mark">CE</span><span>Campus<span class="brand-light">Events</span></span></a>
<button class="nav-toggle" aria-label="Toggle navigation" aria-expanded="false">☰</button><nav class="nav">
<a href="<?= e(BASE_URL) ?>/events.php">Events</a>
<?php if (is_logged_in()): ?>
<a href="<?= e(BASE_URL) ?>/my_registrations.php">My registrations</a>
<?php if (is_admin()): ?><a href="<?= e(BASE_URL) ?>/admin/dashboard.php">Admin</a><?php endif; ?>
<span class="nav-user">Hi, <?= e(current_user()['name']) ?></span><a class="nav-button" href="<?= e(BASE_URL) ?>/logout.php">Log out</a>
<?php else: ?><a href="<?= e(BASE_URL) ?>/login.php">Log in</a><a class="nav-button" href="<?= e(BASE_URL) ?>/register.php">Create account</a><?php endif; ?>
</nav></header><main class="container">
<?php foreach ($flashes as $f): ?><div class="alert <?= e($f['type']) ?>"><?= e($f['message']) ?></div><?php endforeach; ?>
