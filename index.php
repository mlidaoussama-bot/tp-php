<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<title>Mon site PHP</title>

<style>
/* Body général */
body {
    font-family: "Georgia", "Times New Roman", serif;
    background: #0f0f0f; /* très sombre pour contraste */
    margin: 0;
    padding: 50px;
    color: #e5e5e5;
    text-align: center;
}

/* Titres */
h1 {
    margin-bottom: 20px;
    letter-spacing: 1px;
    color: #f5f5f5;
}

.subtitle {
    margin-bottom: 40px;
    color: #b5b5b5;
}

/* Container des cartes */
.container {
    display: flex;
    justify-content: center;
    gap: 30px;
    flex-wrap: wrap;
}

/* Styles des cartes */
.card {
    background: #1a1a1a;
    width: 260px;
    padding: 25px;
    border-radius: 10px;
    border: 1px solid #2b2b2b;
    box-shadow: 0 8px 20px rgba(0,0,0,0.6);
    transition: 0.25s;
}

.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 14px 30px rgba(0,0,0,0.8);
}

.card h3 {
    margin-bottom: 10px;
    color: #f5f5f5;
}

.card p {
    font-size: 14px;
    color: #b0b0b0;
}

/* Boutons */
.btn {
    display: inline-block;
    margin-top: 15px;
    padding: 10px 20px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    color: #0f0f0f;
    transition: 0.2s;
}

/* Couleurs spécifiques aux cartes */
.table .btn { background: #c2a878; }   /* nude / gold */
.nombre .btn { background: #6f8a8f; }  /* bleu acier */
.eau .btn { background: #1a3b5d; }     /* bleu marine */
.mois .btn { background: #8c7a6b; }    /* brown luxury */

.btn:hover {
    opacity: 0.85;
}
</style>
</head>

<body>

<h1>Bienvenue sur mon site</h1>
<p class="subtitle">Choisissez une page :</p>

<div class="container">

<!-- Tables de multiplication -->
<div class="card table">
    <h3>Tables de multiplication</h3>
    <p>Affiche toutes les tables de 0 à 10.</p>
    <a class="btn" href="table0_10.php">Ouvrir</a>
</div>

<!-- Table d'un nombre -->
<div class="card nombre">
    <h3>Table d'un nombre</h3>
    <p>Affiche la table d'un nombre choisi.</p>
    <a class="btn" href="table_nombre.php">Ouvrir</a>
</div>

<!-- État de l'eau -->
<div class="card eau">
    <h3>État de l'eau</h3>
    <p>Détermine l'état de l'eau selon la température.</p>
    <a class="btn" href="etat_eau.php">Ouvrir</a>
</div>

<!-- Nombre de jours dans un mois -->
<div class="card mois">
    <h3>Nombre de jours dans un mois</h3>
    <p>Indique combien de jours contient un mois donné.</p>
    <a class="btn" href="mois.php">Ouvrir</a>
</div>

</div>

</body>
</html>