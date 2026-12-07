<?php
require_once __DIR__.'/../includes/bootstrap.php';require_admin();
$eventId=filter_input(INPUT_GET,'event_id',FILTER_VALIDATE_INT);
$s=$pdo->prepare("SELECT e.title,e.event_date,e.venue,u.name,u.email,u.index_number,r.registered_at FROM registrations r JOIN events e ON e.id=r.event_id JOIN users u ON u.id=r.user_id WHERE e.id=? ORDER BY r.registered_at DESC");$s->execute([$eventId ?: 0]);$rows=$s->fetchAll();
$pageTitle='Event registrations';require __DIR__.'/../includes/header.php';
?>
<div class="page-intro"><span class="eyebrow">PARTICIPANT LIST</span><h1>Registered students</h1><p><?= $rows?e($rows[0]['title']):'Registration details for the selected event.' ?></p></div>
<div class="table-wrap"><table><thead><tr><th>Student</th><th>Email</th><th>Index number</th><th>Registered</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= e($r['name']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['index_number'] ?: '—') ?></td><td><?= e(date('d M Y H:i',strtotime($r['registered_at']))) ?></td></tr><?php endforeach; ?><?php if(!$rows): ?><tr><td colspan="4">No registrations found for this event.</td></tr><?php endif; ?></tbody></table></div><p><a href="dashboard.php">← Back to dashboard</a></p>
<?php require __DIR__.'/../includes/footer.php'; ?>
