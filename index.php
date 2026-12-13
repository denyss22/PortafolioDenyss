<?php
session_start();
$usuario = $_SESSION['usuario'] ?? null;

// Candado: sin sesión, los botones de PDF se ven bloqueados
$iconoPdf   = $usuario ? 'bx-download' : 'bx-lock-alt';
$clasePdf   = $usuario ? '' : ' bloqueado';
$tituloPdf  = $usuario ? 'Descargar PDF' : 'Inicia sesión para descargar';
$iconoVer   = $usuario ? 'bx-show' : 'bx-lock-alt';
$tituloVer  = $usuario ? 'Ver el currículum' : 'Inicia sesión para ver el currículum';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portafolio Web</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/sesion.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>
<body>
    <header class="navbar">
        <!-- Logo -->
        <a href="#" class="logo"> DD <span>Denyss Diaz</span> </a>
        <!-- Menu hamburguesa -->
        <button class="hamburguesa" id="btn-hambur" aria-label="Abrir menú"></button>
        <!-- Lista de navegacion (cada href debe coincidir EXACTO con el id de su sección) -->
        <ul class="navmenu" id="nav-menu">
            <li><a href="#inicio">Inicio</a></li>
            <li><a href="#sobre-mi">Sobre mi</a></li>
            <li><a href="#actividades">Actividades</a></li>
            <li><a href="#Habilidades">Habilidades</a></li>
            <li><a href="#contacto">Contacto</a></li>
            <li class="nav-sesion">
            <?php if ($usuario): ?>
                <div class="sesion-activa">
                    <span class="sesion-nombre"><i class="bx bx-user-check"></i> Hola, <?= htmlspecialchars(explode(' ', $usuario['nombre'])[0]) ?></span>
                    <?php if ((int)($usuario['id_rol'] ?? 0) === 1): ?>
                    <a class="btn-sesion btn-icono" href="sesion/admin.php" title="Panel de administrador" aria-label="Panel de administrador">
                        <i class="bx bx-table"></i><span class="btn-sesion-texto"></span>
                    </a>
                    <?php endif; ?>
                    <a class="btn-sesion btn-icono" href="sesion/destruirsesion.php" title="Cerrar sesión" aria-label="Cerrar sesión">
                        <i class="bx bx-log-out"></i><span class="btn-sesion-texto"></span>
                    </a>
                </div>
            <?php else: ?>
                <a class="btn-sesion btn-icono" href="sesion/formularios.php" title="Iniciar sesión o registrarse" aria-label="Iniciar sesión o registrarse">
                    <i class="bx bx-user-circle"></i><span class="btn-sesion-texto"></span>
                </a>
            <?php endif; ?>
            </li>
        </ul>
    </header>

    <main>
        <!-- ================= INICIO ================= -->
        <section class="inicio" id="inicio">
            <div class="inicio-contenido">
                <p class="inicio-etiqueta">Portafolio personal</p>
                <h1>Hola, soy <span>Denyss</span></h1>
                <p class="inicio-texto">Soy estudiante de ingeniería en tecnologías de la información e innovación digital y me interesa base de datos, programación web. En este espacio comparto mis proyectos, actividades y todo lo que voy aprendiendo en el camino.</p>
                <a href="#curriculum" class="btn-inicio"> CV </a>
                <div class="inicio-redes">
                    <a href="https://www.instagram.com/denyss0105?srtk=MWdtM3I0ZmJpazRjeQ%3D%3D&utm_source=qr" target="_blank" rel="noopener noreferrer">
                        <i class="bx bxl-instagram"></i> Instagram
                    </a>
                    <a href="https://www.facebook.com/share/19tYjEo5q7/?mibextid=wwXIfr" target="_blank" rel="noopener noreferrer">
                        <i class="bx bxl-facebook"></i> Facebook
                    </a>
                    <a href="https://www.tiktok.com/@denyss2222?_r=1&_t=ZS-9As3vYnutxV" target="_blank" rel="noopener noreferrer">
                        <i class="bx bxl-tiktok"></i> Tiktok
                    </a>
                </div>
            </div>
            <div class="inicio-foto">
                <img src="Imagenes/IMG_0107.jpg" alt="Foto Denyss">
            </div>
        </section>

        <!-- ================= SOBRE MÍ ================= -->
        <section class="sobre-mi" id="sobre-mi">
            <div class="sobre-cabecera">
                <span class="sobre-numero">02</span>
                <p class="sobre-etiqueta">Capítulo 2</p>
                <h2>Sobre <span>mí</span></h2>
            </div>

            <div class="sobre-texto">
                <p>Nací el 1 de mayo de 2007 en Baja California y hoy tengo 19 años. Estudio Ingeniería en Tecnologías de la Información e Innovación Digital. Actualmente estoy cursando mi cuarto cuatrimestre. Me interesan la programación web, la inteligencia artificial, la ciberseguridad y las bases de datos, todavía estoy descubriendo hacia dónde quiero enfocar mi camino.</p>
                <p>En mi tiempo libre disfruto leer. Este año me puse la meta de leer 100 libros y, antes de que termine, ya llevo alrededor de 130. Mis historias favoritas son de fantasía, romance y novela juvenil.</p>
            </div>

            <div class="sobre-datos">
                <article class="dato">
                    <i class="bx bx-book-open"></i>
                    <h3>130 libros</h3>
                    <p>Mi meta de este año era 100 y ya la superé.</p>
                </article>
                <article class="dato">
                    <i class="bx bx-heart"></i>
                    <h3>Fantasía</h3>
                    <p>Mi género favorito, junto con el romance y la novela juvenil.</p>
                </article>
                <article class="dato">
                    <i class="bx bx-cake"></i>
                    <h3>1 de mayo</h3>
                    <p>Nací en 2007 en Baja California.</p>
                </article>
                <article class="dato">
                    <i class="bx bx-compass"></i>
                    <h3>Aún descubriendo</h3>
                    <p>Web, IA, ciberseguridad o bases de datos: todo me interesa.</p>
                </article>
            </div>
        </section>

        <!-- ================= ACTIVIDADES ================= -->
        <section class="actividades" id="actividades">
            <div class="actividades-cabecera">
                <span class="actividades-numero">03</span>
                <p class="actividades-etiqueta">Capítulo 3</p>
                <h2>Mis <span>actividades</span></h2>
            </div>

            <p class="actividades-intro">En este apartado presento algunos de los proyectos que he diseñado o en cuya creación he participado. Pasa el cursor (o toca) cada tarjeta para ver los detalles y descargar el PDF. Para ver o descargar los PDF necesitas iniciar sesión.</p>

            <div class="actividad-proyectos">

                <!-- PROYECTO 1: LOOKLY -->
                <article class="proyecto" tabindex="0">
                    <div class="proyecto-interior">
                        <div class="proyecto-frente">
                            <img src="Imagenes/Lookly.png" alt="Proyecto Lookly">
                            <div class="proyecto-titulo">
                                <span class="proyecto-tag">Proyecto 01</span>
                                <h3>Lookly</h3>
                                <span class="proyecto-giro"><i class="bx bx-revision"></i> Gira para ver más</span>
                            </div>
                        </div>
                        <div class="proyecto-reverso">
                            <span class="proyecto-tag">Proyecto 01</span>
                            <h3>Lookly</h3>
                            <p>El documento "Lookly" es el manual de usuario (versión 1.0, agosto de 2026) de un sistema de escritorio diseñado para la administración integral de salones de belleza. La aplicación, desarrollada para operar con una base de datos en Microsoft SQL Server, cuenta con dos tipos de perfiles: Cliente, que permite registrarse, consultar catálogos, agendar citas, comprar productos, gestionar un carrito y revisar el historial de compras; y Administrador, que habilita la gestión completa de servicios, productos, categorías, inventario, proveedores, directorio de clientes, así como el seguimiento de citas y ventas registradas. Asimismo, el manual detalla los requisitos del sistema, los pasos de instalación y una sección de solución de problemas frecuentes.</p>
                            <a href="descargar.php?archivo=lookly.pdf" target="_blank" rel="noopener" class="btn-descarga<?= $clasePdf ?>" title="<?= $tituloPdf ?>">
                                <i class="bx <?= $iconoPdf ?>"></i> Descargar PDF
                                <?php if (!$usuario): ?><small class="texto-aviso-btn">Inicia sesión</small><?php endif; ?>
                            </a>
                        </div>
                    </div>
                </article>

                <!-- PROYECTO 2: BIGBITE -->
                <article class="proyecto" tabindex="0">
                    <div class="proyecto-interior">
                        <div class="proyecto-frente">
                            <img src="Imagenes/IMG_4946.jpg" alt="Proyecto BigBite">
                            <div class="proyecto-titulo">
                                <span class="proyecto-tag">Proyecto 02</span>
                                <h3>BigBite</h3>
                                <span class="proyecto-giro"><i class="bx bx-revision"></i> Gira para ver más</span>
                            </div>
                        </div>
                        <div class="proyecto-reverso">
                            <span class="proyecto-tag">Proyecto 02</span>
                            <h3>BigBite</h3>
                            <p>El proyecto "Big Bite" es un sistema interactivo en PSeInt para un restaurante que permite pedir hamburguesas, hot dogs, refrescos y hacer reservaciones de forma continua. Utiliza un ciclo de repetición y estructuras de control para calcular el total a pagar y mostrar los precios hasta que el usuario finaliza su orden.</p>
                            <a href="descargar.php?archivo=Bigbite.pdf" download class="btn-descarga<?= $clasePdf ?>" title="<?= $tituloPdf ?>">
                                <i class="bx <?= $iconoPdf ?>"></i> Descargar PDF
                                <?php if (!$usuario): ?><small class="texto-aviso-btn">Inicia sesión</small><?php endif; ?>
                            </a>
                        </div>
                    </div>
                </article>

                <!-- PROYECTO 3: COMANDOS DE WINDOWS -->
                <article class="proyecto" tabindex="0">
                    <div class="proyecto-interior">
                        <div class="proyecto-frente">
                            <img src="Imagenes/IMG_8055.jpg" alt="Comandos de Windows">
                            <div class="proyecto-titulo">
                                <span class="proyecto-tag">Proyecto 03</span>
                                <h3>Comandos de Windows</h3>
                                <span class="proyecto-giro"><i class="bx bx-revision"></i> Gira para ver más</span>
                            </div>
                        </div>
                        <div class="proyecto-reverso">
                            <span class="proyecto-tag">Proyecto 03</span>
                            <h3>Comandos de Windows</h3>
                            <p>El trabajo práctico "Comandos de Windows" fue elaborado para la materia de Sistemas Operativos. Consiste en una guía detallada de ejercicios prácticos en la terminal de Windows que abarca la gestión básica de archivos y directorios, la administración avanzada de permisos de acceso con el comando icacls, y el empaquetamiento o compresión de archivos mediante herramientas como tar y formatos .zip.</p>
                            <a href="descargar.php?archivo=comandos-windows.pdf" download class="btn-descarga<?= $clasePdf ?>" title="<?= $tituloPdf ?>">
                                <i class="bx <?= $iconoPdf ?>"></i> Descargar PDF
                                <?php if (!$usuario): ?><small class="texto-aviso-btn">Inicia sesión</small><?php endif; ?>
                            </a>
                        </div>
                    </div>
                </article>

                <!-- PROYECTO 4: FITCENTER -->
                <article class="proyecto" tabindex="0">
                    <div class="proyecto-interior">
                        <div class="proyecto-frente">
                            <img src="Imagenes/IMG_0739.jpg" alt="Proyecto Fitcenter">
                            <div class="proyecto-titulo">
                                <span class="proyecto-tag">Proyecto 04</span>
                                <h3>Fitcenter</h3>
                                <span class="proyecto-giro"><i class="bx bx-revision"></i> Gira para ver más</span>
                            </div>
                        </div>
                        <div class="proyecto-reverso">
                            <span class="proyecto-tag">Proyecto 04</span>
                            <h3>Fitcenter</h3>
                            <p>El documento "FitCenter" es una evidencia de conocimiento para la materia de bases de datos. Presenta el diseño y la creación de una base de datos relacional en SQL para la administración de un gimnasio. El proyecto abarca cinco tablas interconectadas (Zonas_ADDS, Miembros_ADDS, Clases_ADDS, Sesiones_ADDS y Detalle_Sesione_Clases_ADDS), el establecimiento de llaves primarias y foráneas (incluyendo una llave compuesta), la aplicación de restricciones como CHECK, UNIQUE y DEFAULT, y el código SQL completo de la estructura.</p>
                            <a href="descargar.php?archivo=fitcenter.pdf" download class="btn-descarga<?= $clasePdf ?>" title="<?= $tituloPdf ?>">
                                <i class="bx <?= $iconoPdf ?>"></i> Descargar PDF
                                <?php if (!$usuario): ?><small class="texto-aviso-btn">Inicia sesión</small><?php endif; ?>
                            </a>
                        </div>
                    </div>
                </article>

                <!-- PROYECTO 5: CREACIÓN Y POBLACIÓN DE BASE DE DATOS -->
                <article class="proyecto" tabindex="0">
                    <div class="proyecto-interior">
                        <div class="proyecto-frente">
                            <img src="Imagenes/IMG_0740.jpg" alt="Creación y población de base de datos">
                            <div class="proyecto-titulo">
                                <span class="proyecto-tag">Proyecto 05</span>
                                <h3>Creación y población de base de datos</h3>
                                <span class="proyecto-giro"><i class="bx bx-revision"></i> Gira para ver más</span>
                            </div>
                        </div>
                        <div class="proyecto-reverso">
                            <span class="proyecto-tag">Proyecto 05</span>
                            <h3>Creación y población de base de datos</h3>
                            <p>El documento "Creación y población de base de datos" es una evidencia integradora de la materia de Base de Datos. Presenta el diseño e implementación de Lookly, una base de datos relacional para la administración de un negocio de servicios de belleza y venta de productos. El proyecto incluye diez tablas normalizadas, su poblamiento estratégico, operaciones de mantenimiento y control de transacciones (UPDATE y DELETE), además de un catálogo con quince consultas y reportes ejecutivos mediante SQL.</p>
                            <a href="descargar.php?archivo=creacion-base-datos.pdf" download class="btn-descarga<?= $clasePdf ?>" title="<?= $tituloPdf ?>">
                                <i class="bx <?= $iconoPdf ?>"></i> Descargar PDF
                                <?php if (!$usuario): ?><small class="texto-aviso-btn">Inicia sesión</small><?php endif; ?>
                            </a>
                        </div>
                    </div>
                </article>

            </div>

            <!-- ===== CURRICULUM VITAE ===== -->
            <div class="cv-bloque" id="curriculum">
                <div class="cv-icono"><i class="bx bx-file"></i></div>
                <div class="cv-texto">
                    <span class="proyecto-tag">Documento</span>
                    <h3>Curriculum Vitae</h3>
                    <p>Aquí puedes consultar mi currículum. Puedes verlo sin salir de la página o descargarlo en PDF.</p>
                    <div class="cv-botones">
                      <button type="button" class="btn-ver<?= $clasePdf ?>" id="btn-ver-cv" title="<?= $tituloVer ?>" data-pdf="descargar.php?archivo=curriculum.pdf">
                          <i class="bx <?= $iconoVer ?>"></i> Ver CV
                          <?php if (!$usuario): ?><small class="texto-aviso-btn">Inicia sesión</small><?php endif; ?>
                      </button>
                      <a href="descargar.php?archivo=curriculum.pdf" class="btn-descarga<?= $clasePdf ?>" title="<?= $tituloPdf ?>">
                          <i class="bx <?= $iconoPdf ?>"></i> Descargar PDF
                          <?php if (!$usuario): ?><small class="texto-aviso-btn">Inicia sesión</small><?php endif; ?>
                      </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= HABILIDADES (Capítulo 4) ================= -->
        <section class="Habilidades" id="Habilidades">
            <div class="hab-cabecera">
                <span class="hab-numero">04</span>
                <p class="hab-etiqueta">Capítulo 4</p>
                <h2>Mis <span>habilidades</span></h2>
            </div>

            <div class="hab-libro">

                <!-- Página izquierda -->
                <div class="hab-pagina">

                    <div class="hab-grupo">
                        <h3>Desarrollo Web</h3>
                        <ul class="hab-lista">
                            <li class="hab-item" style="--nivel: 85%">
                                <span class="hab-nombre">HTML</span>
                                <div class="hab-barra" role="progressbar" aria-label="HTML" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"><i></i></div>
                                <span class="hab-valor">85%</span>
                            </li>
                            <li class="hab-item" style="--nivel: 80%">
                                <span class="hab-nombre">CSS3</span>
                                <div class="hab-barra" role="progressbar" aria-label="CSS3" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"><i></i></div>
                                <span class="hab-valor">80%</span>
                            </li>
                            <li class="hab-item" style="--nivel: 70%">
                                <span class="hab-nombre">JavaScript Moderno</span>
                                <div class="hab-barra" role="progressbar" aria-label="JavaScript Moderno" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"><i></i></div>
                                <span class="hab-valor">70%</span>
                            </li>
                        </ul>
                    </div>

                    <div class="hab-grupo">
                        <h3>Bases de Datos</h3>
                        <ul class="hab-lista">
                            <li class="hab-item" style="--nivel: 80%">
                                <span class="hab-nombre">Bases de datos</span>
                                <div class="hab-barra" role="progressbar" aria-label="Bases de datos" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"><i></i></div>
                                <span class="hab-valor">80%</span>
                            </li>
                            <li class="hab-item" style="--nivel: 85%">
                                <span class="hab-nombre">SQL</span>
                                <div class="hab-barra" role="progressbar" aria-label="SQL" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"><i></i></div>
                                <span class="hab-valor">85%</span>
                            </li>
                        </ul>
                    </div>

                    <div class="hab-grupo">
                        <h3>Programación y Sistemas</h3>
                        <ul class="hab-lista">
                            <li class="hab-item" style="--nivel: 70%">
                                <span class="hab-nombre">Programación</span>
                                <div class="hab-barra" role="progressbar" aria-label="Programación" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"><i></i></div>
                                <span class="hab-valor">70%</span>
                            </li>
                            <li class="hab-item" style="--nivel: 85%">
                                <span class="hab-nombre">Sistemas y herramientas</span>
                                <div class="hab-barra" role="progressbar" aria-label="Sistemas y herramientas" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"><i></i></div>
                                <span class="hab-valor">85%</span>
                            </li>
                        </ul>
                    </div>

                </div>

                <!-- Página derecha -->
                <div class="hab-pagina">

                    <div class="hab-grupo">
                        <h3>Diseño e IA</h3>
                        <ul class="hab-lista">
                            <li class="hab-item" style="--nivel: 90%">
                                <span class="hab-nombre">Diseño</span>
                                <div class="hab-barra" role="progressbar" aria-label="Diseño" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"><i></i></div>
                                <span class="hab-valor">90%</span>
                            </li>
                            <li class="hab-item" style="--nivel: 90%">
                                <span class="hab-nombre">Inteligencia artificial</span>
                                <div class="hab-barra" role="progressbar" aria-label="Inteligencia artificial" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"><i></i></div>
                                <span class="hab-valor">90%</span>
                            </li>
                        </ul>
                    </div>

                    <div class="hab-grupo">
                        <h3>Idiomas</h3>
                        <ul class="hab-lista">
                            <li class="hab-item" style="--nivel: 90%">
                                <span class="hab-nombre">Inglés</span>
                                <div class="hab-barra" role="progressbar" aria-label="Inglés" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"><i></i></div>
                                <span class="hab-valor">90%</span>
                            </li>
                        </ul>
                    </div>

                    <div class="hab-grupo">
                        <h3>Habilidades Blandas</h3>
                        <ul class="hab-blandas">
                            <li><i class="bx bx-chat"></i> Comunicación efectiva</li>
                            <li><i class="bx bx-bulb"></i> Resolución de problemas</li>
                            <li><i class="bx bx-group"></i> Trabajo en equipo</li>
                            <li><i class="bx bx-trophy"></i> Liderazgo en proyectos</li>
                            <li><i class="bx bx-brain"></i> Pensamiento crítico</li>
                        </ul>
                    </div>

                </div>

            </div>
        </section>

        <!-- ================= CONTACTO (Capítulo 5) ================= -->
        <section class="contacto-seccion" id="contacto">
            <div class="contacto-cabecera">
                <span class="contacto-numero">05</span>
                <p class="contacto-etiqueta">Capítulo 5</p>
                <h2><span>Contacto</span></h2>
            </div>

            <p class="contacto-intro">¿Quieres escribirme o colaborar en un proyecto? Aquí encuentras cómo ubicarme y puedes enviarme un mensaje.</p>

            <div class="contacto-contenido">

                <!-- Columna izquierda: ubicación y redes -->
                <div class="contacto-info">
                    <h3 class="contacto-titulo">Ubicación</h3>
                    <ul class="contacto-lista">
                        <li>
                            <i class="bx bx-map"></i>
                            <div>
                                <span>Domicilio</span>
                                <p>Av. Gabriel Leyva Solano, Leopoldo sanchez celis, Angostura, Sinaloa.</p>
                            </div>
                        </li>
                        <li>
                            <i class="bx bx-envelope"></i>
                            <div>
                                <span>Email</span>
                                <a href="mailto:diazaryana33@gmail.com">diazaryana33@gmail.com</a>
                            </div>
                        </li>
                        <li>
                            <i class="bx bx-phone"></i>
                            <div>
                                <span>Celular</span>
                                <a href="tel:+526977298433">697 729 8433</a>
                            </div>
                        </li>
                    </ul>

                    <h3 class="contacto-titulo">Redes sociales</h3>
                    <div class="contacto-redes">
                        <a href="https://www.instagram.com/denyss0105?srtk=MWdtM3I0ZmJpazRjeQ%3D%3D&utm_source=qr" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="bx bxl-instagram"></i></a>
                        <a href="https://www.facebook.com/share/19tYjEo5q7/?mibextid=wwXIfr" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="bx bxl-facebook"></i></a>
                        <a href="https://www.tiktok.com/@denyss2222?_r=1&_t=ZS-9As3vYnutxV" target="_blank" rel="noopener noreferrer" aria-label="TikTok"><i class="bx bxl-tiktok"></i></a>
                    </div>
                </div>

                <!-- Columna derecha: formulario (Web3Forms) -->
                <form class="contacto-form" id="form-contacto" action="https://api.web3forms.com/submit" method="POST">
                    <div class="campo">
                        <label for="nombre">Nombre</label>
                        <input type="text" id="nombre" name="name" placeholder="Tu nombre" required>
                    </div>
                    <div class="campo">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="tucorreo@ejemplo.com" required>
                    </div>
                    <div class="campo">
                        <label for="asunto">Asunto</label>
                        <input type="text" id="asunto" name="subject" placeholder="¿De qué quieres hablar?" required>
                    </div>
                    <div class="campo">
                        <label for="mensaje">Mensaje</label>
                        <textarea id="mensaje" name="message" placeholder="Escribe aquí tu mensaje..." required></textarea>
                    </div>
                    <button type="submit" class="btn-enviar">Enviar <i class="bx bx-send"></i></button>
                    <p class="form-aviso" id="form-aviso" role="status"></p>

                    <!-- Campos ocultos al FINAL para no romper el diseño en columnas -->
                    <input type="hidden" name="access_key" value="8a200b5a-3a88-4223-86be-6bd66fceefa7">
                    <input type="hidden" name="from_name" value="Portafolio Web">
                    <input type="checkbox" name="botcheck" style="display:none;" tabindex="-1" autocomplete="off">
                </form>

            </div>
        </section>
    </main>

    <!-- Ventana para confirmar la descarga -->
    <div class="modal-descarga" id="modal-descarga" aria-hidden="true">
        <div class="modal-caja" role="dialog" aria-modal="true" aria-labelledby="modal-titulo">
            <div class="modal-icono"><i class="bx bx-download"></i></div>
            <h3 id="modal-titulo">¿Descargar este PDF?</h3>
            <p>Puedes cambiarle el nombre antes de guardarlo.</p>
            <label for="modal-nombre">Nombre del archivo</label>
            <div class="modal-campo">
                <input type="text" id="modal-nombre" autocomplete="off">
                <span>.pdf</span>
            </div>
            <div class="modal-botones">
                <button type="button" class="modal-cancelar" id="modal-cancelar">Cancelar</button>
                <button type="button" class="modal-aceptar" id="modal-aceptar">Descargar</button>
            </div>
        </div>
    </div>

    <!-- Visor del currículum (aparte de la ventana de descarga) -->
    <div class="visor-cv" id="visor-cv" aria-hidden="true">
        <div class="visor-caja" role="dialog" aria-modal="true" aria-label="Curriculum Vitae">
            <div class="visor-barra">
                <h3>Curriculum Vitae</h3>
                <div class="visor-acciones">
                    <a href="descargar.php?archivo=curriculum.pdf" target="_blank" rel="noopener" class="visor-enlace"><i class="bx bx-link-external"></i> Abrir en otra pestaña</a>
                    <button type="button" class="visor-cerrar" id="visor-cerrar" aria-label="Cerrar"><i class="bx bx-x"></i></button>
                </div>
            </div>
            <iframe id="visor-marco" title="Curriculum Vitae" src="about:blank"></iframe>
        </div>
    </div>

    <!-- ================= FOOTER ================= -->
    <footer class="footer">
        <div class="footer-contenido">

            <!-- Parte 1: Nombre, Correo y Redes sociales -->
            <div class="footer-columna">
                <a href="#inicio" class="footer-logo">DD <span>Denyss Diaz</span></a>
                <p class="footer-texto">Estudiante de ingeniería en tecnologías de la información e innovación digital.</p>
                <div class="footer-redes">
                    <a href="https://www.instagram.com/denyss0105?srtk=MWdtM3I0ZmJpazRjeQ%3D%3D&utm_source=qr" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="bx bxl-instagram"></i></a>
                    <a href="https://www.facebook.com/share/19tYjEo5q7/?mibextid=wwXIfr" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="bx bxl-facebook"></i></a>
                    <a href="https://www.tiktok.com/@denyss2222?_r=1&_t=ZS-9As3vYnutxV" target="_blank" rel="noopener noreferrer" aria-label="TikTok"><i class="bx bxl-tiktok"></i></a>
                </div>
            </div>

            <!-- Parte 2: Enlaces rápidos -->
            <nav class="footer-columna" aria-label="Menú del pie de página">
                <h3 class="footer-titulo">Enlaces rápidos</h3>
                <ul class="footer-menu">
                    <li><a href="#inicio">Inicio</a></li>
                    <li><a href="#sobre-mi">Sobre mí</a></li>
                    <li><a href="#actividades">Actividades</a></li>
                    <li><a href="#curriculum">Curriculum Vitae</a></li>
                    <li><a href="#Habilidades">Habilidades</a></li>
                    <li><a href="#contacto">Contacto</a></li>
                </ul>
            </nav>

            <!-- Parte 3: Mapa -->
            <div class="footer-columna">
                <h3 class="footer-titulo">Mapa</h3>
                <div class="footer-mapa">
                    <iframe
                        title="Mapa de ubicación"
                        src="https://www.google.com/maps?q=Leopoldo+Sanchez+Celis,+Angostura,+Sinaloa,+Mexico&output=embed"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen></iframe>
                </div>
                <p class="footer-ubicacion"><i class="bx bx-map"></i> Leopoldo Sánchez Celis, Angostura, Sinaloa</p>
            </div>

        </div>

        <!-- Franja inferior: © año y desarrollador -->
        <div class="footer-inferior">
            <p>© <span id="anio">2026</span> Denyss Diaz. Todos los derechos reservados.</p>
            <p>Desarrollado con <i class="bx bxs-heart"></i> por <strong>Denyss Diaz</strong></p>
        </div>
    </footer>

    <!-- Le dice al JS si hay sesión iniciada (el servidor igual protege los PDF) -->
    <script>window.SESION_ACTIVA = <?= $usuario ? 'true' : 'false' ?>;</script>
    <script src="Js/script.js"></script>
</body>
</html>