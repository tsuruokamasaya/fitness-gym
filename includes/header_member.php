<?php

if (empty($_SESSION['name'])) {
    $_SESSION['error'] = 'ログイン情報がリセットされています。再度ログインし直してください。';
    header('Location: login.php');
    exit;
};
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitness-gym</title>
    <link rel="stylesheet" href="css/style.css">
    <?php
    // ページ固有のCSSがあれば読み込む
    if (isset($page_css)) {
        echo '<link rel="stylesheet" href="css/' . $page_css . '">';
    }
    ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=M+PLUS+Rounded+1c&display=swap" rel="stylesheet">
    <script src="./js/script.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
</head>

<body>
    <header class="header">
        <h1>Fitness-gym</h1>
        <button class="hamburger" aria-label="menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <ul class="header-menu pc-menu">
            <li>ようこそ、<?= h($_SESSION['name']) ?>さん</li>
            <li>会員番号<?= h($_SESSION['user_id']) ?></li>
            <li><a href="index.php">ログアウト</a></li>
            <li><a href="dashboard.php">ホーム</a></li>
            <li><a href="record.php">レコード</a></li>
            <li><a href="qr.php">QRコード</a></li>
        </ul>

        <ul class="sp-menu">
            <li>ようこそ、<?= h($_SESSION['name']) ?>さん</li>
            <li>会員番号<?= h($_SESSION['user_id']) ?></li>
            <li><a href="index.php">ログアウト</a></li>
            <li><a href="dashboard.php">ホーム</a></li>
            <li><a href="record.php">レコード</a></li>
            <li><a href="qr.php">QRコード</a></li>
        </ul>
    </header>

    <main>