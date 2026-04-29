<?php
require __DIR__ . '/../db.php';
include __DIR__ . '/../ui.php';

ui_header("Emoji Table Data - F-Moji", "../");

$sql = "SELECT * FROM emojistore";
$p = "";
$t = 0;
$result = db_query($sql);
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
    $p .= "<tr><td>" . $t . "</td><td>" . htmlspecialchars($row["unichar"]) . "</td><td style='font-size: 1.5rem; text-align: center;'>" . "&#x" . $row["unichar"] . ";</td><td>" . ucfirst($emot) . "</td><td>" . htmlspecialchars($row["perdown"]) . "%</td><td>" . htmlspecialchars($row["perup"]) . "%</td></tr>";
}
?>
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h2 style="margin: 0;">Emoji Database</h2>
        <a href="../enter" class="btn btn-primary">Add More Emojis</a>
    </div>
    <div style="overflow-x: auto;">
        <table>
            <tr>
                <th>Sr. No.</th>
                <th>Unicode</th>
                <th style="text-align: center;">Emoji</th>
                <th>Type</th>
                <th>Per Down</th>
                <th>Per Up</th>
            </tr>
            <?= $p ?>
        </table>
    </div>
</div>
<?php ui_footer("../"); ?>