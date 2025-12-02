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
</head>

<body>
    <header class="header">
        <h1>Fitness-gym</h1>
        <button class="hamburger" aria-label="menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <!-- PCメニュー -->
        <ul class="header-menu pc-menu">
            <li><a href="login.php">ログイン</a></li>
            <li><a href="index.php#about">about</a></li>
            <li><a href="index.php#service">service</a></li>
            <li><a href="index.php#information">ご入会方法</a></li>
            <li><a href="index.php#sns">SNS</a></li>
        </ul>

        <!-- SP メニュー -->
        <ul class="sp-menu">
            <li><a href="login.php" class="sp-li">ログイン</a></li>
            <li><a href="index.php#about" class="sp-li">about</a></li>
            <li><a href="index.php#service" class="sp-li">service</a></li>
            <li><a href="index.php#information" class="sp-li">ご入会方法</a></li>
            <li><a href="index.php#sns" class="sp-li">SNS</a></li>
        </ul>
    </header>

    <main>