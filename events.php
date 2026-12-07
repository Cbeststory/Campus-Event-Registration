<?php
require_once __DIR__.'/includes/bootstrap.php';
$q=trim($_GET['q'] ?? '');
$sql="SELECT e.*, (SELECT COUNT(*) FROM registrations r WHERE r.event_id=e.id) AS registered FROM events e WHERE e.event_date >= NOW()";
$params=[];
if($q!==''){ $sql.=" AND (e.title LIKE ? OR e.description LIKE ? OR e.venue LIKE ?)"; $like='%'.$q.'%'; $params=[$like,$like,$like]; }
$sql.=" ORDER BY e.event_date ASC";
$stmt=$pdo->prepare($sql); $stmt->execute($params); $events=$stmt->fetchAll();
$pageTitle='Upcoming events'; require __DIR__.'/includes/header.php';
?>
<div class="page-intro"><span class="eyebrow">EXPLORE CAMPUS</span><h1>Upcoming events</h1><p>Find an event that interests you and reserve your place.</p></div>
<form class="search-bar" method="get"><input name="q" placeholder="Search by event, description or venue..." value="<?= e($q) ?>"><button class="btn">Search</button></form>
<?php if(!$events): ?><div class="empty-state">No upcoming events found. Try another search or check back later.</div><?php else: ?><div class="event-grid">
<?php foreach($events as $event): $remaining=max(0,(int)$event['capacity']-(int)$event['registered']); ?>
<article class="event-card"><div class="event-date"><strong><?= e(date('d',strtotime($event['event_date']))) ?></strong><span><?= e(date('M',strtotime($event['event_date']))) ?></span></div><div class="event-content"><h3><?= e($event['title']) ?></h3><p><?= e(mb_strimwidth($event['description'] ?? '',0,130,'…')) ?></p><div class="meta">📍 <?= e($event['venue']) ?></div><div class="meta">🕒 <?= e(date('D, d M Y • H:i',strtotime($event['event_date']))) ?></div><div class="meta"><?= $remaining ?> places remaining</div><a class="text-link" href="event.php?id=<?= (int)$event['id'] ?>">View details →</a></div></article>
<?php endforeach; ?></div><?php endif; ?>
<?php require __DIR__.'/includes/footer.php'; ?>
