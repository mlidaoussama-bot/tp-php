<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Nombre de jours dans un mois</title>
<style>
body { font-family:"Georgia","Times New Roman",serif; margin:0; background:#0f0f0f; color:#e5e5e5; text-align:center; padding:50px; }
h1 { color:#8c7a6b; margin-bottom:20px; }
select, button { padding:10px 15px; margin:5px; border-radius:6px; border:none; }
button { background:#8c7a6b; color:#0f0f0f; font-weight:bold; cursor:pointer; }
button:hover { opacity:0.85; }
.result { margin-top:20px; }
a { display:inline-block; margin-top:30px; padding:10px 20px; border-radius:6px; text-decoration:none; font-weight:bold; color:#0f0f0f; background:#c2a878; }
a:hover { opacity:0.85; }
</style>
</head>
<body>
<h1>Nombre de jours dans un mois</h1>
<form method="get">
    <select name="mois" required>
        <option value="">--Choisir un mois--</option>
        <option value="janvier">Janvier</option>
        <option value="février">Février</option>
        <option value="mars">Mars</option>
        <option value="avril">Avril</option>
        <option value="mai">Mai</option>
        <option value="juin">Juin</option>
        <option value="juillet">Juillet</option>
        <option value="août">Août</option>
        <option value="septembre">Septembre</option>
        <option value="octobre">Octobre</option>
        <option value="novembre">Novembre</option>
        <option value="décembre">Décembre</option>
    </select>
    <button type="submit">Voir</button>
</form>
<div class="result">
<?php
if (isset($_GET['mois'])){
    $m = strtolower($_GET['mois']);
    if (in_array($m, ["janvier","mars","mai","juillet","août","octobre","décembre"])) echo "Le mois de $m contient 31 jours.";
    else if (in_array($m, ["avril","juin","septembre","novembre"])) echo "Le mois de $m contient 30 jours.";
    else if ($m == "février") echo "Le mois de février contient 28 jours.";
    else echo "Mois invalide.";
}
?>
</div>
<a href="index.php">Retour à l'accueil</a>
</body>
</html>