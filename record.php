<?php
$page_css = 'record.css';
include 'includes/common.php';
$saved = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $training_name = ($_POST['training_name'] === 'custom')
        ? trim($_POST['new_training'])
        : trim($_POST['training_name']);
    $weight = $_POST['weight'] ?? null;
    $reps = $_POST['reps'] ?? null;
    $sets = $_POST['sets'] ?? null;
    $memo = $_POST['memo'] ?? null;

    // ログイン済みのユーザーIDを取得（例）
    $user_id = $_SESSION['user_id'];
    echo $_SESSION['user_id'];

    $stmt = $pdo->prepare("
        INSERT INTO training_records (user_id, training_name, weight, reps, sets, memo)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$user_id, $training_name, $weight, $reps, $sets, $memo]);

    $saved = true; // 保存完了フラグ
}

// 今日の年月日（例: 2025-11-18）
$today = date('Y-m-d');

// 今日の記録を古い順に取得
$stmt2 = $pdo->prepare("
    SELECT training_name, weight, reps, sets, memo, created_at
    FROM training_records
    WHERE user_id = ?
      AND DATE(created_at) = ?
    ORDER BY created_at ASC
");
$stmt2->execute([$_SESSION['user_id'], $today]);
$today_records = $stmt2->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header_member.php';
?>

<?php if (!empty($saved)): ?>
    <p class="record_alert">記録を保存しました！</p>
<?php endif; ?>

<?php if (!empty($today_records)): ?>
    <div class="today_list">

        <h3 class="accordion_title">
            📅 本日の記録（<?= htmlspecialchars($today) ?>）
            <span class="arrow">▼</span>
        </h3>

        <div class="accordion_content">
            <div class="today_flex">
                <?php foreach ($today_records as $rec): ?>
                    <div class="record_card">
                        <div class="card_left">
                            <p class="menu_name"><?= htmlspecialchars($rec['training_name']) ?></p>
                            <p><?= htmlspecialchars($rec['weight']) ?>kg × <?= htmlspecialchars($rec['reps']) ?>回 × <?= htmlspecialchars($rec['sets']) ?>セット</p>

                            <?php if (!empty($rec['memo'])): ?>
                                <p class="memo"><?= nl2br(htmlspecialchars($rec['memo'])) ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="card_right">
                            <p class="time"><?= htmlspecialchars($rec['created_at']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
<?php endif; ?>




<div class="training_log_container">
    <section class="training_log">
        <label for="legs">脚のメニューを選択:</label>
        <select id="legs" name="legs" class="menu-select">
            <option value="">-- 選択してください --</option>
            <option value="squat">スクワット</option>
            <option value="leg_press">レッグプレス</option>
            <option value="leg_ext">レッグエクステンション</option>
            <option value="leg_curl">レッグカール</option>
            <option value="calf_raise">カーフレイズ</option>
            <option value="custom">脚新メニュー</option>
        </select>
    </section>

    <section class="training_log">
        <label for="chest">胸のメニューを選択:</label>
        <select id="chest" name="chest" class="menu-select">
            <option value="">-- 選択してください --</option>
            <option value="bench">ベンチプレス</option>
            <option value="incline_bench">インクラインベンチプレス</option>
            <option value="dumbbell_press">ダンベルプレス</option>
            <option value="dumbbell_fly">ダンベルフライ</option>
            <option value="chest_fly">チェストフライ</option>
            <option value="push_up">腕立て伏せ</option>
            <option value="custom">胸新メニュー</option>
        </select>
    </section>

    <section class="training_log">
        <label for="back">背中のメニューを選択:</label>
        <select id="back" name="back" class="menu-select">
            <option value="">-- 選択してください --</option>
            <option value="pull_up">懸垂</option>
            <option value="lat_pull">ラットプルダウン</option>
            <option value="row">ベントオーバーロー</option>
            <option value="low_row">ローロー</option>
            <option value="deadlift">デッドリフト</option>
            <option value="custom">背中新メニュー</option>
        </select>
    </section>

    <section class="training_log">
        <label for="biceps">上腕二頭筋のメニューを選択:</label>
        <select id="biceps" name="biceps" class="menu-select">
            <option value="">-- 選択してください --</option>
            <option value="db_curl">ダンベルカール</option>
            <option value="barbell_curl">バーベルカール</option>
            <option value="hammer_curl">ハンマーカール</option>
            <option value="custom">上腕二頭筋新メニュー</option>
        </select>
    </section>

    <section class="training_log">
        <label for="triceps">上腕三頭筋のメニューを選択:</label>
        <select id="triceps" name="triceps" class="menu-select">
            <option value="">-- 選択してください --</option>
            <option value="triceps_push">トライセプスプッシュダウン</option>
            <option value="triceps_ex">トライセプスエクステンション</option>
            <option value="db_triceps">ダンベルトライセプス</option>
            <option value="bench_dip">ベンチディップ</option>
            <option value="custom">上腕三頭筋新メニュー</option>
        </select>
    </section>

    <section class="training_log">
        <label for="shoulder">肩のメニューを選択:</label>
        <select id="shoulder" name="shoulder" class="menu-select">
            <option value="">-- 選択してください --</option>
            <option value="shoulder_press">ショルダープレス</option>
            <option value="lat_raise">ラテラルレイズ</option>
            <option value="front_raise">フロントレイズ</option>
            <option value="rear_raise">リアレイズ</option>
            <option value="custom">肩新メニュー</option>
        </select>
    </section>

    <section class="training_log">
        <label for="abs">腹筋のメニューを選択:</label>
        <select id="abs" name="abs" class="menu-select">
            <option value="">-- 選択してください --</option>
            <option value="crunch">クランチ</option>
            <option value="leg_raise">レッグレイズ</option>
            <option value="plank">プランク</option>
            <option value="russian_twist">ロシアンツイスト</option>
            <option value="custom">腹筋新メニュー</option>
        </select>
    </section>
</div>

<hr>

<!-- ▼ 選択したらここにフォームが表示される -->
<div id="input_area" style="display:none; margin-top:20px;">
    <h3 id="menu_title"></h3>

    <form method="post" class="form">
        <input type="text" id="new_training" name="new_training" placeholder="新しいメニュー名" style="display:none;">

        <input type="hidden" name="training_name" id="training_name">

        <label>重量(kg):</label>
        <input type="number" step="0.5" name="weight" required>

        <label>回数(reps):</label>
        <input type="number" name="reps" required>

        <label>セット数(sets):</label>
        <input type="number" name="sets" required>

        <label>メモ:</label>
        <textarea name="memo"></textarea>

        <button type="submit">記録を保存</button>
    </form>
</div>


<?php include 'includes/footer.php'; ?>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // ▼ メニュー選択時のフォーム表示
        document.querySelectorAll('.menu-select').forEach(select => {
            select.addEventListener('change', function() {
                const value = this.value;
                const newInput = document.getElementById('new_training');

                if (value === "custom") {
                    newInput.style.display = "block";
                    document.getElementById('training_name').value = "other";
                } else {
                    newInput.style.display = "none";
                    document.getElementById('training_name').value = value;
                }

                if (value === "") {
                    document.getElementById('input_area').style.display = "none";
                    return;
                }

                document.getElementById('menu_title').textContent =
                    this.options[this.selectedIndex].textContent + " の記録";

                document.getElementById('input_area').style.display = "block";

                document.getElementById('input_area').scrollIntoView({
                    behavior: "smooth"
                });
            });
        });

        // ▼ 本日のメニューアコーディオン
        const accordion = document.querySelector(".accordion_title");
        const content = document.querySelector(".accordion_content");

        if (accordion && content) {
            content.style.display = "none"; // 初期非表示
            accordion.addEventListener("click", function() {
                content.style.display = content.style.display === "block" ? "none" : "block";
                this.classList.toggle("open"); // 矢印回転
            });
        }
    });
</script>