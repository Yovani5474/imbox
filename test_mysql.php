<?php
// Test de conexión MySQL ULTRA SIMPLE
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Test MySQL Simple</h1>";

// Configuración básica
$host = 'localhost';
$dbname = 'control_almacen';
$user = 'root';
$pass = '';

echo "<p><strong>Intentando conectar...</strong></p>";
echo "<ul>";
echo "<li>Host: $host</li>";
echo "<li>Base de datos: $dbname</li>";
echo "<li>Usuario: $user</li>";
echo "</ul>";

try {
    // Conexión directa
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
    
    echo "<h2 style='color:green'>✅ CONEXIÓN EXITOSA!</h2>";
    
    // Versión MySQL
    $version = $pdo->query("SELECT VERSION()")->fetchColumn();
    echo "<p>MySQL Version: <strong>$version</strong></p>";
    
    // Tablas
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "<p>Tablas encontradas: <strong>" . count($tables) . "</strong></p>";
    
    if (count($tables) > 0) {
        echo "<ul>";
        foreach ($tables as $table) {
            $count = $pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
            echo "<li>$table ($count registros)</li>";
        }
        echo "</ul>";
    }
    
} catch (PDOException $e) {
    echo "<h2 style='color:red'>❌ ERROR</h2>";
    echo "<p><strong>Mensaje:</strong> " . $e->getMessage() . "</p>";
    echo "<h3>Posibles soluciones:</h3>";
    echo "<ol>";
    echo "<li>Verifica que MySQL esté corriendo en XAMPP</li>";
    echo "<li>Crea la base de datos 'control_almacen' en phpMyAdmin</li>";
    echo "<li>Verifica las credenciales</li>";
    echo "</ol>";
}
?>
