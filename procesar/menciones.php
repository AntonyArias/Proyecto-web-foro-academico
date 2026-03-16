<?php
function procesarMenciones($texto, $tema_id, $autor_id, $conn, $es_respuesta = false, $respuesta_id = null) {
    preg_match_all('/@([\w\-]+)/', $texto, $matches);
    
    if (!empty($matches[1])) {
        $usuarios_mencionados = array_unique($matches[1]);
        
        foreach ($usuarios_mencionados as $nombre_usuario) {
            $stmt = $conn->prepare("SELECT id FROM usuarios WHERE nombre = ? AND id != ?");
            $stmt->bind_param("si", $nombre_usuario, $autor_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $usuario = $result->fetch_assoc();
                $mensaje = "Has sido mencionado en un " . ($es_respuesta ? "comentario" : "tema");
                $origen_tipo = $es_respuesta ? 'respuesta' : 'tema';
                $origen_id = $es_respuesta ? $respuesta_id : $tema_id;
                
                $stmt = $conn->prepare("INSERT INTO notificaciones (usuario_id, tipo, origen_id, origen_tipo, mensaje) VALUES (?, 'mencion', ?, ?, ?)");
                $stmt->bind_param("iiss", $usuario['id'], $origen_id, $origen_tipo, $mensaje);
                $stmt->execute();
                $stmt->close();
            }
        }
    }
    
    return preg_replace_callback(
        '/@([\w\-]+)/',
        function($matches) use ($conn) {
            $stmt = $conn->prepare("SELECT id FROM usuarios WHERE nombre = ?");
            $stmt->bind_param("s", $matches[1]);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $usuario = $result->fetch_assoc();
                return '<a href="../perfil.php?id=' . $usuario['id'] . '" class="mencion" target="_blank">@' . $matches[1] . '</a>';
            }
            return $matches[0];
        },
        $texto
    );
}
?>