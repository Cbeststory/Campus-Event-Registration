<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Campus Event Registration System';
$events = $pdo->query("SELECT id, title, description, venue, event_date, capacity FROM events WHERE event_date >= NOW() ORDER BY event_date ASC LIMIT 6")->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div>
    <span class="eyebrow">CAMPUS LIFE • EVENTS • COMMUNITY</span>
    <h1>Discover what’s happening on campus.</h1>
    <p>Find events, reserve your place and stay connected with your campus community.</p>
    <a class="btn" href="events.php">Explore events</a>
  </div>
  <div class="hero-card"><div class="hero-icon">✦</div><h2>Make every moment count.</h2><p>One place to discover and register for campus activities.</p></div>
</section>
<div class="section-heading"><div><span class="eyebrow">WHAT'S NEXT</span><h2>Upcoming events</h2></div><a href="events.php">View all events →</a></div>
<?php if (!$events): ?><div class="empty-state">No upcoming events have been published yet. Please check again soon.</div><?php else: ?>
<div class="event-grid">
<?php foreach ($events as $event): ?>
  <article class="event-card">
    <div class="event-date"><strong><?= e(date('d', strtotime($event['event_date']))) ?></strong><span><?= e(date('M', strtotime($event['event_date']))) ?></span></div>
    <div class="event-content"><h3><?= e($event['title']) ?></h3><p><?= e(mb_strimwidth($event['description'] ?? '', 0, 115, '…')) ?></p><div class="meta">📍 <?= e($event['venue']) ?></div><div class="meta">🕒 <?= e(date('D, d M Y • H:i', strtotime($event['event_date']))) ?></div><a class="text-link" href="event.php?id=<?= (int)$event['id'] ?>">View event →</a></div>
  </article>
<?php endforeach; ?>
</div><?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
