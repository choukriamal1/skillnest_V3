<?php
declare(strict_types=1);
require_once __DIR__ . '/classes/category.php';

$category1 = new Category(1, "Programmation", "Apprentissage des langages de programmation");
$category2 = new Category(2, "Web Design", "Création et conception des interfaces web");
$category3 = new Category(3, "Base de données", "Gestion et manipulation des bases de données");

echo $category1 ->getName() . "<br>";
echo $category2 ->getName() . "<br>";
echo $category3 ->getName() . "<br>";

