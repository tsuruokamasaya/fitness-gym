<?php include 'common.php';

$name = h(trim($_POST['name'] ?? ''));
$email = h(trim($_POST['email'] ?? ''));
$password = h(trim($_POST['password'] ?? ''));

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password_hash'])) {
    $_SESSION['name'] = $user['name']; // ユーザー名を各ページで共有できるようにセッションに入れる
    $_SESSION['user_id'] = $user['id']; //この時点で、ログインできたユーザーには$_sessionの値が追加され、識別に使える
    header('Location: ../dashboard.php');
    exit;
} else {
    $_SESSION['error'] = "ユーザー名またはパスワードが違います。";
    header("Location:../login.php");
    exit;
};
