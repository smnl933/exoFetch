<?php
require 'db.php';
$searchWord = $_GET["searchWord"];


$stmt = $pdo->prepare("SELECT * FROM ingredients WHERE IngredientNameFR LIKE ?");
$stmt->execute(["$searchWord%"]);
$results = [];


while($ingredients = $stmt->fetch(PDO::FETCH_ASSOC)){
    $results[] = $ingredients;
}
header("Content-Type: application/json");
echo json_encode($results);
?>