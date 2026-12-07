<?php
require_once __DIR__.'/includes/bootstrap.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
$stmt=$pdo->prepare("SELECT e.*,u.name AS organizer,(SELECT COUNT(*) FROM registrations r WHERE r.event_id=e.id) AS registered FROM events e JOIN users u ON u.id=e.created_by WHERE e.id=?");
$stmt->execute([$id ?: 0]); $event=$stmt->fetch();
if(!$event){http_response_code(404);$pageTitle='Event not found';require __DIR__.'/includes/header.php';echo '<div class="empty-state">Event not found. <a href="events.php">Browse events</a></div>';require __DIR__.'/includes/footer.php';exit;}
$remaining=max(0,(int)$event['capacity']-(int)$event['registered']); $already=false;
if(is_logged_in()){ $check=$pdo->prepare('SELECT id FROM registrations WHERE event_id=? AND user_id=?');$check->execute([$id,current_user()['id']]);$already=(bool)$check->fetch(); }
$pageTitle=$event['title'];require __DIR__.'/includes/header.php';
?>
<div class="detail-layout"><section class="detail-main"><span class="eyebrow">CAMPUS EVENT</span><h1><?= e($event['title']) ?></h1><p class="lead"><?= nl2br(e($event['description'])) ?></p><div class="detail-info"><div><span>DATE & TIME</span><strong><?= e(date('l, d F Y • H:i',strtotime($event['event_date']))) ?></strong></div><div><span>VENUE</span><strong><?= e($event['venue']) ?></strong></div><div><span>ORGANIZER</span><strong><?= e($event['organizer']) ?></strong></div><div><span>CAPACITY</span><strong><?= (int)$event['registered'] ?> / <?= (int)$event['capacity'] ?> registered</strong></div></div></section>
<aside class="booking-card"><h2>Attend this event</h2><p><?= $remaining ?> places remaining</p>
<?php if($already): ?><div class="alert success">You are already registered for this event.</div><a class="btn full" href="my_registrations.php">View my registrations</a>
<?php elseif($remaining<1): ?><div class="alert error">This event is fully booked.</div>
<?php elseif(!is_logged_in()): ?><p>Log in or create an account to register.</p><a class="btn full" href="login.php">Log in to register</a>
<?php else: ?><form method="post" action="register_event.php"><?= csrf_field() ?><input type="hidden" name="event_id" value="<?= (int)$event['id'] ?>"><button class="btn full">Register for event</button></form><?php endif; ?>
</aside></div>
<?php require __DIR__.'/includes/footer.php'; ?>
