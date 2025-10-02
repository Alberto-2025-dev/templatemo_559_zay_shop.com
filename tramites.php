    <?php
// ====================================================================
// MÓDULO: CATALOGO DE TRÁMITES (VISTA PRINCIPAL) - DISEÑO VANGUARDISTA
// ====================================================================

// 1. INCLUSIÓN DE LA CONEXIÓN Y FUNCIONES
include 'db_helper.php'; 

// 2. CONSULTA DE DATOS DEL CATÁLOGO
$sql_tramites = "SELECT 
                    t.id_tramite, t.nombre_tramite, t.descripcion, t.costo, 
                    a.nombre_area, 
                    COALESCE(t.icono_fa, 'fa-file-alt') AS icono_fa_clase 
                FROM tramites t
                INNER JOIN areas_responsables a ON t.id_area = a.id_area
                ORDER BY a.nombre_area, t.nombre_tramite";
                  $resultado_tramites = $conexion->query($sql_tramites);

// Consulta de FAQ (se mantuvo la llamada original)
// Asumiendo que obtener_faqs está definido en db_helper.php
// $resultado_faq = obtener_faqs($conexion); 
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <title>Trámites Municipales - San Juan Xiutetelco</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="apple-touch-icon" href="assets/img/apple-icon.png">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">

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
        }
        
        body { 
            font-family: 'Open Sans', sans-serif;
            color: var(--color-texto-principal); 
            background-color: var(--color-fondo-claro); /* Fondo claro general */
            line-height: 1.6;
        } 
        
        /* Navbar - Usando color profundo */
        .navbar.bg-dark {
            background-color: var(--color-profundo) !important; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .navbar-brand.text-primary {
            color: var(--color-acento) !important; /* Marca en Naranja Vibrante */
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: 1.7rem;
            letter-spacing: -0.5px;
        }
        
        /* Navbar Links - Efecto de subrayado en Naranja Vibrante */
        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            font-weight: 600;
            margin: 0 10px;
            position: relative;
            transition: color 0.3s ease;
        }
        .navbar-nav .nav-link::after { 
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
        
        /* Reloj y Nav Top */
        .clock-container { color: white; font-size: 0.9rem; margin-right: 15px; display: flex; align-items: center; }
        .navbar-light .navbar-sm-brand { color: #f8f9fa !important; }

        /* HEADER / TÍTULO PRINCIPAL */
        .page-header-title { 
            color: var(--color-texto-principal); 
            font-family: 'Montserrat', sans-serif;
            font-weight: 800; 
            font-size: 2.8rem;
            margin-bottom: 20px; 
        }
        .text-secondary {
            color: var(--color-texto-secundario) !important;
            font-size: 1.1rem;
        }

        /* BARRA DE BÚSQUEDA */
        #search-input {
            border: 2px solid #e9ecef;
            border-right: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            font-size: 1.1rem;
            height: calc(2.25rem + 18px); /* Ajuste de altura */
            border-radius: 12px 0 0 12px !important;
        }
        .input-group-text.btn-primary {
            background-color: var(--color-principal) !important;
            border-color: var(--color-principal) !important;
            border-radius: 0 12px 12px 0 !important;
            transition: background-color 0.3s ease;
        }
        .input-group-text.btn-primary:hover {
            background-color: var(--color-profundo) !important;
        }

        /* CARD DE TRÁMITE */
        .tramite-card { 
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08); 
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1); /* Transición más suave */
            border-radius: 15px;
            background-color: var(--color-fondo-seccion);
        }
        .tramite-card:hover { 
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15); 
            transform: translateY(-8px); 
            border: 1px solid var(--color-acento); /* Borde de acento al pasar el ratón */
        }
        .icon-tramite { 
            font-size: 2.8rem; 
            color: var(--color-acento); /* Ícono en color vibrante */
            width: 55px; 
            height: 55px;
            background-color: #ffeae8; /* Fondo muy claro para el ícono */
            border-radius: 50%; /* Icono circular */
            margin-right: 18px;
            line-height: 55px;
            text-align: center;
        }
        
        /* TÍTULO DEL TRÁMITE */
        .card-title-tramite { 
            font-family: 'Montserrat', sans-serif;
            font-size: 1.25rem; 
            font-weight: 700; 
            color: var(--color-texto-principal);
            line-height: 1.3;
        }
        
        /* DESCRIPCIÓN */
        .card-text-description { 
            color: var(--color-texto-secundario); 
            font-size: 1rem; 
            min-height: 50px; 
            margin-top: 15px; 
            margin-bottom: 20px; 
        }
        
        .badge-area { 
            background-color: var(--color-principal); 
            color: white; 
            font-size: 0.8rem;
            font-weight: 600; 
            padding: 0.5em 0.8em; 
            border-radius: 6px; 
            display: inline-block;
            margin-top: 8px;
        }

        /* Botón de Acción */
        .btn-primary { 
            background-color: var(--color-principal) !important; 
            border-color: var(--color-principal) !important;
            font-weight: 700;
            border-radius: 8px;
            padding: 10px 15px;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: var(--color-acento) !important;
            border-color: var(--color-acento) !important;
            box-shadow: 0 4px 10px rgba(255,111,97,0.4);
        }
        
        /* Footer */
        footer.bg-dark {
            background-color: var(--color-profundo) !important;
            border-top: 5px solid var(--color-acento); /* Acento en el footer */
            padding-top: 30px;
            padding-bottom: 20px;
        }
        footer .w-100.bg-black {
            background-color: transparent !important;
        }
        footer p {
            color: rgba(255, 255, 255, 0.7) !important;
            font-size: 0.95rem;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-dark navbar-light d-none d-lg-block" id="templatemo_nav_top">
        <div class="container text-light">
            <div class="w-100 d-flex justify-content-between">
                <div>
                    <i class="fa fa-envelope mx-2"></i>
                    <a class="navbar-sm-brand text-light text-decoration-none" href="mailto:presidencia@xiutetelco.gob.mx">presidencia@xiutetelco.gob.mx</a>
                    <i class="fa fa-phone mx-2"></i>
                    <a class="navbar-sm-brand text-light text-decoration-none" href="tel:226-318-20-30">226-318-20-30</a>
                </div>
            </div>
        </div>
    </nav>
    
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
                <div class="clock-container" id="clock"></div>
            </div>
        </div>
    </nav>
    <script>
        function updateClock() {
            const now = new Date();
            const days = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
            const day = days[now.getDay()];
            const date = now.toLocaleDateString();
            let hours = now.getHours();
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            const ampm = hours >= 12 ? 'PM' : 'AM';
            hours = hours % 12 || 12;
            document.getElementById('clock').innerHTML = `<i class="far fa-clock me-1"></i> ${day}, ${date} - ${hours}:${minutes}:${seconds} ${ampm}`;
        }
        setInterval(updateClock, 1000);
        updateClock();
    </script>


    <section class="py-5" style="background-color: var(--color-fondo-seccion);">
        <div class="container">
            <div class="row text-center py-3">
                <div class="col-lg-12 m-auto">
                    <h1 class="h1 page-header-title">Catálogo Oficial de Trámites y Servicios</h1>
                    <p class="text-secondary">
                        Encuentra toda la información necesaria para realizar tus gestiones con el Ayuntamiento.
                    </p>
                </div>
            </div>

            <div class="row mb-5">
                <div class="col-md-8 mx-auto">
                    <div class="input-group input-group-lg">
                        <input type="text" class="form-control" id="search-input" placeholder="Buscar por nombre del trámite o dependencia...">
                        <button type="button" class="input-group-text btn-primary text-light">
                            <i class="fa fa-fw fa-search text-white"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="row" id="tramites-list">
                <?php 
                if ($resultado_tramites && $resultado_tramites->num_rows > 0): 
                    while($tramite = $resultado_tramites->fetch_assoc()):
                ?>
                <div class="col-12 col-md-6 col-lg-4 mb-4 tramites-item" 
                    data-search-terms="<?php echo strtolower(htmlspecialchars($tramite['nombre_tramite'] . ' ' . $tramite['nombre_area'])); ?>">
                    
                    <div class="card h-100 tramite-card p-3">
                        <div class="card-body d-flex flex-column justify-content-between p-3">
                            
                            <div class="card-header-info clearfix">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fas <?php echo htmlspecialchars($tramite['icono_fa_clase']); ?> icon-tramite"></i>
                                    <div>
                                        <h5 class="card-title card-title-tramite"><?php echo htmlspecialchars($tramite['nombre_tramite']); ?></h5>
                                        <span class="badge badge-area"><i class="fas fa-building me-1"></i> <?php echo htmlspecialchars($tramite['nombre_area']); ?></span>
                                    </div>
                                </div>
                            </div>
                            
                            <p class="card-text card-text-description">
                                <?php 
                                    $desc = htmlspecialchars($tramite['descripcion']);
                                    // Limita la descripción a 90 caracteres
                                    echo mb_substr($desc, 0, 90) . (mb_strlen($tramite['descripcion']) > 90 ? '...' : ''); 
                                ?>
                            </p>

                            <div class="mt-auto pt-3 border-top">
                                <a href="detalle_tramite.php?id=<?php echo $tramite['id_tramite']; ?>" class="btn btn-primary fw-bold w-100">
                                    Ver Requisitos y Pasos <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php 
                    endwhile; 
                else: 
                ?>
                    <div class="col-12">
                        <div class="alert alert-warning text-center">No se encontraron trámites registrados en la base de datos.</div>
                    </div>
                <?php 
                endif; 
                ?>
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
    <script src="assets/js/templatemo.js"></script>
    <script src="assets/js/custom.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('search-input');
            const tramites = document.querySelectorAll('.tramites-item');
            
            searchInput.addEventListener('keyup', function() {
                const query = this.value.toLowerCase().trim();
                tramites.forEach(item => {
                    const searchTerms = item.getAttribute('data-search-terms');
                    const isVisible = (searchTerms.includes(query) || query === '');
                    item.style.display = isVisible ? 'block' : 'none'; 
                });
            });
        });
    </script>
</body>
</html>
<?php 
// 3. CERRAR CONEXIÓN
if (isset($conexion) && $conexion instanceof mysqli) {
    $conexion->close();
}
?>  