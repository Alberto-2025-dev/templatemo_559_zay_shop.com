<?php
// ====================================================================
// MÓDULO: DETALLE DEL TRÁMITE (REQUISITOS Y PASOS) - DISEÑO VANGUARDISTA
// ====================================================================

// Asegúrate de que este archivo exista y contenga la lógica de conexión a la base de datos y las funciones:
// obtener_requisitos($id_tramite, $conexion) y obtener_pasos($id_tramite, $conexion).
include 'db_helper.php';

// 1. VALIDACIÓN DE ENTRADA
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: tramites.php");
    exit();
}

$id_tramite = (int)$_GET['id'];
$tramite_data = null;
$nombre_tramite = "Trámite Desconocido";

// 2. CONSULTA PRINCIPAL: Datos del Trámite (Usando consulta preparada)
$sql_detalle = "SELECT 
                    t.nombre_tramite, t.descripcion, t.costo, t.tiempo_respuesta_estimado,
                    a.nombre_area, a.horario_atencion, a.contacto, t.icono_fa
                FROM tramites t
                INNER JOIN areas_responsables a ON t.id_area = a.id_area
                WHERE t.id_tramite = ?";

$stmt = $conexion->prepare($sql_detalle);

if ($stmt) {
    $stmt->bind_param("i", $id_tramite);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if ($resultado->num_rows > 0) {
        $tramite_data = $resultado->fetch_assoc();
        $nombre_tramite = $tramite_data['nombre_tramite'];
    }
    $stmt->close();
}

// 3. OBTENER SUB-DATOS (Requisitos y Pasos)
$resultado_requisitos = obtener_requisitos($id_tramite, $conexion);
$resultado_pasos = obtener_pasos($id_tramite, $conexion);

// Si no se encontró el trámite, terminar la página con un error
if (!$tramite_data) {
    $conexion->close();
    die("<div style='text-align:center; padding: 50px; background-color: #f8f9fa; min-height: 100vh; display: flex; flex-direction: column; justify-content: center; align-items: center;'><h1 style='color: #dc3545; font-size: 3em;'>Error 404</h1><p style='font-size: 1.2em; color: #6c757d;'>El ID de trámite proporcionado no existe.</p><a href='tramites.php' class='btn btn-primary mt-4'>Volver al Catálogo</a></div>");
}

// 4. PREPARACIÓN DE DATOS PARA LA VISTA
$costo_display = ($tramite_data['costo'] > 0) ? "$" . number_format($tramite_data['costo'], 2) : "Gratuito";
$tiempo_display = htmlspecialchars($tramite_data['tiempo_respuesta_estimado']); 

$icono_clase = $tramite_data['icono_fa'] ?? 'fa-file-alt'; 
$icono_clase = htmlspecialchars($icono_clase);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title><?php echo $nombre_tramite; ?> - Detalle</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/templatemo.css">
    <link rel="stylesheet" href="assets/css/custom.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&family=Open+Sans:wght@400;600&display=swap">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    
    <style>
        /* ======================================= */
        /* ESTILOS DISEÑO "VANGUARDISTA" */
        /* ======================================= */
        :root {
            --color-principal: #1a5276; /* Azul Petróleo */
            --color-profundo: #0a192f; /* Azul Marino Oscuro (para nav, footer, etc.) */
            --color-acento: #ff6f61; /* Naranja Vibrante */
            --color-fondo-claro: #f8f9fa; /* Fondo gris claro general */
            --color-fondo-seccion: #ffffff; /* Fondo para cajas de contenido */
            --color-texto-principal: #2c3e50; /* Gris azulado oscuro para texto principal */
            --color-texto-secundario: #6c757d; /* Gris para texto secundario */
            --color-costo-negativo: #dc3545; /* Rojo para costo */
            --color-costo-positivo: #28a745; /* Verde para gratuito */
        }
        
        body { 
            font-family: 'Open Sans', sans-serif;
            color: var(--color-texto-principal); 
            background-color: var(--color-fondo-claro); 
            line-height: 1.6;
        } 

        /* Barra de Navegación */
        .navbar.bg-dark {
            background-color: var(--color-profundo) !important; 
            padding-top: 15px;
            padding-bottom: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .navbar-brand.text-primary {
            color: var(--color-acento) !important; 
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: 1.7rem;
            letter-spacing: -0.5px;
        }
        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            font-weight: 600;
            margin: 0 10px;
            position: relative;
            transition: color 0.3s ease;
        }
        .navbar-nav .nav-link::after { /* Efecto de subrayado */
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0%;
            height: 3px;
            background-color: var(--color-acento);
            transition: width 0.3s ease;
        }
        .navbar-nav .nav-link:hover, .nav-link.active-tramite {
            color: var(--color-acento) !important;
        }
        .navbar-nav .nav-link:hover::after, .nav-link.active-tramite::after {
            width: 100%;
        }


        /* Encabezado del Trámite */
        .header-tramite { 
            background: linear-gradient(to right, var(--color-principal), var(--color-profundo)); 
            padding: 70px 0; 
            color: white; 
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .header-tramite::before { /* Patrón geométrico sutil */
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg width="100%" height="100%" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" opacity="0.1"><rect x="0" y="0" width="10" height="10" fill="white"/><rect x="20" y="20" width="10" height="10" fill="white"/><rect x="40" y="40" width="10" height="10" fill="white"/><rect x="60" y="60" width="10" height="10" fill="white"/><rect x="80" y="80" width="10" height="10" fill="white"/></svg>') repeat;
            background-size: 50px;
            opacity: 0.05;
            z-index: 0;
        }
        .header-tramite .container { position: relative; z-index: 1; }

        .icon-header { 
            font-size: 5rem; 
            color: var(--color-acento); 
            margin-bottom: 20px; 
            display: block; /* Para centrarlo */
            text-shadow: 0 0 15px rgba(255,111,97,0.5); /* Sombra vibrante */
        }
        .header-tramite h1 {
            color: white !important; 
            font-family: 'Montserrat', sans-serif;
            font-weight: 800; 
            font-size: 3.5rem;
            margin-bottom: 15px;
            letter-spacing: -1px;
        }
        .header-tramite p.lead {
            color: rgba(255, 255, 255, 0.9) !important;
            font-size: 1.3rem;
            font-weight: 400;
        }
        .header-tramite p.lead i {
            color: var(--color-acento);
            margin-right: 8px;
        }

        /* Contenido Principal (Sección) */
        section.container.py-5 {
            background-color: var(--color-fondo-seccion); 
            border-radius: 15px;
            margin-top: -60px; /* Superposición mayor */
            position: relative;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15); /* Sombra más pronunciada */
            padding-top: 60px !important; 
            padding-bottom: 60px !important;
        }


        /* Títulos de Sección (Requisitos, Pasos) */
        .h3-section-title {
            font-family: 'Montserrat', sans-serif;
            color: var(--color-texto-principal) !important;
            font-weight: 700;
            font-size: 2.2rem;
            margin-bottom: 35px !important;
            position: relative;
            padding-bottom: 15px;
        }
        .h3-section-title::after { /* Subrayado moderno */
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px; /* Ancho fijo */
            height: 4px;
            background-color: var(--color-acento);
            border-radius: 2px;
        }
        
        /* Descripción General */
        p.text-justify {
            font-size: 1.15rem;
            line-height: 1.8;
            color: var(--color-texto-principal);
            margin-bottom: 40px;
        }

        /* Información Esencial (Tarjeta lateral) */
        .card-info-box { 
            border: none; 
            border-radius: 18px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.1);
            background: linear-gradient(145deg, var(--color-fondo-seccion), #f0f2f5); /* Degradado suave */
            padding: 35px !important;
        }
        .card-info-box h4 {
            font-family: 'Montserrat', sans-serif;
            color: var(--color-principal) !important;
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 35px !important;
        }
        .detail-info { 
            font-size: 1.1rem; 
            color: var(--color-texto-principal); 
            margin-bottom: 20px; 
            display: flex;
            align-items: center;
            font-weight: 600;
        }
        .detail-info i { 
            color: var(--color-acento); 
            margin-right: 15px; 
            font-size: 1.5em; 
            width: 30px; 
            text-align: center;
        }
        .detail-info strong {
            color: var(--color-texto-principal);
            font-weight: 700;
        }

        .detail-info.border-bottom {
            border-color: #e3e6e9 !important;
            padding-bottom: 20px !important;
        }
        
        /* Costo y Tiempo */
        .costo-display-value {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.25em;
            font-weight: 800;
            margin-left: auto; /* Empuja el valor a la derecha */
        }
        .costo-negativo {
            color: var(--color-costo-negativo) !important; 
        }
        .costo-positivo { 
            color: var(--color-costo-positivo) !important; 
        }
        
        /* Contacto del Área */
        .card-info-box h5 {
            font-family: 'Montserrat', sans-serif;
            color: var(--color-principal) !important;
            font-weight: 600;
            font-size: 1.4rem;
            margin-top: 40px !important;
            margin-bottom: 20px !important;
        }
        .card-info-box .p-3.border.rounded.bg-light {
            background-color: var(--color-fondo-claro) !important; 
            border: 1px solid #dcdfe3 !important;
            border-radius: 12px !important;
            padding: 25px !important;
        }
        .card-info-box .p-3.border.rounded.bg-light p {
            color: var(--color-texto-principal) !important;
            margin-bottom: 10px;
            font-size: 1.05rem;
        }
        .card-info-box .p-3.border.rounded.bg-light strong {
             color: var(--color-texto-principal);
             font-weight: 700;
        }

        /* Botón Volver */
        .btn-outline-primary {
            border-color: var(--color-acento) !important;
            color: var(--color-acento) !important;
            border-radius: 10px;
            padding: 14px 28px;
            font-weight: 700;
            font-size: 1.15rem;
            transition: all 0.3s ease;
            margin-top: 40px !important;
        }
        .btn-outline-primary:hover {
            background-color: var(--color-acento) !important;
            color: white !important;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255,111,97,0.4); 
        }
        .btn-primary { 
            background-color: var(--color-principal) !important;
            border-color: var(--color-principal) !important;
            color: white !important;
            border-radius: 10px;
            font-weight: 600;
            padding: 12px 25px;
        }

        /* REQUISITOS (¡Nuevo Diseño!) */
        .requisitos-list {
             padding-left: 0; 
             list-style: none; 
             margin-bottom: 40px;
        }
        .requisito-item { 
            background-color: var(--color-fondo-seccion);
            border: 1px solid #e3e6e9; /* Borde sutil */
            border-radius: 12px;
            padding: 20px 25px; 
            margin-bottom: 15px;
            display: flex;
            align-items: center; /* Centrar verticalmente */
            color: var(--color-texto-principal);
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: all 0.2s ease;
        }
        .requisito-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .requisito-item .fas.fa-check-circle {
            color: var(--color-acento); /* Ícono de verificación en Naranja */
            font-size: 1.4em;
            margin-right: 20px;
            flex-shrink: 0; 
        }
        .requisito-item .fw-bold {
            color: var(--color-texto-principal); 
            font-family: 'Open Sans', sans-serif;
            font-size: 1.05rem;
            flex-grow: 1; 
        }
        .requisito-item > div {
            flex-shrink: 0; 
            margin-left: 20px; 
            display: flex;
            gap: 12px; 
        }
        .badge-req { 
            font-size: 0.8rem; 
            padding: 0.6em 1em; 
            font-weight: 600;
            border-radius: 6px;
        }
        .badge-original {
            background-color: var(--color-acento) !important; 
            color: white !important; 
            box-shadow: 0 2px 8px rgba(255,111,97,0.3);
        }
        .badge.bg-secondary {
            background-color: #6c757d !important;
            color: white !important;
        }

        /* PASOS (¡Nuevo Diseño!) */
        .list-group-item.paso-item { 
            background-color: var(--color-fondo-seccion); 
            border: 1px solid #e3e6e9; 
            border-radius: 12px;
            margin-bottom: 20px; 
            padding: 25px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            position: relative; /* Para la línea vertical */
            margin-left: 20px; /* Para alinear con la línea */
            border-left: 5px solid var(--color-principal); /* Línea vertical del paso */
        }
        .list-group-item.paso-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        .list-group-item.paso-item .badge.bg-primary {
            background-color: var(--color-acento) !important; 
            color: white !important; 
            font-weight: 700;
            width: 35px; 
            height: 35px; 
            line-height: 35px;
            font-size: 1.1rem;
            flex-shrink: 0;
            position: absolute; /* Para posicionar el número fuera del recuadro */
            left: -20px; /* Mover a la izquierda del recuadro */
            top: 25px;
            border: 3px solid var(--color-fondo-seccion); /* Borde para que destaque */
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .list-group-item.paso-item .text-dark {
            color: var(--color-texto-principal) !important; 
            font-family: 'Open Sans', sans-serif;
            font-size: 1.15rem;
            line-height: 1.6;
            margin-left: 30px; /* Ajusta el texto al número de paso */
            font-weight: 600;
        }

        /* Footer */
        footer.bg-dark {
            background-color: var(--color-profundo) !important;
            border-top: 5px solid var(--color-acento);
            padding-top: 30px;
            padding-bottom: 20px;
        }
        footer .w-100.bg-black {
            background-color: transparent !important; /* No necesita un div de color negro */
        }
        footer p {
            color: rgba(255, 255, 255, 0.7) !important;
            font-size: 0.95rem;
        }
        
        /* Sticky Card */
        .sticky-top { top: 30px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand ms-3 text-primary fw-bold" href="index.html">San Juan Xiutetelco</a>
            <button class="navbar-toggler me-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
                <ul class="navbar-nav ms-3">
                    <li class="nav-item"><a class="nav-link" href="acerca de nosotros.html">Acerca de nosotros</a></li>
                    <li class="nav-item"><a class="nav-link active-tramite" href="tramites.php">Trámites</a></li>
                    <li class="nav-item"><a class="nav-link" href="contactos.html">Contactos</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="header-tramite">
        <div class="container">
            <i class="fas <?php echo $icono_clase; ?> icon-header"></i>
            <h1 class="h1 mb-1"><?php echo htmlspecialchars($nombre_tramite); ?></h1>
            <p class="lead mb-0"><i class="fas fa-building"></i> Dependencia: <?php echo htmlspecialchars($tramite_data['nombre_area']); ?></p>
        </div>
    </section>

    <section class="container py-5">
        <div class="row">
            <div class="col-lg-8">
                <h2 class="h3 mb-3 h3-section-title">Descripción General</h2>
                <p class="text-justify"><?php echo nl2br(htmlspecialchars($tramite_data['descripcion'])); ?></p>
                
                <hr class="my-5">

                <h2 class="h3 mb-3 h3-section-title">Requisitos del Trámite</h2>
                <?php if ($resultado_requisitos && $resultado_requisitos->num_rows > 0): ?>
                    <ul class="list-unstyled requisitos-list">
                        <?php while ($req = $resultado_requisitos->fetch_assoc()): ?>
                            <li class="requisito-item">
                                <i class="fas fa-check-circle"></i>
                                <span class="fw-bold me-md-3 mb-2 mb-md-0"><?php echo htmlspecialchars($req['descripcion_requisito']); ?></span>
                                <div class="text-md-end">
                                    <?php if ($req['es_original']): ?>
                                        <span class="badge badge-original badge-req"><i class="fas fa-copy me-1"></i> Original y Copia</span>
                                    <?php endif; ?>
                                    <?php if ($req['nombre_tipo']): ?>
                                        <span class="badge bg-secondary badge-req"><i class="fas fa-tag me-1"></i> <?php echo htmlspecialchars($req['nombre_tipo']); ?></span>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <div class="alert alert-info">No se han especificado requisitos para este trámite.</div>
                <?php endif; ?>

                <hr class="my-5">

                <h2 class="h3 mb-3 h3-section-title">Pasos a Seguir</h2>
                <?php if ($resultado_pasos && $resultado_pasos->num_rows > 0): ?>
                    <ul class="list-group list-group-flush">
                        <?php $paso_num = 1; while ($paso = $resultado_pasos->fetch_assoc()): ?>
                            <li class="list-group-item paso-item d-flex align-items-start">
                                <span class="badge bg-primary rounded-circle me-3 mt-1"><?php echo $paso_num++; ?></span>
                                <span class="text-dark"><?php echo htmlspecialchars($paso['descripcion_paso']); ?></span>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <div class="alert alert-info">La secuencia de pasos para este trámite no está detallada.</div>
                <?php endif; ?>
            </div>

            <div class="col-lg-4">
                <div class="card p-4 shadow-lg sticky-top card-info-box">
                    <h4 class="card-title text-center mb-4">Información Esencial</h4>
                    
                    <div class="detail-info border-bottom pb-3">
                        <i class="fas fa-money-bill-wave"></i> <strong>Costo:</strong> 
                        <span class="costo-display-value <?php echo ($tramite_data['costo'] > 0) ? 'costo-negativo' : 'costo-positivo'; ?>">
                            <?php echo $costo_display; ?>
                        </span>
                    </div>

                    <div class="detail-info pt-3">
                        <i class="fas fa-clock"></i> <strong>Tiempo Estimado:</strong> 
                        <span class="costo-display-value"><?php echo $tiempo_display; ?></span>
                    </div>

                    <h5 class="mt-4 mb-3"><i class="fas fa-phone-alt"></i> Contacto del Área</h5>
                    <div class="p-3 border rounded bg-light">
                        <p class="mb-1"><strong>Área:</strong> <?php echo htmlspecialchars($tramite_data['nombre_area']); ?></p>
                        <p class="mb-1"><strong>Horario:</strong> <?php echo htmlspecialchars($tramite_data['horario_atencion']); ?></p>
                        <p class="mb-0"><strong>Detalles:</strong> <?php echo htmlspecialchars($tramite_data['contacto']); ?></p>
                    </div>

                    <a href="tramites.php" class="btn btn-outline-primary mt-4 fw-bold w-100">
                        <i class="fas fa-arrow-left me-2"></i> Volver al Catálogo
                    </a>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-dark" id="tempaltemo_footer">
        <div class="w-100 py-3">
            <div class="container">
                <div class="row pt-2">
                    <div class="col-12">
                        <p class="text-center text-light">
                            Copyright &copy; 2025 Hecho por Luis Alberto Quiñones 
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <script src="assets/js/jquery-1.11.0.min.js"></script>
    <script src="assets/js/jquery-migrate-1.2.1.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php 
// Cerrar conexión
if (isset($conexion) && $conexion instanceof mysqli) {
    $conexion->close();
}
?>