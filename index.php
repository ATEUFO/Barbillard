
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Babillard</title>
    <link rel="stylesheet" href="./style/style.css">
    <script src="./script/script.js" defer></script>
</head>
<body>
    <header>
        <div class="logo"><img src="./data/logo.jpeg" alt="LOGO"></div>
        <nav>
            <ul>
                <li>ACCUEIL</li>
                <li>PORTFOLIO</li>
                <li><a href="#">À PROPOS</a></li>
                <li><a href="#">CONTACT</a></li>
            </ul>
        </nav>
    </header>
    <?php $_SESSION["annoce"]="notes"; ?>
    <main>
        <h1><strong>MY IAI BULLETIN BOARD</strong></h1>
        <div class="content">
            <aside class="sidebar">
                <h2>Annonces</h2>
                <div id="typeInfo">
                    <button id="infos" onclick="<?php ;?>">Info</button>
                    <button id="programmes" onclick="<?php  $_SESSION['annoce']='programme';?>">Programme</button>
                    <button id="notes" onclick="<?php  $_SESSION['annoce'];?>">notes</button>
                </div>
                <br>
                <div id="fichier">
                <?php
include_once("./header/function.php");
// Utilisation de la fonction
afficherPdfBoutons($_SESSION['annoce']);

$_SESSION["location"]="./notes/PV Délibération L2A 2023-2024  11-10-2024.pdf";
?>
                </div>

            </aside>
            <section class="articles">
                <?php
            // Utilisation de la fonction
afficherPdfSurPage($_SESSION["location"]);?>

            </section>
        </div>
    </main>
    <footer>
        <p>Develloppé dans le cadre de la resolution de la diffusion des informations à l'IAI cameroun </p>
        <p>Develloppé par <a href="#">Ateufo Arthur</a></p>
        <p>IAI cameroun centre d'exelence technologique paul biya </p>
    </footer>

</body>
</html>
