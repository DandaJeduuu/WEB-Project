<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Běžecký deník – Varianta A</title>
</head>
<body>

<h1>Běžecký deník - přehled tréninků</h1>

<h2>1.Základní údaje</h2>
<p>Celkový počet treninků: <b>8</b>  </p>
<p>První trénink: <b>25 min</b> | Poslední trénink: <b>35 min</b></p>













</body>
</html>

<table>
    <thead><tr><th>
    <tbody><tr><td>
    <tfoot><tr><td colspan='4'><b>Celkový počet odcvičených minut: 329 min</b></td>


</table>




<?php
$minutes = [25, 50, 19, 65, 40, 20, 75];





echo "<h2> <b>3. Statistika tréninků</b></h2>";

foreach ($minutes as $minute) {

    echo "Průměrná délka tréninků: " + (25 + 50 + 19 + 65 + 40 + 20 + 75) / 7 + "min";
echo "<br>";
echo "Nejdelší trénink = <b>75 min</b>";
echo "<br>";
echo "Počet tréninků v intervalu 25-40 min: 4";


}





echo "<h2><b>4. Zpětný výpis tréninků</b></h2>";
while ($minutes[rand(0, count($minutes) - 1)] < 10) {


    echo $minutes --;


}



