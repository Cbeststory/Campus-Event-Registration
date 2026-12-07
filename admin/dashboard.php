<?php
require_once __DIR__.'/../includes/bootstrap.php';require_admin();
$totalEvents=(int)$pdo->query('SELECT COUNT(*) FROM events')->fetchColumn();$totalUsers=(int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();$totalRegs=(int)$pdo->query('SELECT COUNT(*) FROM registrations')->fetchColumn();
$events=$pdo->query("SELECT e.id,e.title,e.venue,e.event_date,e.capacity,COUNT(r.id) AS registered FROM events e LEFT JOIN registrations r ON r.event_id=e.id GROUP BY e.id ORDER BY e.event_date DESC")->fetchAll();
$pageTitle='Admin dashboard';require __DIR__.'/../includes/header.php';
?>
<div class="page-intro"><span class="eyebrow">CONTROL CENTRE</span><h1>Administrator dashboard</h1><p>Manage campus events and monitor student registrations.</p></div>
<div class="stats-grid"><div class="stat-card"><span>Total events</span><strong><?= $totalEvents ?></strong></div><div class="stat-card"><span>Students</span><strong><?= $totalUsers ?></strong></div><div class="stat-card"><span>Registrations</span><strong><?= $totalRegs ?></strong></div></div>
<div class="section-heading"><h2>Manage events</h2><a class="btn" href="event_form.php">+ Create event</a></div>
<?php if(!$events): ?><div class="empty-state">No events have been created. Create your first event.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Event</th><th>Date</th><th>Venue</th><th>Registrations</th><th>Actions</th></tr></thead><tbody><?php foreach($events as $ev): ?><tr><td><?= e($ev['title']) ?></td><td><?= e(date('d M Y',strtotime($ev['event_date']))) ?></td><td><?= e($ev['venue']) ?></td><td><?= (int)$ev['registered'] ?>/<?= (int)$ev['capacity'] ?></td><td class="actions"><a href="event_form.php?id=<?= (int)$ev['id'] ?>">Edit</a><a href="registrations.php?event_id=<?= (int)$ev['id'] ?>">Students</a><form method="post" action="delete_event.php" onsubmit="return confirm('Delete this event and its registrations?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$ev['id'] ?>"><button class="link-danger">Delete</button></form></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
<?php require __DIR__.'/../includes/footer.php'; ?>
