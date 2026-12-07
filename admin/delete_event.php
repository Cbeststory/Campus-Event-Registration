<?php
require_once __DIR__.'/../includes/bootstrap.php';require_admin();
if($_SERVER['REQUEST_METHOD']!=='POST')redirect('admin/dashboard.php');
$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);$s=$pdo->prepare('DELETE FROM events WHERE id=?');$s->execute([$id ?: 0]);flash('success','Event and its registrations deleted.');redirect('admin/dashboard.php');
