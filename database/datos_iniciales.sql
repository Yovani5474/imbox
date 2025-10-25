-- =====================================================
-- DATOS INICIALES - BASE DE DATOS
-- Sistema de Control de Almacén - Integrado
-- Solo datos de ejemplo y configuración inicial
-- =====================================================

USE control_almacen;

-- =====================================================
-- DATOS INICIALES - CATÁLOGOS
-- =====================================================

-- Insertar almacenes
INSERT IGNORE INTO almacenes (clave, nombre, ubicacion, tipo) VALUES
    ('ALM1', 'Almacén Corte', 'Planta A - Area de Corte', 'corte'),
    ('ALM2', 'Almacén Empaque', 'Planta B - Area de Empaque', 'empaque'),
    ('BOD1', 'Bodega General', 'Edificio Principal', 'bodega');

-- Insertar trabajadores iniciales
INSERT IGNORE INTO trabajadores (codigo, nombre, telefono, email, especialidad, nivel_experiencia) VALUES
    ('TRAB001', 'Carlos Costurero', '555-1001', 'carlos@taller.local', 'Costura', 'senior'),
    ('TRAB002', 'María Costurera', '555-1002', 'maria@taller.local', 'Costura', 'senior'),
    ('TRAB003', 'Ana Recepcionista', '555-1003', 'ana@almacen.local', 'Recepción', 'medio'),
    ('TRAB004', 'Luis Supervisor', '555-1004', 'luis@almacen.local', 'Supervisión', 'experto'),
    ('TRAB005', 'Pedro Cortador', '555-1005', 'pedro@taller.local', 'Corte', 'senior');

-- Insertar tipos de prenda
INSERT IGNORE INTO tipos_prenda (codigo, nombre, descripcion, categoria) VALUES
    ('CROP-D', 'Crop Dama', 'Crop top para dama', 'Dama'),
    ('POLO', 'Polo', 'Polo básico', 'Unisex'),
    ('CAMISETA', 'Camiseta', 'Camiseta básica', 'Unisex'),
    ('BLUSA', 'Blusa', 'Blusa para dama', 'Dama'),
    ('CAMISA', 'Camisa', 'Camisa formal', 'Caballero'),
    ('SUDADERA', 'Sudadera', 'Sudadera con capucha', 'Unisex'),
    ('PANTALON', 'Pantalón', 'Pantalón casual', 'Unisex');

-- Insertar encargados de taller
INSERT IGNORE INTO encargados_taller (codigo, nombre, telefono, especialidad) VALUES
    ('ENC001', 'Juan Pérez', '123456789', 'Confección'),
    ('ENC002', 'María García', '987654321', 'Acabados'),
    ('ENC003', 'Carlos López', '456789123', 'Control de Calidad');

-- Insertar recepcionistas
INSERT IGNORE INTO recepcionistas (codigo, nombre, telefono, almacen_id) VALUES
    ('REC001', 'Ana Rodríguez', '789123456', 2),
    ('REC002', 'Luis Martínez', '321654987', 2),
    ('REC003', 'Sofia Hernández', '654987321', 1);

-- Insertar proveedores
INSERT IGNORE INTO proveedores (codigo, nombre, telefono, email, ciudad, pais) VALUES
    ('PROV001', 'Textiles del Norte S.A.', '555-2001', 'ventas@textilesnorte.com', 'Monterrey', 'México'),
    ('PROV002', 'Telas Importadas CDMX', '555-2002', 'contacto@telasimport.com', 'Ciudad de México', 'México'),
    ('PROV003', 'Insumos Textiles Internacional', '555-2003', 'info@insumostextil.com', 'Guadalajara', 'México');

-- Insertar tipos de material
INSERT IGNORE INTO tipos_material (codigo, nombre, categoria, unidad_medida) VALUES
    ('TEL-ALG', 'Tela de Algodón', 'Telas', 'metros'),
    ('TEL-POL', 'Tela de Poliéster', 'Telas', 'metros'),
    ('TEL-MIX', 'Tela Mixta', 'Telas', 'metros'),
    ('HIL-001', 'Hilo de Coser', 'Insumos', 'piezas'),
    ('BOT-001', 'Botones', 'Insumos', 'piezas'),
    ('CRE-001', 'Cremalleras', 'Insumos', 'piezas');

-- =====================================================
-- USUARIOS DEL SISTEMA
-- =====================================================

-- Insertar usuario administrador por defecto (contraseña: admin123)
INSERT IGNORE INTO usuarios (username, password_hash, nombre_completo, email, rol) VALUES
    ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrador del Sistema', 'admin@sistema.local', 'admin'),
    ('supervisor1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Supervisor Almacén 1', 'supervisor1@sistema.local', 'supervisor'),
    ('supervisor2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Supervisor Almacén 2', 'supervisor2@sistema.local', 'supervisor');

-- =====================================================
-- FIN DE DATOS INICIALES
-- =====================================================

SELECT 'Datos iniciales insertados correctamente' AS Resultado;
