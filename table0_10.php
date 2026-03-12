<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<title>Tables de multiplication</title>
<style>
body {
    font-family:"Georgia","Times New Roman",serif;
    background:#0f0f0f;
    margin:0;
    padding:40px;
    color:#e5e5e5;
    text-align:center;
}
h1 { color:#c2a878; margin-bottom:30px; }
.container { display:flex; flex-wrap:wrap; justify-content:center; gap:20px; }
.table { background:#1a1a1a; padding:20px; border-radius:10px; border:1px solid #2b2b2b; width:150px; text-align:center; box-shadow:0 8px 20px rgba(0,0,0,0.6); transition:0.25s; }
.table:hover { transform:translateY(-5px); box-shadow:0 14px 30px rgba(0,0,0,0.8); }
a { display:inline-block; margin-top:30px; padding:10px 20px; border-radius:6px; text-decoration:none; font-weight:bold; color:#0f0f0f; background:#c2a878; transition:0.2s; }
a:hover { opacity:0.85; }
</style>
</head>

<body>
<h1>Tables de multiplication</h1>
<div class="container">
<?php
for ($i=0;$i<=10;$i++){
    echo "<div class='table'><h3>Table de $i</h3>";
    for ($j=0;$j<=10;$j++){
        echo "$i × $j = ".$i*$j."<br>";
    }
    echo "</div>";
}
?>
<a href="index.php">Retour à l'accueil</a>
</body>
</html>s