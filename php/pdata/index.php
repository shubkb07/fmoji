<?php
require __DIR__ . '/../db.php';
include __DIR__ . '/../ui.php';

$sqlcom = "SELECT * FROM results ORDER BY id DESC";
$sqlresult = db_query($sqlcom);
if (mysqli_num_rows($sqlresult) > 0) {
    $count = 0;
    $tableofemo = '<div style="overflow-x: auto;"><table><tr><th>Sr. No.</th><th>ID</th><th>Emotion Name</th><th>Emotion Value</th><th>Created At</th><th>Scan by</th><th>Actions</th></tr>';
    while ($row = mysqli_fetch_assoc($sqlresult)) {
        $count = $count + 1;
        $id = $row['id'];
        $emotion = $row['emotion'];
        $emopercentage = $row['emopercentage'];
        $stof = $row['scanof'];
        $createtime = $row['created_at'];
        if ($stof == "fer") {
            $scanof = "FER 2013";
        } elseif ($stof == "df") {
            $scanof = "Deepface";
        } elseif ($stof == "hc") {
            $scanof = "Haarcascade";
        } else {
            $scanof = "Unknown";
        }

        $tableofemo .= '<tr>
            <td>' . $count . '</td>
            <td><code>' . $id . '</code></td>
            <td style="text-transform: capitalize;">' . str_replace(',', ', ', $emotion) . '</td>
            <td>' . str_replace(',', '%, ', $emopercentage) . '%</td>
            <td>' . $createtime . '</td>
            <td><span style="background: rgba(139, 92, 246, 0.2); color: #c084fc; padding: 2px 8px; border-radius: 12px; font-size: 0.85rem;">' . $scanof . '</span></td>
            <td>
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                    <a href="../out?id=' . $id . '" class="btn btn-primary" style="padding: 0.3rem 0.6rem; font-size: 0.85rem;">View</a>
                    <a href="../out?json=true&id=' . $id . '" class="btn" style="padding: 0.3rem 0.6rem; font-size: 0.85rem; background: rgba(255,255,255,0.1);">JSON</a>
                    <a href="../del?delid=' . $id . '" class="btn btn-success" style="background: var(--danger); padding: 0.3rem 0.6rem; font-size: 0.85rem;">Del</a>
                </div>
            </td>
        </tr>';
    }
    $tableofemo .= '</table></div>';
} else {
    $tableofemo = "<div style='text-align: center; padding: 3rem; color: var(--text-muted); background: rgba(0,0,0,0.2); border-radius: 8px;'>No results found. Go process some images!</div>";
}

ui_header("All Results - F-Moji", "../");
?>
<div class="card">
    <h2 style="margin-bottom: 2rem;">All Processing Results</h2>
    <?= isset($tableofemo) ? $tableofemo : '' ?>
</div>
<?php ui_footer("../"); ?>