<?php
// Prueba rápida de conexión (se mantiene compatible con la configuración central).
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/models/Conexion.php';
$db = Conexion::get();
echo "Conexión exitosa a la base de datos";
