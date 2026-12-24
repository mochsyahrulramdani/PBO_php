<?php
require_once __DIR__ . '/classes/Menu.php';

$kopi = new Menu('MN001', 'Kopi Susu Gula Aren', 'Kopi', 13000, true);
$matcha = new Menu('MN003', 'Matcha Latte', 'Non-Kopi', 16000, false);

echo "<h2>Uji Konsep PBO - AH Cafe</h2>";
echo "<p>" . htmlspecialchars($kopi->getDeskripsi(), ENT_QUOTES, 'UTF-8') . "</p>";
echo "<p>" . htmlspecialchars($matcha->getDeskripsi(), ENT_QUOTES, 'UTF-8') . "</p>";
echo "<a href='index.php'>Kembali ke Daftar Menu</a>";
