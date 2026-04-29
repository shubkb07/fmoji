<?php
require __DIR__ . '/db.php';
include __DIR__ . '/ui.php';

$sql = "SELECT * FROM emojistore";
$p = "";
$t = 0;
$result = db_query($sql);
if (mysqli_num_rows($result) > 0) {
    while ($row = $result->fetch_assoc()) {
        $t = $t + 1;
        $emot = $row["emotion"];
        switch ($emot) {
            case "nu":
                $emot = "neutral";
                break;
            case "sa":
                $emot = "sad";
                break;
            case "ha":
                $emot = "happy";
                break;
            case "su":
                $emot = "surprise";
                break;
            case "an":
                $emot = "anger";
                break;
            case "fe":
                $emot = "fear";
                break;
            case "di":
                $emot = "disgust";
                break;
        }
        $p .= "('" . $row["unichar"] . "', '" . $row["emotion"] . "', " . $row["perdown"] . ", " . $row["perup"] . "),\n";
    }
}
if (strlen($p) > 2) {
    $p = substr($p, 0, -2);
    $p .= chr(59);
}

ui_header("Emoji Store SQL Dump - F-Moji", "./");
?>
<div class="card">
    <h3 style="margin-bottom: 1.5rem;">SQL Data Output</h3>
    <pre
        style="background: rgba(0,0,0,0.3); padding: 1.5rem; border-radius: 8px; border: 1px solid var(--border-color); color: var(--success); overflow-x: auto;">
<?= $p ?>
    </pre>
</div>
<?php ui_footer("./"); ?>