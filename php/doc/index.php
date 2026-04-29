<?php
include __DIR__ . '/../ui.php';
ui_header("Documentation - F-Moji", "../");
?>
<div class="card">
    <h1 class="text-center" style="margin-bottom: 2rem;">Documentation</h1>
    <div style="font-size: 1.1rem; line-height: 1.8; max-width: 800px; margin: 0 auto; color: var(--text-muted);">
        <p>
            We make an API level integration with Python to PHP, where python processes the facial emotion results and
            we take & show all the data over here.
        </p>
        <p>
            You can post an image via <code>POST</code> method to <code
                style="background: rgba(255,255,255,0.1); padding: 2px 6px; border-radius: 4px; color: var(--primary);">/result.php</code>
            and get the result as a web page. Or pass <code
                style="background: rgba(255,255,255,0.1); padding: 2px 6px; border-radius: 4px; color: var(--primary);">json=true</code>
            to get the result as a JSON response.
        </p>
        <p>
            Also, each result gets a unique ID. You can see a result anytime by its ID on the <code>/out</code>
            page—just pass <code
                style="background: rgba(255,255,255,0.1); padding: 2px 6px; border-radius: 4px; color: var(--primary);">id={your id}</code>
            to get the result. Or pass <code
                style="background: rgba(255,255,255,0.1); padding: 2px 6px; border-radius: 4px; color: var(--primary);">json=true</code>
            to get the result as JSON.
        </p>
        <p class="text-center" style="margin-top: 3rem; font-weight: 600; color: var(--text-main);">
            Thank You!
        </p>
    </div>
</div>
<?php ui_footer("../"); ?>