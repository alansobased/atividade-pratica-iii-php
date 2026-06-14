<?php
function usuarioSegue($seguidorId, $seguindoId) {
    $conn = conectar();
    $sql = "SELECT COUNT(*) FROM seguidores WHERE seguidor_id = ? AND seguindo_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'ii', $seguidorId, $seguindoId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_row($result);
    return $row[0] > 0;
}

function seguir($seguidorId, $seguindoId) {
    $conn = conectar();
    $sql = "INSERT INTO seguidores (seguidor_id, seguindo_id) VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'ii', $seguidorId, $seguindoId);
    mysqli_stmt_execute($stmt);
}

function deixarSeguir($seguidorId, $seguindoId) {
    $conn = conectar();
    $sql = "DELETE FROM seguidores WHERE seguidor_id = ? AND seguindo_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'ii', $seguidorId, $seguindoId);
    mysqli_stmt_execute($stmt);
}

function contarSeguidores($usuarioId) {
    $conn = conectar();
    $sql = "SELECT COUNT(*) FROM seguidores WHERE seguindo_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $usuarioId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_row($result);
    return $row[0];
}

function contarSeguindo($usuarioId) {
    $conn = conectar();
    $sql = "SELECT COUNT(*) FROM seguidores WHERE seguidor_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $usuarioId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_row($result);
    return $row[0];
}

function buscarUsuariosPorNomeOuUsername($termo, $excluirId = null) {
    $conn = conectar();
    $sql = "SELECT * FROM usuarios WHERE (nome LIKE ? OR username LIKE ?)";
    if ($excluirId) {
        $sql .= " AND id != ?";
    }
    $sql .= " ORDER BY nome LIMIT 20";
    
    $likeTermo = "%$termo%";
    if ($excluirId) {
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'ssi', $likeTermo, $likeTermo, $excluirId);
    } else {
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'ss', $likeTermo, $likeTermo);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>