<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

$cek = $koneksi->query("SELECT id FROM users WHERE role = 'admin' LIMIT 1");
if ($cek->num_rows === 0) {
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $koneksi->prepare("INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, 'admin')");
    $nama = 'Administrator';
    $username = 'admin';
    $stmt->bind_param('sss', $nama, $username, $hash);
    $stmt->execute();
    $stmt->close();
}

if (isset($_SESSION['user_id'])) {
    header('Location: ' . ($_SESSION['role'] === 'admin' ? '/admin/admin_dashboard.php' : '/user/user_home.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $koneksi->prepare("SELECT id, nama, username, password, role FROM users WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header('Location: ' . ($user['role'] === 'admin' ? '/admin/admin_dashboard.php' : '/user/user_home.php'));
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
    }
}

$page_title = 'Login';
include __DIR__ . '/../templates/header.php';
?>

<h1>Login</h1>

<?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="/auth/login.php" class="form-box">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" required autofocus>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>

    <button type="submit">Login</button>
</form>

<?php include __DIR__ . '/../templates/footer.php'; ?>
