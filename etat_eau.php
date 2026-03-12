<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>État de l'eau</title>
<style>
body { font-family:"Georgia","Times New Roman",serif; margin:0; background:#0f0f0f; color:#e5e5e5; text-align:center; padding:50px; }
h1 { color:#1a3b5d; margin-bottom:20px; }
input, button { padding:10px 15px; margin:5px; border-radius:6px; border:none; }
button { background:#1a3b5d; color:#fff; font-weight:bold; cursor:pointer; }
button:hover { opacity:0.85; }
.result { margin-top:20px; }
a { display:inline-block; margin-top:30px; padding:10px 20px; border-radius:6px; text-decoration:none; font-weight:bold; color:#0f0f0f; background:#c2a878; }
a:hover { opacity:0.85; }
</style>
</head>
<body>
<h1>État de l'eau</h1>
<form method="get">
    <input type="number" name="t" placeholder="Température en °C" required>
    <button type="submit">Voir l'état</button>
</form>
<div class="result">
<?php
if (isset($_GET['t'])){
    $temp = (float)$_GET['t'];
    if ($temp < 0) echo "À $temp °C, l'eau est solide (glace).";
    else if ($temp >= 0 && $temp < 100) echo "À $temp °C, l'eau est liquide.";
    else echo "À $temp °C, l'eau est gazeuse (vapeur).";
}
?>
</div>
<a href="index.php">Retour à l'accueil</a>
</body>
</html>