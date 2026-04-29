<?php
require __DIR__ . '/../db.php';
include __DIR__ . '/../ui.php';

$ext = "";
if (isset($_GET['type'])) {
    if ($_GET['type'] == "fer" or $_GET['type'] == "df" or $_GET['type'] == "hc") {
        $typesec = trim($_GET['type']);
    } else {
        $typesec = "fer";
    }
} else {
    $typesec = "fer";
}

if (isset($_GET["sc"]) and $_GET['sc'] == "url") {
    $pagerun = "u";
    $cbt = "Switch to Web Cam";
} else {
    $pagerun = "p";
    $cbt = "Switch to Image URL";
}

$stofdata = $typesec;
if ($stofdata == "fer") {
    $scanofdata = "FER 2013";
    $scanofdec = "Highest Accuracy — 7 emotion types (happy, sad, angry, surprise, neutral, fear, disgust)";
} elseif ($stofdata == "df") {
    $scanofdata = "Deepface";
    $scanofdec = "Good Accuracy — 7 emotion types (happy, sad, angry, surprise, neutral, fear, disgust)";
} elseif ($stofdata == "hc") {
    $scanofdata = "Haarcascade";
    $scanofdec = "Low Accuracy — 5 emotion types (happy, sad, angry, surprise, neutral)";
} else {
    $scanofdata = "No scan found";
    $scanofdec = "";
}

if (isset($_GET['json']) and $_GET['json'] == "true") {
    $ext .= "&json=true";
}
if (isset($_GET['imgurl']) and $_GET['imgurl'] != "") {
    header("location: ../result.php?imgurl=" . $_GET['imgurl'] . "&type=" . $typesec . $ext);
    exit;
}
if (isset($_POST['imgurl']) and $_POST['imgurl'] != "") {
    header("location: ../result.php?imgurl=" . $_POST['imgurl'] . "&type=" . $typesec . $ext);
    exit;
}

$extra_head = '<script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.25/webcam.min.js"></script>';
ui_header("Take Snapshot - F-Moji", "../", $extra_head);
?>
<div class="card text-center" style="max-width: 900px; margin: 0 auto;">
    <h2 style="color: var(--primary); margin-bottom: 0.5rem;"><?= $scanofdata ?> Method</h2>
    <p class="text-muted" style="margin-bottom: 2rem;"><?= $scanofdec ?></p>

    <div style="margin-bottom: 2rem;">
        <input type="button" value="<?= $cbt ?>" onClick="changetype()" id="cbttn" class="btn"
            style="background: rgba(255,255,255,0.1);">
        <input type="hidden" value="<?= $pagerun ?>" id="co">
    </div>

    <form method="post" action="../run/index.php?type=<?= $typesec . $ext ?>">
        <div id="take"></div>
    </form>
</div>

<script>
    function take_snapshot() {
        Webcam.snap(function (data_uri) {
            document.querySelector(".image-tag").value = data_uri;
            document.getElementById('results').innerHTML = '<img src="' + data_uri + '" style="max-width:100%; border-radius:12px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); border: 2px solid var(--primary);"/>';
        });
    }

    function changetype() {
        let cs = document.getElementById("co").value;
        if (cs == "p") {
            document.getElementById("co").value = "u";
        } else {
            document.getElementById("co").value = "p";
        }

        cs = document.getElementById("co").value;

        if (cs == "p") {
            document.getElementById("take").innerHTML = `
                <div class="row">
                    <div class="col-md-6" style="display:flex; flex-direction:column; align-items:center;">
                        <div id="my_camera" style="border-radius: 12px; overflow: hidden; margin-bottom: 1.5rem; border: 2px solid var(--border-color); background: #000; box-shadow: 0 10px 25px rgba(0,0,0,0.2);"></div>
                        <input type="button" value="📸 Take Snapshot" onClick="take_snapshot()" class="btn">
                        <input type="hidden" name="image" class="image-tag">
                    </div>
                    <div class="col-md-6">
                        <div id="results" style="padding:20px; border:2px dashed var(--border-color); border-radius: 12px; background:rgba(0,0,0,0.2); min-height: 240px; display:flex; align-items:center; justify-content:center; color: var(--text-muted); text-align: center;">
                            Your captured image will appear here...
                        </div>
                    </div>
                    <div class="col-md-12 text-center" style="margin-top: 2rem;">
                        <button type="submit" class="btn btn-success" style="font-size: 1.2rem; padding: 1rem 3rem; border-radius: 50px;">Analyze Emotion ✨</button>
                    </div>
                </div>`;
            document.getElementById("cbttn").value = "Switch to Image URL";

            setTimeout(() => {
                Webcam.set({
                    width: 320,
                    height: 240,
                    dest_width: 640,
                    dest_height: 480,
                    image_format: 'jpeg',
                    jpeg_quality: 90
                });
                Webcam.attach('#my_camera');
            }, 100);

        } else if (cs == "u") {
            document.getElementById("take").innerHTML = `
                <div style="max-width: 500px; margin: 0 auto; padding: 2rem 0;">
                    <div style="background: rgba(0,0,0,0.2); padding: 2rem; border-radius: 12px; border: 1px solid var(--border-color);">
                        <input placeholder="Enter Image URL (http://...)" type="url" name="imgurl" style="width: 100%; box-sizing: border-box; font-size: 1.1rem; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;" required>
                        <button type="submit" class="btn btn-success" style="font-size: 1.2rem; padding: 1rem; width: 100%; border-radius: 8px;">Analyze Emotion ✨</button>
                    </div>
                </div>`;
            document.getElementById("cbttn").value = "Switch to Web Cam";
        }
    }

    // Setup initial state accurately
    let initialType = document.getElementById("co").value;
    if (initialType === "p") {
        document.getElementById("co").value = "u";
    } else {
        document.getElementById("co").value = "p";
    }
    changetype();
</script>
<?php ui_footer("../"); ?>