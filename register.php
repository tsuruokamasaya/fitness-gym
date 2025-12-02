<?php
$page_css = 'register.css';
include 'includes/common.php';
include 'includes/header.php';
?>


<div class="register">
    <h1>新規会員登録</h1>

    <!-- 飛び先のエラー表示 -->
    <?php if (!empty($_SESSION['error'])): ?>
        <p class="error"><?= htmlspecialchars($_SESSION['error'], ENT_QUOTES); ?></p>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <a href="login.php">すでに会員登録済みの方はこちら</a>
    <form action="register_done.php" method="post">
        <p>
            <label for="name">氏名：
                <input type="text" id="name" name="name" placeholder="例）山田太郎" required>
            </label>
        </p>

        <p>
            <label for="email">メールアドレス：
                <input type="email" id="email" name="email" placeholder="例）example@email.com" required>
            </label>
        </p>

        <p>
            <label for="password">パスワード（半角英数記号のみ使用可能です）：
                <input type="password" id="password" name="password" required>
            </label>
        </p>

        <p><input type="submit" value="送信"></p>
    </form>
</div>

<?php include 'includes/footer.php'; ?>