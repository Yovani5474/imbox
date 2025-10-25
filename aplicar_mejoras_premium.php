<?php
/**
 * Script para aplicar mejoras premium a todas las páginas UI
 */

// Estilo CSS premium unificado
$premium_css = <<<'CSS'
<style>
@keyframes gradientShift { 0%,100%{background-position:0% 50%} 50%{background-position:100% 50%} }
body { background: linear-gradient(-45deg, #FF8C00, #FFB84D, #FFA500, #FF9933) !important; background-size: 400% 400% !important; animation: gradientShift 15s ease infinite !important; position: relative; overflow-x: hidden; }
body::before, body::after { content: ''; position: fixed; width: 400px; height: 400px; border-radius: 50%; opacity: 0.1; z-index: 0; }
body::before { background: radial-gradient(circle, white, transparent); top: -200px; left: -200px; animation: float 20s ease-in-out infinite; }
body::after { background: radial-gradient(circle, white, transparent); bottom: -200px; right: -200px; animation: float 25s ease-in-out infinite reverse; }
@keyframes float { 0%,100%{transform:translate(0,0) scale(1)} 25%{transform:translate(50px,-50px) scale(1.1)} 50%{transform:translate(-30px,30px) scale(0.9)} 75%{transform:translate(40px,20px) scale(1.05)} }
@keyframes fadeInDown { from{opacity:0;transform:translateY(-30px)} to{opacity:1;transform:translateY(0)} }
@keyframes fadeInUp { from{opacity:0;transform:translateY(30px) scale(0.95)} to{opacity:1;transform:translateY(0) scale(1)} }
@keyframes logoFloat { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-8px)} }
@keyframes slideIn { from{opacity:0;transform:translateX(-20px)} to{opacity:1;transform:translateX(0)} }
.header-card, .welcome-card { animation: fadeInDown 0.6s ease-out !important; position: relative; z-index: 10; }
.stat-card { animation: fadeInUp 0.6s ease-out backwards !important; }
.stat-card:nth-child(1) { animation-delay: 0.1s !important; }
.stat-card:nth-child(2) { animation-delay: 0.2s !important; }
.stat-card:nth-child(3) { animation-delay: 0.3s !important; }
.stat-card:nth-child(4) { animation-delay: 0.4s !important; }
.table-card, .form-card { animation: fadeInUp 0.6s ease-out 0.4s backwards !important; }
tbody tr { animation: slideIn 0.4s ease-out backwards; }
tbody tr:nth-child(1) { animation-delay: 0.6s; }
tbody tr:nth-child(2) { animation-delay: 0.65s; }
tbody tr:nth-child(3) { animation-delay: 0.7s; }
tbody tr:nth-child(4) { animation-delay: 0.75s; }
tbody tr:nth-child(5) { animation-delay: 0.8s; }
tbody tr:nth-child(6) { animation-delay: 0.85s; }
tbody tr:nth-child(7) { animation-delay: 0.9s; }
tbody tr:nth-child(8) { animation-delay: 0.95s; }
tbody tr:nth-child(9) { animation-delay: 1s; }
tbody tr:nth-child(10) { animation-delay: 1.05s; }
::selection { background: #FF8C00; color: white; }
::-webkit-scrollbar { width: 10px; }
::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
::-webkit-scrollbar-thumb { background: linear-gradient(to bottom, #FF8C00, #FFA500); border-radius: 10px; }
::-webkit-scrollbar-thumb:hover { background: linear-gradient(to bottom, #E67E00, #FF8C00); }
</style>
CSS;

// Logo animado
$logo_animated = 'style="height:60px;margin-right:15px;filter:drop-shadow(0 3px 10px rgba(255,140,0,0.3));animation:logoFloat 3s ease-in-out infinite;"';

// Páginas a actualizar
$pages = [
    'historial.php',
    'reportes.php',
    'editar_transferencia.php',
    'control_entrada_almacen2.php',
    'ver_transferencia.php'
];

echo "🎨 APLICANDO MEJORAS PREMIUM A TODAS LAS PÁGINAS\n";
echo "================================================\n\n";

foreach ($pages as $page) {
    $filepath = __DIR__ . '/' . $page;
    
    if (!file_exists($filepath)) {
        echo "⚠️  $page - No existe, saltando...\n";
        continue;
    }
    
    echo "📄 Procesando: $page\n";
    
    $content = file_get_contents($filepath);
    
    // Agregar CSS premium antes de </head>
    if (strpos($content, 'gradientShift') === false) {
        $content = str_replace('</head>', $premium_css . "\n</head>", $content);
        echo "   ✅ CSS premium agregado\n";
    } else {
        echo "   ⏭️  CSS ya aplicado\n";
    }
    
    // Animar logo
    if (strpos($content, 'logoFloat') === false) {
        // Buscar img con logo.jpg
        $content = preg_replace(
            '/<img src="\/2\/img\/logo\.jpg" alt="[^"]*" style="height:\d+px;margin-right:\d+px;"/',
            '<img src="/2/img/logo.jpg" alt="logo IMBOX" ' . $logo_animated,
            $content
        );
        echo "   ✅ Logo animado\n";
    } else {
        echo "   ⏭️  Logo ya animado\n";
    }
    
    // Guardar cambios
    file_put_contents($filepath, $content);
    echo "   💾 Guardado\n\n";
}

echo "================================================\n";
echo "✨ ¡TODAS LAS PÁGINAS HAN SIDO MEJORADAS!\n";
echo "================================================\n";
echo "\n📊 RESUMEN:\n";
echo "   - Fondo con gradiente animado\n";
echo "   - Partículas flotantes\n";
echo "   - Logo con animación\n";
echo "   - Cards con entrada animada\n";
echo "   - Filas de tabla con slide-in\n";
echo "   - Scrollbar personalizado\n";
echo "   - Selección de texto naranja\n";
echo "\n🎉 ¡DISEÑO PREMIUM APLICADO A TODO EL ALMACÉN 2!\n";
?>
