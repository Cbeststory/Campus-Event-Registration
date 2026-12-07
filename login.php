<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (is_logged_in()) redirect(is_admin() ? 'admin/dashboard.php' : 'events.php');
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $email=strtolower(trim($_POST['email'] ?? '')); $password=$_POST['password'] ?? '';
    $stmt=$pdo->prepare('SELECT id,name,email,password,role FROM users WHERE email=?'); $stmt->execute([$email]); $user=$stmt->fetch();
    if ($user && password_verify($password,$user['password'])) {
        session_regenerate_id(true); unset($user['password']); $_SESSION['user']=$user;
        flash('success','Welcome back, '.$user['name'].'.'); redirect($user['role']==='admin'?'admin/dashboard.php':'events.php');
    } else $error='The email address or password is incorrect.';
}
$pageTitle='Log in'; require __DIR__.'/includes/header.php';
?>
<div class="form-wrap"><div class="form-card"><span class="eyebrow">WELCOME BACK</span><h1>Log in</h1><p class="muted">Access your campus events account.</p>
<?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><?= csrf_field() ?><label>Email address<input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></label><label>Password<input type="password" name="password" required></label><button class="btn full">Log in</button></form><p class="form-foot">New here? <a href="register.php">Create an account</a></p></div></div>
<?php require __DIR__.'/includes/footer.php'; ?>
