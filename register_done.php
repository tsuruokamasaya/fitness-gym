<?php include 'includes/common.php'; ?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>新規登録</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

$hashed = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare("INSERT INTO users(name, email, password_hash) VALUES (?,?,?)");
    $stmt->execute([$name, $email, $hashed]);
    echo '<div class="success">登録完了！<a href="login.php">ログインする</a></div>';
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        $_SESSION['error'] = "このメールアドレスは既に登録されています。";
        header("Location:register.php");
        exit;
    } else {
        echo "<div class='error'>エラー：" . $e->getMessage() . "</div>";
    }
}
?>

</body>
</html>
