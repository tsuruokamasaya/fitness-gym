<?php include 'includes/common.php'; ?>
<?php
$_SESSION = [];
session_destroy();
if (!empty($_SESSION['member'])) {
    header('Location:dashboard.php');
};
$page_css = 'index.css';
?>
<?php include 'includes/header.php'; ?>
<section id="about">
    <h2>ABOUT</h2>
    <p>本格的にトレーニングしたい方はもちろん、今までジムに通ったことがない方、</p>
    <p>家族みんなで通いたい方、どなたでも気軽にいつでも始められます。</p>

    <ul id="about_grid">
        <li>
            <figure>
                <img src="https://dummy.kobeya.com/?width=300&height=170&bg=cccccc&color=000000&text=%E3%82%B5%E3%83%B3%E3%83%97%E3%83%AB%E7%94%BB%E5%83%8F&_=1757992751403" alt="サンプル画像（300×170）">
                <figcaption>年中無休</figcaption>
            </figure>
        </li>

        <li>
            <figure>
                <img src="https://dummy.kobeya.com/?width=300&height=170&bg=cccccc&color=000000&text=%E3%82%B5%E3%83%B3%E3%83%97%E3%83%AB%E7%94%BB%E5%83%8F&_=1757992751403" alt="サンプル画像（300×170）">
                <figcaption>家族割</figcaption>
            </figure>
        </li>

        <li>
            <figure>
                <img src="https://dummy.kobeya.com/?width=300&height=170&bg=cccccc&color=000000&text=%E3%82%B5%E3%83%B3%E3%83%97%E3%83%AB%E7%94%BB%E5%83%8F&_=1757992751403" alt="サンプル画像（300×170）">
                <figcaption>こだわりマシン</figcaption>
            </figure>
        </li>

        <li>
            <figure>
                <img src="https://dummy.kobeya.com/?width=300&height=170&bg=cccccc&color=000000&text=%E3%82%B5%E3%83%B3%E3%83%97%E3%83%AB%E7%94%BB%E5%83%8F&_=1757992751403" alt="サンプル画像（300×170）">
                <figcaption>レディースエリア</figcaption>
            </figure>
        </li>

        <li>
            <figure>
                <img src="https://dummy.kobeya.com/?width=300&height=170&bg=cccccc&color=000000&text=%E3%82%B5%E3%83%B3%E3%83%97%E3%83%AB%E7%94%BB%E5%83%8F&_=1757992751403" alt="サンプル画像（300×170）">
                <figcaption>ビジター、体験あり</figcaption>
            </figure>
        </li>

        <li>
            <figure>
                <img src="https://dummy.kobeya.com/?width=300&height=170&bg=cccccc&color=000000&text=%E3%82%B5%E3%83%B3%E3%83%97%E3%83%AB%E7%94%BB%E5%83%8F&_=1757992751403" alt="サンプル画像（300×170）">
                <figcaption>ポイント制度</figcaption>
            </figure>
        </li>
    </ul>
</section>

<section id="service">
    <h2>SERVICE</h2>
    <p>広々とした施設内にフリーウエイト、筋トレマシン、有酸素マシンなど本格的マシンを豊富にラインナップ。</p>
    <p>フリースペースエリアでは、ストレッチ、体幹などを鍛えるトレーニングも。</p>

    <div id="gym_image">
        <img src="https://dummy.kobeya.com/?width=1000&height=450&bg=cccccc&color=000000&text=%E3%82%B5%E3%83%B3%E3%83%97%E3%83%AB%E7%94%BB%E5%83%8F&_=1757992751403" alt="サンプル画像（1000×450" alt="ジムの全体イメージ画像">
        <p class="button"><a href="member_signup.php">施設紹介を詳しく見る</a></p>
    </div>

    <h2>家族会員サービス</h2>

    <p>家族4人で使った場合、1名様分の月会費が745円（税込819円）※月会費が2,980円（税込3,278円）の場合ご入会1名につき、<br>家族3名まで無料でFitness-gymの会員登録ができるサービスです。</p>
    <p>ご本人はもちろん、ご登録いただいたご家族分の会員カードも発行されるので、離れて暮らすご家族でも、いつでも気軽にご利用いただけます。</p>

    <ul id="family_service">
        <li><img src="https://dummy.kobeya.com/?width=300&height=400&bg=cccccc&color=000000&text=%E3%82%B5%E3%83%B3%E3%83%97%E3%83%AB%E7%94%BB%E5%83%8F&_=1757992751403" alt="特典1（300×170）"></li>
        <li><img src="https://dummy.kobeya.com/?width=300&height=400&bg=cccccc&color=000000&text=%E3%82%B5%E3%83%B3%E3%83%97%E3%83%AB%E7%94%BB%E5%83%8F&_=1757992751403" alt="特典2（300×170）"></li>
        <li><img src="https://dummy.kobeya.com/?width=300&height=400&bg=cccccc&color=000000&text=%E3%82%B5%E3%83%B3%E3%83%97%E3%83%AB%E7%94%BB%E5%83%8F&_=1757992751403" alt="特典3（300×170）"></li>
        <li><img src="https://dummy.kobeya.com/?width=300&height=400&bg=cccccc&color=000000&text=%E3%82%B5%E3%83%B3%E3%83%97%E3%83%AB%E7%94%BB%E5%83%8F&_=1757992751403" alt="特44（300×170）"></li>
    </ul>
</section>
<section id="information">
    <h2>ご入会方法</h2>
    <h3>WEBまたはアプリからお手続き可能です</h3>
    <a href="register.php" id="a_button">入会手続きはこちら</a>

    <h2 id="sns">ソーシャルメディア公式アカウント</h2>
    <div id="information-flex">
        <figure>
            <img src="https://dummy.kobeya.com/?width=300&height=200&bg=cccccc&color=000000&text=%E3%82%B5%E3%83%B3%E3%83%97%E3%83%AB%E7%94%BB%E5%83%8F&_=1757992751403" alt="特典1（300×170）">
            <figcaption>記事1</figcaption>
        </figure>

        <figure>
            <img src="https://dummy.kobeya.com/?width=300&height=200&bg=cccccc&color=000000&text=%E3%82%B5%E3%83%B3%E3%83%97%E3%83%AB%E7%94%BB%E5%83%8F&_=1757992751403" alt="特典1（300×170）">
            <figcaption>記事1</figcaption>
        </figure>

        <figure>
            <img src="https://dummy.kobeya.com/?width=300&height=200&bg=cccccc&color=000000&text=%E3%82%B5%E3%83%B3%E3%83%97%E3%83%AB%E7%94%BB%E5%83%8F&_=1757992751403" alt="特典1（300×170）">
            <figcaption>記事1</figcaption>
        </figure>
    </div>
</section>
<?php include 'includes/footer.php'; ?>