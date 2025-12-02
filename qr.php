<?php
$page_css = 'qr.css';
include 'includes/common.php';
include 'includes/header_member.php';
?>

<?php $userId = $_SESSION['member_id'] ?? 0; // ログインしてなければ 0 など
?>

<script>
    const userId = <?= json_encode($userId) ?>;
</script>

<h2>MEMBER CODE</h2>
<div class="qr">
    <div id="qrcode"></div>
</div>

<p><a href="dashboard.php">TOPページへ移動</a></p>


<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>

<!-- QRコード生成 -->

<script>
    const qrDiv = document.getElementById("qrcode");
    const url = `https://example.com/enter.php?uid=${userId}`;

    new QRCode(qrDiv, {
        text: url,
        width: 200,
        height: 200
    });
</script>

<?php include 'includes/footer.php'; ?>