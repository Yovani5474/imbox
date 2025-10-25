<?php
/**
 * Script de Prueba de Conexión - Versión CLI
 * Ejecuta desde terminal: php test_conexion_cli.php
 */

// Mostrar errores
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "===========================================\n";
echo "🔌 PRUEBA DE CONEXIÓN - CONTROL DE ALMACÉN\n";
echo "===========================================\n\n";

// Verificar archivo de configuración
if (!file_exists(__DIR__ . '/config/database.php')) {
    echo "❌ ERROR: No se encontró config/database.php\n";
    exit(1);
}

require_once __DIR__ . '/config/database.php';

// Mostrar configuración
echo "📋 CONFIGURACIÓN:\n";
echo "   Host: " . (getenv('DB_HOST') ?: 'localhost') . "\n";
echo "   Base de Datos: " . (defined('DB_NAME') ? DB_NAME : (getenv('DB_NAME') ?: 'control_almacen')) . "\n";
echo "   Usuario: " . (getenv('DB_USER') ?: 'root') . "\n";
echo "   Almacén ID: " . (defined('LOCAL_ALMACEN_ID') ? LOCAL_ALMACEN_ID : 1) . "\n\n";

// Intentar conexión
echo "🔄 Conectando...\n";

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    if ($conn) {
        echo "✅ CONEXIÓN EXITOSA\n\n";
        
        // Versión de MySQL
        $stmt = $conn->query("SELECT VERSION() as version");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "📊 MySQL Version: " . $result['version'] . "\n\n";
        
        // Contar tablas
        $stmt = $conn->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        echo "📁 Total de tablas: " . count($tables) . "\n";
        
        if (count($tables) > 0) {
            echo "   Tablas encontradas:\n";
            foreach ($tables as $table) {
                // Contar registros
                try {
                    $stmt = $conn->query("SELECT COUNT(*) as total FROM `$table`");
                    $result = $stmt->fetch(PDO::FETCH_ASSOC);
                    echo "   - $table (" . $result['total'] . " registros)\n";
                } catch (Exception $e) {
                    echo "   - $table (error al contar)\n";
                }
            }
        } else {
            echo "⚠️  No hay tablas. Ejecuta el script schema_completo.sql\n";
        }
        
        echo "\n✅ TODO FUNCIONANDO CORRECTAMENTE\n";
        exit(0);
        
    } else {
        echo "❌ ERROR: No se pudo establecer conexión\n";
        exit(1);
    }
    
} catch (Exception $e) {
    echo "❌ ERROR DE CONEXIÓN\n";
    echo "   Mensaje: " . $e->getMessage() . "\n\n";
    echo "🔧 POSIBLES SOLUCIONES:\n";
    echo "   1. Verifica que XAMPP/MySQL esté ejecutándose\n";
    echo "   2. Revisa las credenciales en el archivo .env\n";
    echo "   3. Asegúrate de que la base de datos exista\n";
    echo "   4. Verifica los permisos del usuario\n";
    exit(1);
}
?>
