<?php
session_start();
require_once("includes/conexion.php");
require_once("procesar/menciones.php");

if (!isset($_GET['id'])) {
    die("Tema no especificado.");
}

$tema_id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT t.*, u.nombre AS autor_nombre, u.foto_perfil AS autor_foto_perfil FROM temas t JOIN usuarios u ON t.autor_id = u.id WHERE t.id = ?");
$stmt->bind_param("i", $tema_id);
$stmt->execute();
$tema = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$tema) {
    die("Tema no encontrado.");
}

$likesStmt = $conn->prepare("SELECT COUNT(*) AS total FROM likes WHERE tema_id = ?");
$likesStmt->bind_param("i", $tema_id);
$likesStmt->execute();
$likesResult = $likesStmt->get_result()->fetch_assoc();
$likesStmt->close();

$likesUsuariosStmt = $conn->prepare("SELECT u.nombre FROM likes l JOIN usuarios u ON l.usuario_id = u.id WHERE l.tema_id = ?");
$likesUsuariosStmt->bind_param("i", $tema_id);
$likesUsuariosStmt->execute();
$likesUsuariosResult = $likesUsuariosStmt->get_result();
$likesUsuariosStmt->close();

$yaDioLike = false;
if (isset($_SESSION['id'])) {
    $verificaStmt = $conn->prepare("SELECT id FROM likes WHERE tema_id = ? AND usuario_id = ?");
    $verificaStmt->bind_param("ii", $tema_id, $_SESSION['id']);
    $verificaStmt->execute();
    $verificaStmt->store_result();
    $yaDioLike = $verificaStmt->num_rows > 0;
    $verificaStmt->close();
}

$respuestas = $conn->prepare("SELECT r.*, u.nombre, u.foto_perfil AS respuesta_foto_perfil FROM respuestas r JOIN usuarios u ON r.autor_id = u.id WHERE r.tema_id = ? ORDER BY r.fecha ASC");
$respuestas->bind_param("i", $tema_id);
$respuestas->execute();
$lista_respuestas = $respuestas->get_result();
$respuestas->close();

$respuestasAgrupadas = [];
while ($r = $lista_respuestas->fetch_assoc()) {
    $respuestasAgrupadas[$r['respuesta_a']][] = $r;
}

$ruta_imagen = 'img/' . htmlspecialchars($tema['autor_foto_perfil']);
$imagen_final = (file_exists($ruta_imagen) && !empty($tema['autor_foto_perfil'])) ? $ruta_imagen : 'img/default-avatar.jpg';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <?php include("includes/header.php"); ?>
    <title><?php echo htmlspecialchars($tema['titulo']); ?></title>
    <link rel="stylesheet" href="css/background.css">
    <link rel="stylesheet" href="css/verTema.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="js/tema.js"></script>
    <script src="js/menciones.js"></script> 
    <script src="js/theme.js" defer></script>
</head>
<body class="body-verTema">
    <a href="foro.php" class="btn-volver">← Volver al foro</a>
    <div class="tema-container">
        <div class="tema-header">
            <img src="<?php echo $imagen_final; ?>" alt="Foto de perfil" class="foto-perfil">
            <div class="tema-info">
                <h2><?php echo htmlspecialchars($tema['titulo']); ?></h2>
                <div class="tema-meta">
                    <span class="tema-autor"><?php echo htmlspecialchars($tema['autor_nombre']); ?></span>
                    <span class="tema-fecha"><?php echo $tema['fecha']; ?></span>
                </div>
            </div>
        </div>
        
        <div class="tema-contenido">
            <p id="temaContenido"><?php echo nl2br(strip_tags($tema['contenido'], '<a><strong><em><u><br>')); ?></p>
            
            <?php if (!empty($tema['archivo'])): ?>
            <div class="archivos-adjuntos">
                <h4>Archivos adjuntos:</h4>
                <ul>
                    <?php
                    $archivos = explode(",", $tema['archivo']);
                    foreach ($archivos as $archivo) {
                        $archivo = trim($archivo);
                        $ruta = "uploads/" . htmlspecialchars($archivo);
                        if (file_exists($ruta)) {
                            $tipo = pathinfo($ruta, PATHINFO_EXTENSION);
                    ?>
                    <li>
                        <?php if (in_array($tipo, ['jpg', 'jpeg', 'png', 'gif'])): ?>
                            <img src='<?php echo $ruta; ?>' width='100' alt="Archivo adjunto">
                        <?php elseif ($tipo == "pdf"): ?>
                            <a href="verPDF.php?file=<?php echo urlencode($archivo); ?>" target="_blank">📄 Ver PDF</a>
                        <?php elseif (in_array($tipo, ['mp4', 'webm'])): ?>
                            <video width='200' controls><source src='<?php echo $ruta; ?>'></video>
                        <?php else: ?>
                            <a href='<?php echo $ruta; ?>' download>Descargar archivo</a>
                        <?php endif; ?>
                    </li>
                    <?php } else { ?>
                        <li>Archivo no encontrado: <?php echo htmlspecialchars($archivo); ?></li>
                    <?php } ?>
                    <?php } ?>
                </ul>
            </div>
            <?php endif; ?>
        </div>

        <div class="tema-acciones">
            <div class="acciones-container">
                <div class="likes-container">
                    <span class="likes-count" id="contadorLikes"><?php echo $likesResult['total']; ?> likes</span>
                    <button id="verLikesBtn">
                        <i class="fas fa-eye"></i>  </button>
 
                    <?php if (isset($_SESSION['id'])): ?>
                        <button id="botonLike" data-tema-id="<?php echo $tema_id; ?>" class="<?php echo $yaDioLike ? 'liked' : ''; ?>">
                            <i class="fas fa-heart"></i>
                        </button>
                    <?php endif; ?>
                    
                    <?php if (isset($_SESSION['id'])): ?>
                        <button id="botonCompartir" data-tema-id="<?php echo $tema_id; ?>">
                            <i class="fas fa-share"></i> Compartir
                        </button>
                    <?php endif; ?>
                </div>
                
                <?php if (isset($_SESSION['id']) && $_SESSION['id'] == $tema['autor_id']): ?>
                <div class="autor-acciones">
                    <button class="btn-editar-tema" data-tema-id="<?php echo $tema_id; ?>">
                        <i class="fas fa-edit"></i> Editar Tema
                    </button>
                    <button class="btn-eliminar-tema" data-tema-id="<?php echo $tema_id; ?>">
                        <i class="fas fa-trash-alt"></i> Eliminar Tema
                    </button>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <?php if (isset($_SESSION['id']) && $_SESSION['id'] == $tema['autor_id']): ?>
        <div id="formEditarTema" style="display:none;">
            <form action="procesar/editarTema.php" method="POST">
                <input type="hidden" name="tema_id" value="<?php echo $tema_id; ?>">
                <textarea name="nuevo_contenido" id="editarTemaContenido" required><?php echo htmlspecialchars($tema['contenido']); ?></textarea>
                <div class="form-acciones">
                    <button type="submit" class="btn-guardar">Guardar Cambios</button>
                    <button type="button" class="btn-cancelar">Cancelar</button>
                </div>
            </form>
        </div>
        <?php endif; ?>
    </div>
    
    <div id="likesModal" class="likes-modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h4>Usuarios que dieron like:</h4>
            <ul id="likesList">
                <?php while ($usuarioLike = $likesUsuariosResult->fetch_assoc()): ?>
                    <li><?php echo htmlspecialchars($usuarioLike['nombre']); ?></li>
                <?php endwhile; ?>
            </ul>
        </div>
    </div>

    <div class="respuestas-container">
        <h3>Respuestas</h3>
        <?php
        function mostrarRespuestas($respuesta_a, $nivel = 0, $tema_id, $respuestasAgrupadas, $conn) {
            if (isset($respuestasAgrupadas[$respuesta_a])) {
                foreach ($respuestasAgrupadas[$respuesta_a] as $r) {
                    $ruta_imagen = 'img/' . htmlspecialchars($r['respuesta_foto_perfil']);
                    $imagen_final = (file_exists($ruta_imagen) && !empty($r['respuesta_foto_perfil'])) ? $ruta_imagen : 'img/default-avatar.jpg';
                    
                    $likeRs = $conn->prepare("SELECT COUNT(*) AS total FROM likes_respuestas WHERE respuesta_id = ?");
                    $likeRs->bind_param("i", $r['id']);
                    $likeRs->execute();
                    $likesR = $likeRs->get_result()->fetch_assoc()['total'];
                    $likeRs->close();
                    
                    $yaDioLikeRespuesta = false;
                    if (isset($_SESSION['id'])) {
                        $verificaLikeR = $conn->prepare("SELECT id FROM likes_respuestas WHERE respuesta_id = ? AND usuario_id = ?");
                        $verificaLikeR->bind_param("ii", $r['id'], $_SESSION['id']);
                        $verificaLikeR->execute();
                        $verificaLikeR->store_result();
                        $yaDioLikeRespuesta = $verificaLikeR->num_rows > 0;
                        $verificaLikeR->close();
                    }
                    ?>
                    <div class="respuesta<?php echo $nivel > 0 ? ' respuesta-anidada' : ''; ?>" id="respuesta-<?php echo $r['id']; ?>" style="margin-left: <?php echo $nivel * 20; ?>px;">
                        <div class="respuesta-header">
                            <img src="<?php echo $imagen_final; ?>" alt="Foto de perfil" class="respuesta-foto">
                            <div class="respuesta-info">
                                <span class="respuesta-autor"><?php echo htmlspecialchars($r['nombre']); ?></span>
                                <span class="respuesta-fecha"><?php echo $r['fecha']; ?></span>
                            </div>
                        </div>
                        <div class="respuesta-contenido"><?php echo nl2br(strip_tags($r['contenido'], '<a><strong><em><u><br>')); ?></div>
                        
                        <div class="respuesta-acciones">
                            <span class="likes-respuesta" id="contadorLikesRespuesta<?php echo $r['id']; ?>"><?php echo $likesR; ?> likes</span>
                            
                            <?php if (isset($_SESSION['id'])): ?>
                                <button class="botonLikeRespuesta<?php echo $yaDioLikeRespuesta ? ' liked' : ''; ?>" data-respuesta-id="<?php echo $r['id']; ?>">
                                    <i class="fas fa-heart"></i>
                                </button>
                                <button class="btn-responder" data-id="<?php echo $r['id']; ?>">
                                    <i class="fas fa-reply"></i> Responder
                                </button>
                                <?php if ($_SESSION['id'] == $r['autor_id']): ?>
                                    <button class="btn-editar" data-id="<?php echo $r['id']; ?>">
                                        <i class="fas fa-edit"></i> Editar
                                    </button>
                                    <button class="btn-eliminar-respuesta" data-id="<?php echo $r['id']; ?>">
                                        <i class="fas fa-trash-alt"></i> Eliminar
                                    </button>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                        
                        <?php if (isset($_SESSION['id']) && $_SESSION['id'] == $r['autor_id']): ?>
                            <div id="formEditarRespuesta<?php echo $r['id']; ?>" style="display:none;">
                                <form action="procesar/editarRespuesta.php" method="POST">
                                    <input type="hidden" name="id_respuesta" value="<?php echo $r['id']; ?>">
                                    <textarea name="nuevo_contenido" required><?php echo htmlspecialchars($r['contenido']); ?></textarea>
                                    <div class="form-acciones">
                                        <button type="submit" class="btn-guardar">Guardar</button>
                                        <button type="button" class="btn-cancelar" data-respuesta-id="<?php echo $r['id']; ?>">Cancelar</button>
                                    </div>
                                </form>
                            </div>
                        <?php endif; ?>
                        
                        <div class="form-respuesta-container" style="display:none;">
                            <form action="procesar/responderTema.php" method="POST" class="form-respuesta">
                                <input type="hidden" name="tema_id" value="<?php echo $tema_id; ?>">
                                <input type="hidden" name="respuesta_a" value="<?php echo $r['id']; ?>">
                                <textarea name="contenido" placeholder="Escribe tu respuesta..." required></textarea>
                                <div class="form-acciones">
                                    <button type="submit" class="btn-publicar">Publicar</button>
                                    <button type="button" class="btn-cancelar-respuesta">Cancelar</button>
                                </div>
                            </form>
                        </div>
                    <?php
                    mostrarRespuestas($r['id'], $nivel + 1, $tema_id, $respuestasAgrupadas, $conn);
                    echo '</div>';
                }
            }
        }
        
        mostrarRespuestas(NULL, 0, $tema_id, $respuestasAgrupadas, $conn);
        ?>
    </div>
    
    <div class="nueva-respuesta">
        <h3>Responder al tema</h3>
        <?php if (isset($_SESSION['id'])): ?>
            <form action="procesar/responderTema.php" method="POST" class="form-respuesta-principal">
                <input type="hidden" name="tema_id" value="<?php echo $tema_id; ?>">
                <textarea name="contenido" placeholder="Escribe tu respuesta..." required></textarea>
                <button type="submit" class="btn-publicar">Publicar Respuesta</button>
            </form>
        <?php else: ?>
            <p class="login-message"><a href="login.php">Inicia sesión</a> para responder.</p>
        <?php endif; ?>
    </div>
</body>
</html>