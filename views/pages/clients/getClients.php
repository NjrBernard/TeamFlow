<?php
use Core\Database;

// Charger la classe Database
require __DIR__ . '/../../../config/db.php';

// Charger la config DB
$configDb = require __DIR__ . '/../../../src/Core/Database.php';

// Créer la connexion PDO
$pdo = Database::makePdo($configDb);

// Exécuter la requête
$stmt = $pdo->query("SELECT id, Nom, SIREN FROM clients ORDER BY Nom ASC");

// Retourner les données
return $stmt->fetchAll();
