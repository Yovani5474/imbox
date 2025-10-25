<?php
/**
 * Diagnóstico Simple de Conexión
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔍 Diagnóstico de Conexión</h1><hr>";

// Paso 1: Verificar extensión MySQL
echo "<h2>1️⃣ Verificar Extensión PDO MySQL</h2>";
if (extension_loaded('pdo_mysql')) {
    echo "<p style='color:green'>✅ Extensión PDO MySQL está cargada</p>";
} else {
    echo "<p style='color:red'>❌ Extensión PDO MySQL NO está disponible</p>";
    echo "<p>Edita php.ini y descomenta: extension=pdo_mysql</p>";
    exit;
}

// Paso 2: Leer credenciales desde .env o usar por defecto
echo "<h2>2️⃣ Configuración</h2>";
$host = 'localhost';
$dbname = 'control_almacen';
$username = 'root';
$password = '';

echo "<table border='1' cellpadding='8'>";
echo "<tr><th>Parámetro</th><th>Valor</th></tr>";
echo "<tr><td>Host</td><td>$host</td></tr>";
echo "<tr><td>Base de Datos</td><td>$dbname</td></tr>";
echo "<tr><td>Usuario</td><td>$username</td></tr>";
echo "<tr><td>Password</td><td>" . (empty($password) ? '(vacío)' : '****') . "</td></tr>";
echo "</table>";

// Paso 3: Probar conexión básica a MySQL
echo "<h2>3️⃣ Prueba de Conexión a MySQL</h2>";
try {
    $conn = new PDO(
        "mysql:host=$host",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "<p style='color:green'>✅ Conexión al servidor MySQL exitosa</p>";
    
    // Obtener versión
    $stmt = $conn->query("SELECT VERSION() as version");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p><strong>MySQL Version:</strong> " . $result['version'] . "</p>";
    
} catch(PDOException $e) {
    echo "<p style='color:red'>❌ ERROR al conectar con MySQL</p>";
    echo "<p><strong>Mensaje:</strong> " . $e->getMessage() . "</p>";
    echo "<h3>🔧 Soluciones:</h3>";
    echo "<ul>";
    echo "<li>Asegúrate de que XAMPP esté ejecutándose</li>";
    echo "<li>Inicia MySQL desde el panel de control de XAMPP</li>";
    echo "<li>Verifica el puerto (por defecto 3306)</li>";
    echo "</ul>";
    exit;
}

// Paso 4: Verificar si existe la base de datos
echo "<h2>4️⃣ Verificar Base de Datos</h2>";
try {
    $stmt = $conn->query("SHOW DATABASES LIKE '$dbname'");
    $exists = $stmt->fetch();
    
    if ($exists) {
        echo "<p style='color:green'>✅ La base de datos '$dbname' existe</p>";
        
        // Conectar a la base de datos específica
        $conn = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $username,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
        
        echo "<p style='color:green'>✅ Conexión a la base de datos exitosa</p>";
        
        // Listar tablas
        echo "<h2>5️⃣ Tablas en la Base de Datos</h2>";
        $stmt = $conn->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        if (count($tables) > 0) {
            echo "<p>Total de tablas: <strong>" . count($tables) . "</strong></p>";
            echo "<ul>";
            foreach ($tables as $table) {
                // Contar registros
                $stmt = $conn->query("SELECT COUNT(*) as total FROM `$table`");
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                echo "<li><strong>$table</strong>: " . $result['total'] . " registros</li>";
            }
            echo "</ul>";
        } else {
            echo "<p style='color:orange'>⚠️ No hay tablas en la base de datos</p>";
            echo "<p>Ejecuta el script SQL: <code>database/schema_completo.sql</code></p>";
        }
        
        echo "<hr><h2 style='color:green'>✅ CONEXIÓN EXITOSA</h2>";
        echo "<p style='background:#d4edda;padding:15px;border-radius:5px'>";
        echo "La base de datos está configurada correctamente y funcionando.";
        echo "</p>";
        
    } else {
        echo "<p style='color:red'>❌ La base de datos '$dbname' NO existe</p>";
        echo "<h3>🔧 Crear la base de datos:</h3>";
        echo "<p>Ejecuta este comando SQL:</p>";
        echo "<pre style='background:#f5f5f5;padding:10px;border-radius:5px'>";
        echo "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;\n";
        echo "USE $dbname;\n";
        echo "-- Luego ejecuta el archivo: database/schema_completo.sql";
        echo "</pre>";
        
        echo "<p><strong>Opciones:</strong></p>";
        echo "<ol>";
        echo "<li>Abre phpMyAdmin (http://localhost/phpmyadmin)</li>";
        echo "<li>Crea una nueva base de datos llamada '<strong>$dbname</strong>'</li>";
        echo "<li>Importa el archivo <code>database/schema_completo.sql</code></li>";
        echo "</ol>";
    }
    
} catch(PDOException $e) {
    echo "<p style='color:red'>❌ ERROR: " . $e->getMessage() . "</p>";
}

echo "<hr><p><em>Diagnóstico completado: " . date('Y-m-d H:i:s') . "</em></p>";
?>
