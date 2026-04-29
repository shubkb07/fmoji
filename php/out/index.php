<?php
require __DIR__ . '/../db.php';
include __DIR__ . '/../ui.php';

if (isset($_GET['id'])) {
    $sqlcom = "SELECT * FROM results WHERE id = ?";
    $sqlresult = db_query($sqlcom, "s", [$_GET['id']]);
    if (mysqli_num_rows($sqlresult) > 0) {
        $row = mysqli_fetch_assoc($sqlresult);
        $emoofdata = trim($row['emotion']);
        $newop = "";
        $perofdata = trim($row['emopercentage']);
        $premo = "";
        $expemo = explode(",", $emoofdata);
        for ($i = 0; $i < count($expemo); $i++) {
            $premoo = trim($expemo[$i]) . ",";
            $premo = $premo . ucfirst($premoo) . " ";
        }
        $premo = substr($premo, 0, -2);
        $prper = "";
        $expper = explode(",", $perofdata);
        for ($i = 0; $i < count($expper); $i++) {
            $prpero = trim($expper[$i]) . "%,";
            $prper = $prper . ucfirst($prpero) . " ";
        }
        $prper = substr($prper, 0, -2);
        $idofdata = trim($row['id']);
        $stofdata = trim($row['scanof']);
        $createtime = trim($row['created_at']);
        if ($stofdata == "fer") {
            $scanofdata = "FER 2013";
            $totaldelcom = "<div style='margin-top: 1rem;'><a href='../del?delid=" . $row["fera"] . "' class='btn btn-success' style='background: var(--danger); margin-right: 0.5rem;'>Delete FER Result</a>";
            $feropdfn = "";
            $feropdfo = "";
            $ferophcn = "";
            $ferophco = "";
            $trn = "";
            $tro = "";
            if (trim($row['dfa']) == "lol") {
                $feropdfn = "<a href='../run?type=df&prnid=" . trim($row['id']) . "' class='btn'>Check with DF</a>";
            } elseif (trim($row['dfa']) == "nol") {
                $feropdfn = "<a href='../run?type=df&prnid=" . trim($row['id']) . "' class='btn'>Check with DF (Failed try: " . $row['dfn'] . ")</a>";
            } else {
                $feropdfo = "<a href='../out?id=" . $row["dfa"] . "' class='btn btn-primary'>See DF Result</a>";
                $totaldelcom .= "<a href='../del?delid=" . $row["dfa"] . "' class='btn btn-success' style='background: var(--danger); margin-right: 0.5rem;'>Delete DF Result</a>";
            }
            if (trim($row['hca']) == "lol") {
                $ferophcn = "<a href='../run?type=hc&prnid=" . trim($row['id']) . "' class='btn'>Check with HC</a>";
            } elseif (trim($row['hca']) == "nol") {
                $ferophcn = "<a href='../run?type=hc&prnid=" . trim($row['id']) . "' class='btn'>Check with HC (Failed try: " . $row['hcn'] . ")</a>";
            } else {
                $ferophco = "<a href='../out?id=" . $row["hca"] . "' class='btn btn-primary'>See HC Result</a>";
                $totaldelcom .= "<a href='../del?delid=" . $row["hca"] . "' class='btn btn-success' style='background: var(--danger); margin-right: 0.5rem;'>Delete HC Result</a>";
            }
            if ($feropdfn != "" or $ferophcn != "") {
                $trn = "<div style='margin-top:1rem;'><strong>Make New Result:</strong> " . $feropdfn . " " . $ferophcn . "</div>";
            }
            if ($feropdfo != "" or $ferophco != "") {
                $tro = "<div style='margin-top:0.5rem;'><strong>See Old Result:</strong> " . $feropdfo . " " . $ferophco . "</div>";
            }
            $newop = $trn . $tro . $totaldelcom . "</div>";
        } elseif ($stofdata == "df") {
            $scanofdata = "Deepface";
            $totaldelcom = "<div style='margin-top: 1rem;'><a href='../del?delid=" . $row["dfa"] . "' class='btn btn-success' style='background: var(--danger); margin-right: 0.5rem;'>Delete DF Result</a>";
            $feropfern = "";
            $feropfero = "";
            $ferophcn = "";
            $ferophco = "";
            $trn = "";
            $tro = "";
            if (trim($row['fera']) == "lol") {
                $feropfern = "<a href='../run?type=fer&prnid=" . trim($row['id']) . "' class='btn'>Check with FER</a>";
            } elseif (trim($row['fera']) == "nol") {
                $feropfern = "<a href='../run?type=fer&prnid=" . trim($row['id']) . "' class='btn'>Check with FER (Failed try: " . $row['fern'] . ")</a>";
            } else {
                $feropfero = "<a href='../out?id=" . $row["fera"] . "' class='btn btn-primary'>See FER Result</a>";
                $totaldelcom .= "<a href='../del?delid=" . $row["fera"] . "' class='btn btn-success' style='background: var(--danger); margin-right: 0.5rem;'>Delete FER Result</a>";
            }
            if (trim($row['hca']) == "lol") {
                $ferophcn = "<a href='../run?type=hc&prnid=" . trim($row['id']) . "' class='btn'>Check with HC</a>";
            } elseif (trim($row['hca']) == "nol") {
                $ferophcn = "<a href='../run?type=hc&prnid=" . trim($row['id']) . "' class='btn'>Check with HC (Failed try: " . $row['hcn'] . ")</a>";
            } else {
                $ferophco = "<a href='../out?id=" . $row["hca"] . "' class='btn btn-primary'>See HC Result</a>";
                $totaldelcom .= "<a href='../del?delid=" . $row["hca"] . "' class='btn btn-success' style='background: var(--danger); margin-right: 0.5rem;'>Delete HC Result</a>";
            }
            if ($feropfern != "" or $ferophcn != "") {
                $trn = "<div style='margin-top:1rem;'><strong>Make New Result:</strong> " . $feropfern . " " . $ferophcn . "</div>";
            }
            if ($feropfero != "" or $ferophco != "") {
                $tro = "<div style='margin-top:0.5rem;'><strong>See Old Result:</strong> " . $feropfero . " " . $ferophco . "</div>";
            }
            $newop = $trn . $tro . $totaldelcom . "</div>";
        } elseif ($stofdata == "hc") {
            $scanofdata = "Haarcascade";
            $totaldelcom = "<div style='margin-top: 1rem;'><a href='../del?delid=" . $row["hca"] . "' class='btn btn-success' style='background: var(--danger); margin-right: 0.5rem;'>Delete HC Result</a>";
            $feropfern = "";
            $feropfero = "";
            $feropdfn = "";
            $feropdfo = "";
            $trn = "";
            $tro = "";
            if (trim($row['fera']) == "lol") {
                $feropfern = "<a href='../run?type=fer&prnid=" . trim($row['id']) . "' class='btn'>Check with FER</a>";
            } elseif (trim($row['fera']) == "nol") {
                $feropfern = "<a href='../run?type=fer&prnid=" . trim($row['id']) . "' class='btn'>Check with FER (Failed try: " . $row['fern'] . ")</a>";
            } else {
                $feropfero = "<a href='../out?id=" . $row["fera"] . "' class='btn btn-primary'>See FER Result</a>";
                $totaldelcom .= "<a href='../del?delid=" . $row["fera"] . "' class='btn btn-success' style='background: var(--danger); margin-right: 0.5rem;'>Delete FER Result</a>";
            }
            if (trim($row['dfa']) == "lol") {
                $feropdfn = "<a href='../run?type=df&prnid=" . trim($row['id']) . "' class='btn'>Check with DF</a>";
            } elseif (trim($row['dfa']) == "nol") {
                $feropdfn = "<a href='../run?type=df&prnid=" . trim($row['id']) . "' class='btn'>Check with DF (Failed try: " . $row['dfn'] . ")</a>";
            } else {
                $feropdfo = "<a href='../out?id=" . $row["dfa"] . "' class='btn btn-primary'>See DF Result</a>";
                $totaldelcom .= "<a href='../del?delid=" . $row["dfa"] . "' class='btn btn-success' style='background: var(--danger); margin-right: 0.5rem;'>Delete DF Result</a>";
            }
            if ($feropfern != "" or $feropdfn != "") {
                $trn = "<div style='margin-top:1rem;'><strong>Make New Result:</strong> " . $feropfern . " " . $feropdfn . "</div>";
            }
            if ($feropfero != "" or $feropdfo != "") {
                $tro = "<div style='margin-top:0.5rem;'><strong>See Old Result:</strong> " . $feropfero . " " . $feropdfo . "</div>";
            }
            $newop = $trn . $tro . $totaldelcom . "</div>";
        } elseif ($scanofdata == "") {
            $scanofdata = "No scan found";
        }
        $meow = $row;
        if (strpos($emoofdata, ',') !== false) {
            $allemo = explode(",", strtolower($emoofdata));
        } else {
            $allemo[0] = strtolower($emoofdata);
        }
        if (strpos($perofdata, ',') !== false) {
            $allper = explode(",", strtolower($perofdata));
        } else {
            $allper[0] = strtolower($perofdata);
        }
        if (count($allemo) != count($allper)) {
            die("Error: " . count($allemo) . " emotions and " . count($allper) . " percentages found. Not equal.");
        } else {
            $numpass = count($allemo);
        }
        $count = 0;
        $tableofemo = '<div style="overflow-x: auto;"><table><tr><th>Sr. No.</th><th style="text-align: center;">Emoji</th><th>Emotion</th><th>Unicode</th><th>Per Down</th><th>Per Given</th><th>Per Up</th><th>Actions</th></tr>';
        for ($i = 0; $i < $numpass; $i++) {
            $emocomeofdata = $allemo[$i];
            $perofdata = $allper[$i];
            if ($emocomeofdata == "happy") {
                $emocomeofdatacap = "ha";
            } elseif ($emocomeofdata == "sad") {
                $emocomeofdatacap = "sa";
            } elseif ($emocomeofdata == "angry") {
                $emocomeofdatacap = "an";
            } elseif ($emocomeofdata == "surprise") {
                $emocomeofdatacap = "su";
            } elseif ($emocomeofdata == "neutral") {
                $emocomeofdatacap = "nu";
            } elseif ($emocomeofdata == "fear") {
                $emocomeofdatacap = "fe";
            } elseif ($emocomeofdata == "disgust") {
                $emocomeofdatacap = "di";
            }
            $sqlcom = "SELECT * FROM emojistore WHERE emotion = ? AND perdown < ? AND perup >= ?";
            $sqlresult = db_query($sqlcom, "sii", [$emocomeofdatacap, $perofdata, $perofdata]);
            if (mysqli_num_rows($sqlresult) > 0) {
                while ($row = mysqli_fetch_assoc($sqlresult)) {
                    $count++;
                    $pewuc = "uc" . $count;
                    $pewpd = "pd" . $count;
                    $pewpu = "pu" . $count;
                    $meow[$pewuc] = $row['unichar'];
                    $meow[$pewpd] = $row['perdown'];
                    $meow[$pewpu] = $row['perup'];
                    $tableofemo .= '<tr><td>' . $count . '</td><td style="font-size: 2rem; text-align: center;">' . "&#x" . $row["unichar"] . ';</td><td style="text-transform: capitalize;">' . $emocomeofdata . '</td><td><code>' . $row["unichar"] . '</code></td><td>' . $row["perdown"] . '%</td><td>' . $perofdata . '%</td><td>' . $row["perup"] . '%</td><td>
                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                        <input type="hidden" id="emocire' . $count . '" value="' . "&#x" . $row["unichar"] . ';">
                        <button class="btn btn-success" style="padding: 0.3rem 0.6rem; font-size: 0.85rem;" onclick="myFunction(' . "'e" . $count . "'" . ')">Copy Emoji</button>
                        <input type="hidden" id="emocirc' . $count . '" value="' . $row["unichar"] . '">
                        <button class="btn btn-primary" style="padding: 0.3rem 0.6rem; font-size: 0.85rem; background: rgba(255,255,255,0.1);" onclick="myFunction(' . "'c" . $count . "'" . ')">Copy Hex</button>
                    </div></td></tr>';
                }
                $meow["count"] = $count;
            }
        }
        if ($count == 0) {
            $tableofemo = '<div style="padding: 1.5rem; text-align: center; color: var(--text-muted); background: rgba(0,0,0,0.2); border-radius: 8px;">No suitable emoji found for these parameters.</div>';
        } else {
            $tableofemo .= "</table></div>";
        }

        if (isset($_GET['json']) and $_GET['json'] == "true") {
            header('Content-Type: application/json');
            echo json_encode($meow);
            exit;
        } else {
            $bodyhtml = '
            <div class="card">
                <h1 class="text-center" style="margin-bottom: 2rem;">Analysis Result <span style="font-size: 1.2rem; color: var(--text-muted); font-weight: normal;">(ID: ' . $idofdata . ')</span></h1>
                
                <div class="row" style="margin-bottom: 3rem;">
                    <div class="col-md-6" style="text-align: center;">
                        <h3 style="color: var(--primary); margin-bottom: 1rem;">Entered Image</h3>
                        <img src="../upload/' . $idofdata . '.png" alt="Upload Image" style="max-width: 100%; border-radius: 12px; border: 1px solid var(--border-color); box-shadow: 0 10px 25px rgba(0,0,0,0.3);">
                    </div>
                    <div class="col-md-6" style="text-align: center;">
                        <h3 style="color: var(--primary); margin-bottom: 1rem;">Result Image</h3>
                        <img src="../result/' . $idofdata . '.png" alt="Result Image" style="max-width: 100%; border-radius: 12px; border: 1px solid var(--border-color); box-shadow: 0 10px 25px rgba(0,0,0,0.3);">
                    </div>
                </div>
                
                <div style="background: rgba(0,0,0,0.2); padding: 2rem; border-radius: 12px; border: 1px solid var(--border-color); margin-bottom: 2rem; text-align: center;">
                    <p style="font-size: 1.2rem; margin-bottom: 0.5rem;"><strong>Emotion Detected:</strong> <span style="color: var(--primary);">' . $premo . '</span></p>
                    <p style="font-size: 1.2rem; margin-bottom: 0.5rem;"><strong>Confidence Value:</strong> ' . $prper . '</p>
                    <p style="margin-bottom: 0.5rem; color: var(--text-muted);"><strong>Scan By:</strong> ' . $scanofdata . ' method</p>
                    <p style="margin-bottom: 1rem; color: var(--text-muted);"><strong>Created At:</strong> ' . $createtime . '</p>
                    <div style="border-top: 1px solid var(--border-color); padding-top: 1rem; margin-top: 1rem;">
                        ' . $newop . '
                    </div>
                </div>
                
                <h3 style="margin-bottom: 1rem;">Suggested Emojis</h3>
                ' . $tableofemo . '
            </div>';
        }
    } else {
        if (isset($_GET['json']) and $_GET['json'] == "true") {
            header('Content-Type: application/json');
            echo json_encode(["error" => "No Data Found for given ID: " . $_GET['id']]);
            exit;
        } else {
            $bodyhtml = "<div class='card text-center'><h2 style='color: var(--danger);'>Error</h2><p>No Data Found for given ID: " . htmlspecialchars($_GET['id']) . "</p></div>";
        }
    }
} else {
    if (isset($_GET['json']) and $_GET['json'] == "true") {
        header('Content-Type: application/json');
        echo json_encode(["error" => "No ID Parameter Found"]);
        exit;
    } else {
        $bodyhtml = "<div class='card text-center'><h2 style='color: var(--danger);'>Error</h2><p>No ID Parameter Found in URL.</p></div>";
    }
}
?>

<?php
if (!isset($_GET['json']) or $_GET['json'] != "true") {
    ui_header("Result Details - F-Moji", "../");
    echo $bodyhtml;
    ?>
    <script>
        function myFunction(v) {
            let copyText;
            if (v[0] === "e") {
                copyText = document.getElementById("emocir" + v).value;
                // create a temporary element to decode html entities like &#x1f600; to actual emoji character
                let temp = document.createElement("textarea");
                temp.innerHTML = copyText;
                copyText = temp.value;
            } else if (v[0] === "c") {
                copyText = document.getElementById("emocir" + v).value;
                copyText = "\\u" + copyText;
            }
            navigator.clipboard.writeText(copyText).then(() => {
                alert("Copied: " + copyText);
            }).catch(err => {
                console.error("Could not copy text: ", err);
            });
        }
    </script>
    <?php
    ui_footer("../");
}
?>