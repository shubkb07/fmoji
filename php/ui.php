<?php
function ui_header($title = "F-Moji", $base_path = "../", $extra_head = "")
{
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta http-equiv="X-UA-Compatible" content="IE=edge,Chrome=1">
        <title><?= htmlspecialchars($title) ?></title>
        <!-- Custom modern UI design -->
        <link rel="stylesheet" href="<?= $base_path ?>assets/style.css" />
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <?= $extra_head ?>
    </head>

    <body>
        <header class="app-header">
            <div class="header-container">
                <a href="<?= $base_path ?>" class="logo">F-Moji</a>
                <nav class="nav-links">
                    <a href="<?= $base_path ?>">Home</a>
                    <div class="dropdown">
                        <span class="dropbtn">Web Cam</span>
                        <div class="dropdown-content">
                            <a href="<?= $base_path ?>take">FER 2013</a>
                            <a href="<?= $base_path ?>take?type=df">Deep Face</a>
                            <a href="<?= $base_path ?>take?type=hc">Haarcascade</a>
                        </div>
                    </div>
                    <div class="dropdown">
                        <span class="dropbtn">Image URL</span>
                        <div class="dropdown-content">
                            <a href="<?= $base_path ?>take?sc=url">FER 2013</a>
                            <a href="<?= $base_path ?>take?type=df&sc=url">Deep Face</a>
                            <a href="<?= $base_path ?>take?type=hc&sc=url">Haarcascade</a>
                        </div>
                    </div>
                    <a href="<?= $base_path ?>pdata">All Results</a>
                    <a href="<?= $base_path ?>show">Emojis</a>
                    <a href="<?= $base_path ?>enter">Add Emoji</a>
                    <a href="<?= $base_path ?>doc">Docs</a>
                </nav>
            </div>
        </header>
        <main class="container main-content">
            <?php
}

function ui_footer($base_path = "../", $extra_scripts = "")
{
    ?>
        </main>
        <footer class="app-footer">
            <p>Developed for Minor Project 19AITMC1 - 6th Semester, Chandigarh University</p>
        </footer>
        <?= $extra_scripts ?>
    </body>

    </html>
    <?php
}
?>