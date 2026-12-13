<?php
$points = [18, 24, 12, 30, 27, 9, 21, 15];

// Část A – Základní údaje
$points[] = 24;
$count = count($points);
$first = $points[0];
$last = $points[$count - 1];

echo "<h2>Základní údaje</h2>";
echo "<p>Celkový počet žáků: {$count}</p>";
echo "<p>První výsledek: {$first} bodů</p>";
echo "<p>Poslední výsledek: {$last} bodů</p>";

// Část B – Seznam výsledků
echo "<h2>Seznam výsledků</h2>";
echo "<ol>";
foreach ($points as $score) {
    echo "<li>{$score} bodů</li>";
}
echo "</ol>";

// Část C – Součet a průměr
$sum = 0;
foreach ($points as $score) {
    $sum += $score;
}
$average = $count > 0 ? round($sum / $count, 2) : 0;

echo "<h2>Součet a průměr</h2>";
echo "<p>Celkový součet bodů: {$sum}</p>";
echo "<p>Průměrný počet bodů: {$average}</p>";

// Část D – Úspěšnost žáků
$passed = 0;
$failed = 0;

foreach ($points as $score) {
    if ($score >= 15) {
        $passed++;
    } else {
        $failed++;
    }
}

echo "<h2>Úspěšnost žáků</h2>";
echo "<p>Splnilo (>= 15 bodů): {$passed}</p>";
echo "<p>Nesplnilo (< 15 bodů): {$failed}</p>";

// Část E – Výborní a maximum
$excellentCount = 0;
$max = $points[0];

foreach ($points as $score) {
    if ($score >= 25) {
        $excellentCount++;
    }
    if ($score > $max) {
        $max = $score;
    }
}

echo "<h2>Výborní a maximum</h2>";
echo "<p>Počet žáků s alespoň 25 body: {$excellentCount}</p>";
echo "<p>Nejvyšší dosažený počet bodů: {$max}</p>";