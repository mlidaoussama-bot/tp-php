<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Table d'un nombre</title>
<style>
body { font-family:"Georgia","Times New Roman",serif; background:#0f0f0f; margin:0; padding:40px; color:#e5e5e5; text-align:center; }
h1 { color:#6f8a8f; margin-bottom:30px; }
input, button { padding:10px 15px; margin:5px; border-radius:6px; border:none; }
button { background:#6f8a8f; color:#0f0f0f; font-weight:bold; cursor:pointer; }
button:hover { opacity:0.85; }
a { display:inline-block; margin-top:20px; padding:10px 20px; border-radius:6px; text-decoration:none; font-weight:bold; color:#0f0f0f; background:#c2a878; }
a:hover { opacity:0.85; }
.result { margin-top:20px; }
</style>
</head>
<body>
<h1>Table d'un nombre</h1>
<form method="get">
    <input type="number" name="n" placeholder="Entrez un nombre" required>
    <button type="submit">Voir la table</button>
</form>
<div class="result">
<?php
if (isset($_GET['n'])){
    $n = (int)$_GET['n'];
    echo "<h3>Table de $n</h3>";
    for ($i=0;$i<=10;$i++){
        echo "$n × $i = ".$n*$i."<br>";
    }
}
?>
</div>
<a href="index.php">Retour à l'accueil</a>
</body>
</html>