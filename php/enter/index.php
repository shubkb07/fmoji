<?php
require __DIR__ . '/../db.php';
include __DIR__ . '/../ui.php';

$message = "";
$xval = 0;
$t = 0;
if (isset($_POST['submit'])) {
    $p = 0;
    if (isset($_POST['numval'])) {
        $xval = (int) trim($_POST['numval']);
        for ($x = 0; $x < $xval; $x++) {
            if (isset($_POST['unival' . strval($x)])) {
                $emojiuni = trim($_POST['unival' . strval($x)]);
                $emotion = trim($_POST['emo' . strval($x)]);
                $downval = (int) trim($_POST['downval' . strval($x)]);
                $upval = (int) trim($_POST['upval' . strval($x)]);
                if (in_array($emotion, ["ha", "sa", "su", "an", "nu", "di", "fe"])) {
                    $sql = "INSERT INTO emojistore (unichar, emotion, perdown, perup) VALUES (?, ?, ?, ?)";
                    if (db_query($sql, "ssii", [$emojiuni, $emotion, $downval, $upval])) {
                        if ($p == 0) {
                            $p = 0;
                            $t = 1;
                            $message = "Emoji(s) added successfully! ";
                        }
                    } else {
                        $p = 1;
                        $message = "Error: " . $sql . "<br>" . mysqli_error($conn);
                    }
                } else {
                    $message = "Wrong emotion type";
                }
            }
        }
    }
    if ($t == 1 && $xval > 0) {
        $message .= "<br>Number of records entered: " . $xval;
    }
}

ui_header("Enter Emoji's - F-Moji", "../");
?>
<div class="card text-center" style="max-width: 800px; margin: 0 auto;">
    <h2 style="margin-bottom: 2rem;">Add New Emojis</h2>

    <?php if ($message): ?>
        <div
            style="padding: 1rem; background: <?= $t == 1 ? 'rgba(16, 185, 129, 0.2)' : 'rgba(239, 68, 68, 0.2)' ?>; border: 1px solid <?= $t == 1 ? 'var(--success)' : 'var(--danger)' ?>; color: var(--text-main); border-radius: 8px; margin-bottom: 1.5rem; text-align: left;">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <div style="margin-bottom: 2rem; text-align: right;">
        <a href="../show" class="btn" style="background: rgba(255,255,255,0.1);">Show Emoji Database</a>
    </div>

    <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post" style="text-align: left;">
        <div style="margin-bottom: 1.5rem;">
            <label for="numval" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Number of emojis to
                add:</label>
            <input id="numval" type="number" name="numval" onkeyup="jsrun()" onchange="jsrun()" min="1" max="50"
                required style="width: 100%; box-sizing: border-box;">
        </div>

        <div id="insideform" style="margin-bottom: 1.5rem;"></div>

        <div style="text-align: center; margin-top: 2rem;">
            <input type="submit" name="submit" value="Submit Emojis" class="btn btn-success"
                style="width: 100%; padding: 0.8rem; font-size: 1.1rem;">
        </div>
    </form>
</div>

<script>
    function jsrun() {
        let text = '';
        let valn = document.getElementById("numval").value;
        if (valn > 50) valn = 50;
        for (let i = 0; i < valn; i++) {
            let j = i + 1;
            let tex = `
            <div style="display: flex; gap: 10px; margin-bottom: 15px; align-items: center; background: rgba(0,0,0,0.2); padding: 15px; border-radius: 8px; border: 1px solid var(--border-color); flex-wrap: wrap;">
                <span style="font-weight:bold; width: 30px; color: var(--primary);">#${j}</span>
                <input type="text" name="unival${i}" placeholder="Unicode (e.g. 1F600)" id="emoth${i}" onkeyup="showemrun('${i}')" required style="flex: 2; margin: 0; min-width: 150px;">
                <select name="emo${i}" required style="flex: 2; margin: 0; min-width: 120px;">
                    <option value="ha">Happy</option>
                    <option value="sa">Sad</option>
                    <option value="su">Surprise</option>
                    <option value="an">Angry</option>
                    <option value="di">Disgust</option>
                    <option value="fe">Fear</option>
                    <option value="nu">Neutral</option>
                </select>
                <input type="number" name="downval${i}" placeholder="Min %" min="0" max="100" required style="flex: 1; margin: 0; min-width: 80px;">
                <input type="number" name="upval${i}" placeholder="Max %" min="0" max="100" required style="flex: 1; margin: 0; min-width: 80px;">
                <div id="showemot${i}" style="font-size: 2rem; width: 50px; text-align: center;"></div>
            </div>`;
            text += tex;
        }
        document.getElementById("insideform").innerHTML = text;
    }
    function showemrun(in1) {
        let in2 = document.getElementById("emoth" + in1).value;
        if (in2) {
            let in3 = "&#x" + in2 + ";";
            document.getElementById("showemot" + in1).innerHTML = in3;
        } else {
            document.getElementById("showemot" + in1).innerHTML = "";
        }
    }
</script>
<?php ui_footer("../"); ?>