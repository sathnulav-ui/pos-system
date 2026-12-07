<?php
session_start();
require_once __DIR__ . '/config/database.php';
$error = '';
$count = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$setup = $count === 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($setup && isset($_POST['create_admin'])) {
        if ($username === '' || strlen($password) < 8) $error = 'Enter a username and a password with at least 8 characters.';
        else {
            $stmt=$pdo->prepare("INSERT INTO users(username,password,role) VALUES(?,?,'admin')");
            $stmt->execute([$username,password_hash($password,PASSWORD_DEFAULT)]);
            $error='Admin account created. Please sign in.';
            $setup=false;
        }
    } else {
        $stmt=$pdo->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
        $stmt->execute([$username]); $user=$stmt->fetch();
        if ($user && password_verify($password,$user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']=$user['id']; $_SESSION['username']=$user['username']; $_SESSION['role']=$user['role'];
            header('Location: dashboard.php'); exit;
        }
        $error='Incorrect username or password.';
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Sign in | Vihan POS</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="login-page"><div class="login-card"><div class="login-logo">P</div><span class="eyebrow">SMART RETAIL MANAGEMENT</span><h1><?= $setup ? 'Create your admin' : 'Welcome back' ?></h1><p class="muted"><?= $setup ? 'Set up the first administrator account.' : 'Sign in to continue to your POS dashboard.' ?></p>
<?php if($error): ?><div class="alert"><?= htmlspecialchars($error,ENT_QUOTES,'UTF-8') ?></div><?php endif; ?>
<form method="post"><label>Username</label><input name="username" required autocomplete="username" placeholder="Enter username"><label>Password</label><input type="password" name="password" required minlength="<?= $setup ? 8 : 1 ?>" autocomplete="<?= $setup ? 'new-password' : 'current-password' ?>" placeholder="Enter password"><?php if($setup): ?><button class="btn primary full" name="create_admin" value="1">Create admin account</button><?php else: ?><button class="btn primary full">Sign in</button><?php endif; ?></form><small class="muted">Vihan POS · Secure access</small></div></body></html>