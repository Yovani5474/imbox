<?php
/**
 * Script de Prueba de Conexión a Base de Datos
 * Este archivo verifica que la conexión a MySQL funciona correctamente
 */

// Mostrar errores para debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h1>🔌 Prueba de Conexión - Sistema Control de Almacén</h1>";
echo "<hr>";

// Verificar que el archivo de configuración existe
if (!file_exists(__DIR__ . '/config/database.php')) {
    echo "<p style='color: red;'>❌ ERROR: No se encontró el archivo config/database.php</p>";
    echo "<p>Debes copiar database.php.production a database.php y configurar las credenciales.</p>";
    exit;
}

// Incluir archivo de configuración
require_once __DIR__ . '/config/database.php';

echo "<h2>📋 Información de Configuración</h2>";
echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
echo "<tr><th>Parámetro</th><th>Valor</th></tr>";
echo "<tr><td>Host</td><td>" . (getenv('DB_HOST') ?: 'localhost') . "</td></tr>";
echo "<tr><td>Base de Datos</td><td>" . (defined('DB_NAME') ? DB_NAME : (getenv('DB_NAME') ?: 'control_almacen')) . "</td></tr>";
echo "<tr><td>Usuario</td><td>" . (getenv('DB_USER') ?: 'root') . "</td></tr>";
echo "<tr><td>Almacén ID</td><td>" . (defined('LOCAL_ALMACEN_ID') ? LOCAL_ALMACEN_ID : 1) . "</td></tr>";
echo "</table>";

echo "<h2>🔄 Intentando Conexión...</h2>";

try {
    // Crear instancia de Database
    $database = new Database();
    $conn = $database->getConnection();
    
    if ($conn) {
        echo "<p style='color: green; font-size: 18px; font-weight: bold;'>✅ CONEXIÓN EXITOSA</p>";
        
        // Obtener información del servidor
        echo "<h2>📊 Información del Servidor MySQL</h2>";
        $stmt = $conn->query("SELECT VERSION() as version");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "<p><strong>Versión MySQL:</strong> " . $result['version'] . "</p>";
        
        // Listar tablas de la base de datos
        echo "<h2>📁 Tablas en la Base de Datos</h2>";
        $stmt = $conn->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        if (count($tables) > 0) {
            echo "<ul>";
            foreach ($tables as $table) {
                echo "<li>$table</li>";
            }
            echo "</ul>";
            echo "<p><strong>Total de tablas:</strong> " . count($tables) . "</p>";
        } else {
            echo "<p style='color: orange;'>⚠️ No se encontraron tablas en la base de datos. Puede que necesites ejecutar el script SQL de creación.</p>";
        }
        
        // Verificar algunas tablas clave
        echo "<h2>🔍 Verificación de Tablas Principales</h2>";
        $tablasRequeridas = ['usuarios', 'productos', 'inventario', 'transferencias'];
        echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
        echo "<tr><th>Tabla</th><th>Estado</th><th>Registros</th></tr>";
        
        foreach ($tablasRequeridas as $tabla) {
            try {
                $stmt = $conn->query("SELECT COUNT(*) as total FROM `$tabla`");
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                $total = $result['total'];
                echo "<tr><td>$tabla</td><td style='color: green;'>✅ Existe</td><td>$total</td></tr>";
            } catch (PDOException $e) {
                echo "<tr><td>$tabla</td><td style='color: red;'>❌ No existe</td><td>-</td></tr>";
            }
        }
        echo "</table>";
        
        echo "<h2>✅ Resultado Final</h2>";
        echo "<p style='background: #d4edda; padding: 15px; border-radius: 5px; border-left: 5px solid #28a745;'>";
        echo "<strong>La conexión a la base de datos está funcionando correctamente.</strong><br>";
        echo "Puedes usar esta configuración en tu aplicación.";
        echo "</p>";
        
    } else {
        echo "<p style='color: red;'>❌ ERROR: No se pudo establecer la conexión</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red; font-size: 18px; font-weight: bold;'>❌ ERROR DE CONEXIÓN</p>";
    echo "<p style='background: #f8d7da; padding: 15px; border-radius: 5px; border-left: 5px solid #dc3545;'>";
    echo "<strong>Mensaje de error:</strong><br>" . $e->getMessage();
    echo "</p>";
    
    echo "<h2>🔧 Posibles Soluciones:</h2>";
    echo "<ul>";
    echo "<li>Verifica que XAMPP y MySQL estén ejecutándose</li>";
    echo "<li>Confirma que las credenciales en el archivo .env sean correctas</li>";
    echo "<li>Asegúrate de que la base de datos 'control_almacen' exista</li>";
    echo "<li>Verifica que el usuario tenga permisos sobre la base de datos</li>";
    echo "</ul>";
}

echo "<hr>";
echo "<p><em>Generado el " . date('Y-m-d H:i:s') . "</em></p>";
?>
