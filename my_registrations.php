<?php
require_once __DIR__.'/includes/bootstrap.php';require_login();
$stmt=$pdo->prepare("SELECT e.title,e.venue,e.event_date,r.registered_at,r.id AS registration_id FROM registrations r JOIN events e ON e.id=r.event_id WHERE r.user_id=? ORDER BY e.event_date DESC");$stmt->execute([current_user()['id']]);$rows=$stmt->fetchAll();
$pageTitle='My registrations';require __DIR__.'/includes/header.php';
?>
<div class="page-intro"><span class="eyebrow">YOUR CAMPUS CALENDAR</span><h1>My registrations</h1><p>Events you have signed up to attend.</p></div>
<?php if(!$rows): ?><div class="empty-state">You have not registered for any events yet. <a href="events.php">Explore upcoming events</a>.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Event</th><th>Date</th><th>Venue</th><th>Registered on</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= e($r['title']) ?></td><td><?= e(date('d M Y, H:i',strtotime($r['event_date']))) ?></td><td><?= e($r['venue']) ?></td><td><?= e(date('d M Y',strtotime($r['registered_at']))) ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
<?php require __DIR__.'/includes/footer.php'; ?>
