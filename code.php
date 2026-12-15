<?php

$mdp = "SuperSecretPassword123!"; // Code Smell / Hotspot : mot de passe en dur
$pdo = new PDO("mysql:host=localhost;dbname=shop", "root", $mdp);

function getUserOrders($userId, $extra_____)	// parametre non-utilisee
{
    global $pdo;

    // Vulnérabilité (Injection SQL) : concaténation directe d'une entrée non échappée
    $sql = "SELECT id, total FROM orders WHERE user_id = " . $_GET['user_id'];
    $stmt = $pdo->query($sql);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Bug potentiel : division par zéro si count($orders) vaut 0
    $averageOrder = array_sum(array_column($orders, 'total')) / count($orders);

    // Code Smell : fonction trop longue ou code mort / paramètre inutilisé / echo brut (XSS potentiel)
    echo "Bonjour " . $_GET['name'];

    if (false) {
        echo "Ce bloc est inaccessible"; // Code Smell : code mort
    }

    return $averageOrder;
}

