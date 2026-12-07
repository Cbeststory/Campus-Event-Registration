<?php
// Run once in your browser after importing the database. Delete this file after creating the admin.
require_once __DIR__.'/includes/bootstrap.php';
$count=(int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
$message='';
if($_SERVER['REQUEST_METHOD']==='POST' && $count===0){
 $name=trim($_POST['name']??'');$email=strtolower(trim($_POST['email']??''));$password=$_POST['password']??'';
 if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<10)$message='Enter a name, valid email and password of at least 10 characters.';
 else{$s=$pdo->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,'admin')");$s->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);$message='Administrator created. Delete setup_admin.php now, then log in.';$count=1;}
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Initial administrator setup</title><link rel="stylesheet" href="assets/css/style.css"></head><body><main class="container"><div class="form-wrap"><div class="form-card"><h1>Initial administrator setup</h1><?php if($message): ?><div class="alert <?= $count?'success':'error' ?>"><?= e($message) ?></div><?php endif; ?><?php if($count===0): ?><p>Create the first administrator account. This page works only while no administrator exists.</p><form method="post"><?= csrf_field() ?><label>Full name<input name="name" required></label><label>Email<input type="email" name="email" required></label><label>Password (minimum 10 characters)<input type="password" name="password" minlength="10" required></label><button class="btn full">Create administrator</button></form><?php else: ?><p>An administrator account already exists. Remove this setup file from the project folder for security.</p><a class="btn" href="login.php">Go to login</a><?php endif; ?></div></div></main></body></html>
