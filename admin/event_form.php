<?php
require_once __DIR__.'/../includes/bootstrap.php';require_admin();
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);$event=['title'=>'','description'=>'','venue'=>'','event_date'=>'','capacity'=>50];
if($id){$s=$pdo->prepare('SELECT * FROM events WHERE id=?');$s->execute([$id]);$found=$s->fetch();if(!$found){flash('error','Event not found.');redirect('admin/dashboard.php');}$event=$found;$event['event_date']=date('Y-m-d\TH:i',strtotime($event['event_date']));}
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 $title=trim($_POST['title']??'');$description=trim($_POST['description']??'');$venue=trim($_POST['venue']??'');$date=trim($_POST['event_date']??'');$capacity=filter_var($_POST['capacity']??null,FILTER_VALIDATE_INT);
 if($title===''||strlen($title)>180)$errors[]='Enter an event title (maximum 180 characters).';
 if($venue==='')$errors[]='Enter the event venue.';
 $dt=DateTime::createFromFormat('Y-m-d\TH:i',$date);
 if(!$dt)$errors[]='Enter a valid event date and time.';
 if(!$capacity||$capacity<1)$errors[]='Capacity must be at least 1.';
 if(!$errors){
  if($id){$s=$pdo->prepare('UPDATE events SET title=?,description=?,venue=?,event_date=?,capacity=? WHERE id=?');$s->execute([$title,$description,$venue,$dt->format('Y-m-d H:i:s'),$capacity,$id]);}
  else{$s=$pdo->prepare('INSERT INTO events (title,description,venue,event_date,capacity,created_by) VALUES (?,?,?,?,?,?)');$s->execute([$title,$description,$venue,$dt->format('Y-m-d H:i:s'),$capacity,current_user()['id']]);}
  flash('success','Event saved successfully.');redirect('admin/dashboard.php');
 }
 $event=compact('title','description','venue','capacity');$event['event_date']=$date;
}
$pageTitle=$id?'Edit event':'Create event';require __DIR__.'/../includes/header.php';
?>
<div class="form-wrap wide"><div class="form-card"><span class="eyebrow">EVENT MANAGEMENT</span><h1><?= $id?'Edit event':'Create a new event' ?></h1><?php foreach($errors as $err): ?><div class="alert error"><?= e($err) ?></div><?php endforeach; ?>
<form method="post"><?= csrf_field() ?><label>Event title<input name="title" maxlength="180" required value="<?= e($event['title']) ?>"></label><label>Description<textarea name="description" rows="5"><?= e($event['description']) ?></textarea></label><label>Venue<input name="venue" required value="<?= e($event['venue']) ?>"></label><label>Date and time<input type="datetime-local" name="event_date" required value="<?= e($event['event_date']) ?>"></label><label>Maximum participants<input type="number" min="1" name="capacity" required value="<?= e($event['capacity']) ?>"></label><div class="form-actions"><button class="btn">Save event</button><a class="btn btn-outline" href="dashboard.php">Cancel</a></div></form></div></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
