<?php

// Validar que la petición sea POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Validar y recuperar datos enviados por POST
    $nombre_completo = isset($_POST['nombre_completo']) ? htmlspecialchars($_POST['nombre_completo']) : '';
    $correo = isset($_POST['correo']) ? htmlspecialchars($_POST['correo']) : '';
    $telefono = isset($_POST['telefono']) ? htmlspecialchars($_POST['telefono']) : '';
    $fecha_nacimiento = isset($_POST['fecha_nacimiento']) ? htmlspecialchars($_POST['fecha_nacimiento']) : '';
    $genero = isset($_POST['genero']) ? htmlspecialchars($_POST['genero']) : '';
    
    $fecha_evento = isset($_POST['fecha_evento']) ? htmlspecialchars($_POST['fecha_evento']) : '';
    $tipo_entrada = isset($_POST['tipo_entrada']) ? htmlspecialchars($_POST['tipo_entrada']) : '';
    $preferencias_comida = isset($_POST['preferencias_comida']) ? $_POST['preferencias_comida'] : array();
    
    $nombre_usuario = isset($_POST['nombre_usuario']) ? htmlspecialchars($_POST['nombre_usuario']) : '';
    $contrasena = isset($_POST['contrasena']) ? $_POST['contrasena'] : '';
    $confirmar_contrasena = isset($_POST['confirmar_contrasena']) ? $_POST['confirmar_contrasena'] : '';
    
    $notificaciones_email = isset($_POST['notificaciones_email']) ? 'Sí' : 'No';
    $terminos = isset($_POST['terminos']) ? 'Aceptado' : 'No aceptado';
    
    $calificacion = isset($_POST['calificacion']) ? htmlspecialchars($_POST['calificacion']) : '';
    $comentarios = isset($_POST['comentarios']) ? htmlspecialchars($_POST['comentarios']) : '';
    
    // Procesar archivo adjunto
    $archivo_nombre = '';
    if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] == 0) {
        $archivo_nombre = htmlspecialchars($_FILES['archivo']['name']);
    }
    
    // Validaciones en el servidor
    $errores = array();
    
    // Validar campos obligatorios
    if (empty($nombre_completo)) {
        $errores[] = "El nombre completo es obligatorio";
    }
    
    if (empty($correo) || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo electrónico no es válido";
    }
    
    if (empty($telefono)) {
        $errores[] = "El número de teléfono es obligatorio";
    }
    
    if (empty($fecha_nacimiento)) {
        $errores[] = "La fecha de nacimiento es obligatoria";
    }
    
    if (empty($genero)) {
        $errores[] = "El género es obligatorio";
    }
    
    if (empty($fecha_evento)) {
        $errores[] = "La fecha del evento es obligatoria";
    }
    
    if (empty($tipo_entrada)) {
        $errores[] = "El tipo de entrada es obligatorio";
    }
    
    if (empty($nombre_usuario)) {
        $errores[] = "El nombre de usuario es obligatorio";
    }
    
    if (empty($contrasena)) {
        $errores[] = "La contraseña es obligatoria";
    }
    
    if ($contrasena !== $confirmar_contrasena) {
        $errores[] = "Las contraseñas no coinciden";
    }
    
    if ($terminos !== 'Aceptado') {
        $errores[] = "Debe aceptar los términos y condiciones";
    }
    
    // Validar calificación
    if (empty($calificacion) || $calificacion < 1 || $calificacion > 10) {
        $errores[] = "La calificación debe estar entre 1 y 10";
    }
    
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Recibo de Registro</title>
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <div class="container mt-5 mb-5">
            <?php if (count($errores) > 0): ?>
                <!-- Mostrar errores si existen -->
                <div class="alert alert-danger" role="alert">
                    <h4 class="alert-heading">¡Errores en el formulario!</h4>
                    <ul>
                        <?php foreach ($errores as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <hr>
                    <a href="javascript:history.back()" class="btn btn-danger">Volver al formulario</a>
                </div>
            <?php else: ?>
                <!-- Mostrar registro completado si no hay errores -->
                <div class="card">
                    <div class="card-header bg-success text-white text-center">
                        <h1>✓ Registro Completado</h1>
                    </div>
                    <div class="card-body">
                        <h3 class="mb-4 text-center">Recibo de Registro de Evento</h3>
                        
                        <!-- Información Personal -->
                        <div class="card mb-3">
                            <div class="card-header bg-primary text-white">
                                <h5>Información Personal</h5>
                            </div>
                            <div class="card-body">
                                <p><strong>Nombre completo:</strong> <?php echo $nombre_completo; ?></p>
                                <p><strong>Correo electrónico:</strong> <?php echo $correo; ?></p>
                                <p><strong>Número de teléfono:</strong> <?php echo $telefono; ?></p>
                                <p><strong>Fecha de nacimiento:</strong> <?php echo $fecha_nacimiento; ?></p>
                                <p><strong>Género:</strong> <?php echo $genero; ?></p>
                            </div>
                        </div>
                        
                        <!-- Información del Evento -->
                        <div class="card mb-3">
                            <div class="card-header bg-success text-white">
                                <h5>Información del Evento</h5>
                            </div>
                            <div class="card-body">
                                <p><strong>Fecha del evento:</strong> <?php echo $fecha_evento; ?></p>
                                <p><strong>Tipo de entrada:</strong> <?php echo $tipo_entrada; ?></p>
                                <p><strong>Preferencias de comida:</strong> 
                                    <?php 
                                    if (!empty($preferencias_comida)) {
                                        echo implode(', ', array_map('htmlspecialchars', $preferencias_comida));
                                    } else {
                                        echo 'Ninguna seleccionada';
                                    }
                                    ?>
                                </p>
                            </div>
                        </div>
                        
                        <!-- Información de Acceso -->
                        <div class="card mb-3">
                            <div class="card-header bg-warning text-dark">
                                <h5>Información de Acceso</h5>
                            </div>
                            <div class="card-body">
                                <p><strong>Nombre de usuario:</strong> <?php echo $nombre_usuario; ?></p>
                                <p><strong>Contraseña:</strong> ********** (oculta por seguridad)</p>
                            </div>
                        </div>
                        
                        <!-- Preferencias de Contacto -->
                        <div class="card mb-3">
                            <div class="card-header bg-info text-white">
                                <h5>Preferencias de Contacto</h5>
                            </div>
                            <div class="card-body">
                                <p><strong>Notificaciones por correo electrónico:</strong> <?php echo $notificaciones_email; ?></p>
                                <p><strong>Términos y condiciones:</strong> <?php echo $terminos; ?></p>
                            </div>
                        </div>
                        
                        <!-- Encuesta Adicional -->
                        <div class="card mb-3">
                            <div class="card-header bg-secondary text-white">
                                <h5>Encuesta Adicional</h5>
                            </div>
                            <div class="card-body">
                                <p><strong>Calificación de eventos anteriores:</strong> <?php echo $calificacion; ?>/10</p>
                                <p><strong>Comentarios adicionales:</strong></p>
                                <p><?php echo !empty($comentarios) ? nl2br($comentarios) : 'Sin comentarios'; ?></p>
                            </div>
                        </div>
                        
                        <!-- Archivo Adjunto -->
                        <div class="card mb-3">
                            <div class="card-header bg-dark text-white">
                                <h5>Archivo Adjunto</h5>
                            </div>
                            <div class="card-body">
                                <p><strong>Archivo:</strong> <?php echo !empty($archivo_nombre) ? $archivo_nombre : 'No se adjuntó ningún archivo'; ?></p>
                            </div>
                        </div>
                        
                        <div class="alert alert-success text-center" role="alert">
                            <p class="mb-0">Gracias por registrarse. Recibirá un correo de confirmación pronto.</p>
                        </div>
                        
                        <div class="text-center">
                            <a href="formulario_registro_evento.html" class="btn btn-primary">Volver al formulario</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
    <?php
} else {
    // Si no es una petición POST, redirigir al formulario
    header("Location: formulario_registro_evento.html");
    exit();
}
?>