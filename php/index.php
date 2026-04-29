<?php
include __DIR__ . '/ui.php';
ui_header("F-Moji Home", "./");
?>
<div class="card text-center">
    <h1
        style="font-size: 3rem; margin-bottom: 0.5rem; background: linear-gradient(to right, #a78bfa, #f472b6); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
        F-Moji</h1>
    <p style="font-size: 1.2rem; color: var(--text-muted); margin-bottom: 3rem;">Facial Emotion to Emoji Recognition</p>

    <div class="row" style="text-align: left;">
        <div class="col-md-6 card" style="background: rgba(255,255,255,0.02); border: none;">
            <h3 style="color: var(--primary); border-bottom: 2px solid var(--border-color); padding-bottom: 0.5rem;">Web
                Cam</h3>
            <p><strong><a href="./take" style="color: var(--text-main); text-decoration: none;">FER 2013
                        Method</a></strong><br> <span class="text-muted">Highest Accuracy (Even good for low quality
                    images), 7 emotion types.</span></p>
            <p><strong><a href="./take?type=df" style="color: var(--text-main); text-decoration: none;">Deep Face
                        Method</a></strong><br> <span class="text-muted">Average Accuracy, 7 emotion types.</span></p>
            <p><strong><a href="./take?type=hc" style="color: var(--text-main); text-decoration: none;">Haarcascade
                        Method</a></strong><br> <span class="text-muted">Lowest Accuracy (Good for high quality images),
                    5 emotion types.</span></p>
        </div>

        <div class="col-md-6 card" style="background: rgba(255,255,255,0.02); border: none;">
            <h3 style="color: var(--primary); border-bottom: 2px solid var(--border-color); padding-bottom: 0.5rem;">
                Image URL</h3>
            <p><strong><a href="./take?sc=url" style="color: var(--text-main); text-decoration: none;">FER 2013
                        Method</a></strong><br> <span class="text-muted">Highest Accuracy, 7 emotion types.</span></p>
            <p><strong><a href="./take?type=df&sc=url" style="color: var(--text-main); text-decoration: none;">Deep Face
                        Method</a></strong><br> <span class="text-muted">Average Accuracy, 7 emotion types.</span></p>
            <p><strong><a href="./take?type=hc&sc=url"
                        style="color: var(--text-main); text-decoration: none;">Haarcascade Method</a></strong><br>
                <span class="text-muted">Lowest Accuracy, 5 emotion types.</span></p>
        </div>
    </div>

    <div
        style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid var(--border-color); color: var(--text-muted)">
        <div class="row">
            <div class="col-md-6">
                <p><b>Developed By:</b><br>Shubham Kumar Bansal (19BCS4318)<br>Avicahl Salaria (19BCS4328)<br>Sai
                    Sandeep (19BCS4327)<br>Nishant Sharma (19BCS4309)</p>
            </div>
            <div class="col-md-6">
                <p><b>For:</b> Minor Project 19AITMC1 <br><b>Semester:</b> 6th <br><b>University:</b> Chandigarh
                    University <br><b>Subject Teacher:</b> Chandra Bhan Singh</p>
            </div>
        </div>
    </div>
</div>
<?php ui_footer("./"); ?>