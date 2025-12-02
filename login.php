<?php
$page_css = 'login.css';
include 'includes/common.php';
include 'includes/header.php';
?>

<div>
    <h1>ログインページ</h1>
    <!-- 飛び先でエラーがあったときの表示 -->
    <?php if (!empty($_SESSION['error'])): ?>
        <p class="error"><?= h($_SESSION['error'], ENT_QUOTES); ?></p>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <form action="includes/auth.php" method="post">
        <p>
            <label for="name">名前：
                <input type="text" id="name" name="name" placeholder="例）山田　太郎" required>
            </label>
        </p>

        <p>
            <label for="email">メールアドレス：
                <input type="email" id="email" name="email" placeholder="例）example@email.com" required>
            </label>
        </p>

        <p>
            <label for="password">パスワード：
                <input type="password" id="password" name="password" required>
            </label>
        </p>

        <p><input type="submit" value="ログイン"></p>
        <p><a href="register.php">新規会員登録はこちら</a></p>
        <p><a href="logout.php">ゲストでサイト閲覧</a></p>


    </form>
</div>