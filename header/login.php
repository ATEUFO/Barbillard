<!DOCTYPE html>
<html>
<head>
    <body>
    <title>Page de connexion</title>
    <link rel="stylesheet" href="../style/login.css">
</head>
<header>
    <div class="logo"><img src="../data/logo.jpeg" alt="LOGO"></div>
    <nav>
        <ul>
            <li>ACCUEIL</li>
            <li>PORTFOLIO</li>
            <li>À PROPOS</li>
            <li>CONTACT</li>
        </ul>
    </nav>
</header>
<main>

    <div class="login-container">
        <h1>Connexion</h1>
        <div class="box">

            <form action="traitement.php" method="post" class="border-line">
                <div >

                    <div class="form-group">
                        <label for="matricules">Matricule :</label>
                        <input class="input-box" type="text" id="matricules" name="matricules" required>
                    </div>
                    <br>
                    <div class="form-group">
                        <label for="password">Mot de passe :</label>
                        <input  class="input-box" type="password" id="password" name="password" required>
                    </div>
                    <br>
                    <input type="submit" value="Se connecter" class="btn">
                </div>
            </form>
        </div>
    </div>
</main>
<footer> 
        <p>Develloppé dans le cadre de la resolution de la diffusion des informations à l'IAI cameroun </p>
        <p>Develloppé par <a href="#">Ateufo Arthur</a></p>
        <p></p>
</footer>
</body>
</html>