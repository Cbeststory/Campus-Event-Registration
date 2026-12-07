<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (is_logged_in()) redirect('events.php');
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? ''); $email = strtolower(trim($_POST['email'] ?? ''));
    $index = trim($_POST['index_number'] ?? ''); $password = $_POST['password'] ?? '';
    if ($name === '' || strlen($name) > 120) $errors[] = 'Enter your full name (maximum 120 characters).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (strlen($password) < 8) $errors[] = 'Password must contain at least 8 characters.';
    if (!$errors) {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = ?'); $check->execute([$email]);
        if ($check->fetch()) $errors[] = 'An account with this email already exists.';
        else {
            $stmt = $pdo->prepare("INSERT INTO users (name,email,index_number,password,role) VALUES (?,?,?,?, 'student')");
            $stmt->execute([$name,$email,$index ?: null,password_hash($password, PASSWORD_DEFAULT)]);
            session_regenerate_id(true);
            $_SESSION['user'] = ['id'=>(int)$pdo->lastInsertId(),'name'=>$name,'email'=>$email,'role'=>'student'];
            flash('success','Your account has been created successfully.'); redirect('events.php');
        }
    }
}
$pageTitle='Create account'; require __DIR__ . '/includes/header.php';
?>
<div class="form-wrap"><div class="form-card"><span class="eyebrow">JOIN THE COMMUNITY</span><h1>Create your account</h1><p class="muted">Register to discover and book campus events.</p>
<?php foreach($errors as $error): ?><div class="alert error"><?= e($error) ?></div><?php endforeach; ?>
<form method="post"><?= csrf_field() ?>
<label>Full name<input name="name" required maxlength="120" value="<?= e($_POST['name'] ?? '') ?>"></label>
<label>Email address<input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></label>
<label>Index number <span class="muted">(optional)</span><input name="index_number" value="<?= e($_POST['index_number'] ?? '') ?>"></label>
<label>Password<input type="password" name="password" minlength="8" required autocomplete="new-password"></label>
<button class="btn full" type="submit">Create account</button></form><p class="form-foot">Already registered? <a href="login.php">Log in</a></p></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
