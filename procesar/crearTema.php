<?php
session_start();
require_once("../includes/conexion.php");
require_once("../procesar/menciones.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit();
}

$titulo = trim($_POST['titulo']);
$area = trim($_POST['area']);
$contenido = trim($_POST['contenido']);
$autor_id = $_SESSION['id'];

if (empty($titulo) || empty($area) || empty($contenido)) {
    die("Todos los campos son obligatorios");
}

$stmt = $conn->prepare("INSERT INTO temas (titulo, contenido, area, autor_id, fecha) VALUES (?, ?, ?, ?, NOW())");
$stmt->bind_param("sssi", $titulo, $contenido, $area, $autor_id);

if (!$stmt->execute()) {
    die("Error al crear el tema: " . $stmt->error);
}

$tema_id = $stmt->insert_id;
$stmt->close();

$archivosSubidos = [];
if (!empty($_FILES['archivo']['name'][0])) {
    $uploadDir = "../uploads/";
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileCount = min(count($_FILES['archivo']['name']), 5);
    for ($i = 0; $i < $fileCount; $i++) {
        if ($_FILES['archivo']['error'][$i] !== UPLOAD_ERR_OK) continue;

        $fileName = $_FILES['archivo']['name'][$i];
        $fileTmp = $_FILES['archivo']['tmp_name'][$i];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExts = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'mp4', 'webm'];

        if (in_array($fileExt, $allowedExts) && $_FILES['archivo']['size'][$i] <= 5242880) {
            $newFileName = uniqid('', true) . '.' . $fileExt;
            if (move_uploaded_file($fileTmp, $uploadDir . $newFileName)) {
                $archivosSubidos[] = $newFileName;

                if (tableExists($conn, 'archivos')) {
                    $tipo = in_array($fileExt, ['jpg','jpeg','png','gif']) ? 'imagen' : 
                           ($fileExt === 'pdf' ? 'pdf' : 'video');
                    $stmt = $conn->prepare("INSERT INTO archivos (tema_id, tipo, nombre_archivo) VALUES (?, ?, ?)");
                    $stmt->bind_param("iss", $tema_id, $tipo, $newFileName);
                    $stmt->execute();
                    $stmt->close();
                }
            }
        }
    }

    if (!empty($archivosSubidos)) {
        $archivosStr = implode(",", $archivosSubidos);
        $stmt = $conn->prepare("UPDATE temas SET archivo = ? WHERE id = ?");
        $stmt->bind_param("si", $archivosStr, $tema_id);
        $stmt->execute();
        $stmt->close();
    }
}

$contenido = procesarEnlaces($contenido);
$contenido = procesarMenciones($contenido, $tema_id, $autor_id, $conn);
$stmt = $conn->prepare("UPDATE temas SET contenido = ? WHERE id = ?");
$stmt->bind_param("si", $contenido, $tema_id);
$stmt->execute();
$stmt->close();

header("Location: ../verTema.php?id=" . $tema_id);
exit();

function tableExists($conn, $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    return $result->num_rows > 0;
}

function procesarEnlaces($texto) {
    $urlPattern = '/(?:(?:https?|ftp):\/\/|www\.)[^\s]+/i';
    
    $texto = preg_replace_callback($urlPattern, function($matches) {
        $url = $matches[0];
        
        if (!preg_match('/^https?:\/\//i', $url)) {
            $url = 'http://' . $url;
        }
        
        $urlSanitizada = filter_var($url, FILTER_SANITIZE_URL);
        
        if (filter_var($urlSanitizada, FILTER_VALIDATE_URL)) {
            return '<a href="' . htmlspecialchars($urlSanitizada, ENT_QUOTES) . '" target="_blank" rel="noopener noreferrer">' . htmlspecialchars($urlSanitizada) . '</a>';
        }
        
        return $matches[0];
    }, $texto);
    
    return $texto;
}
?>