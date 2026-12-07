<?php
require_once __DIR__.'/includes/bootstrap.php'; require_login();
if($_SERVER['REQUEST_METHOD']!=='POST') redirect('events.php');
$eventId=filter_input(INPUT_POST,'event_id',FILTER_VALIDATE_INT);
try {
    $pdo->beginTransaction();
    $stmt=$pdo->prepare('SELECT * FROM events WHERE id=? AND event_date>=NOW() FOR UPDATE');$stmt->execute([$eventId ?: 0]);$event=$stmt->fetch();
    if(!$event) throw new RuntimeException('This event is unavailable or has already started.');
    $count=$pdo->prepare('SELECT COUNT(*) FROM registrations WHERE event_id=?');$count->execute([$eventId]);$registered=(int)$count->fetchColumn();
    if($registered >= (int)$event['capacity']) throw new RuntimeException('Sorry, this event is fully booked.');
    $insert=$pdo->prepare('INSERT INTO registrations (event_id,user_id) VALUES (?,?)');$insert->execute([$eventId,current_user()['id']]);
    $pdo->commit();
    $sent=send_registration_email(current_user()['email'],current_user()['name'],$event['title'],date('d M Y, H:i',strtotime($event['event_date'])),$event['venue']);
    flash('success',$sent?'Registration successful. A confirmation email has been sent.':'Registration successful. Email notification is not configured or could not be sent.');
} catch(PDOException $ex) {
    if($pdo->inTransaction())$pdo->rollBack();
    flash('error',$ex->getCode()==='23000'?'You are already registered for this event.':'Registration could not be completed. Please try again.');
} catch(Throwable $ex) {
    if($pdo->inTransaction())$pdo->rollBack(); flash('error',$ex->getMessage());
}
redirect('event.php?id='.(int)$eventId);
