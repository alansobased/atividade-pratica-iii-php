<?php
function usuarioCurtiu($usuarioId, $postId) {
    $conn = conectar();
    $sql = "SELECT COUNT(*) FROM curtidas WHERE usuario_id = ? AND post_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'ii', $usuarioId, $postId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_row($result);
    return $row[0] > 0;
}

function curtirPost($usuarioId, $postId) {
    $conn = conectar();
    $sql = "INSERT INTO curtidas (usuario_id, post_id) VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'ii', $usuarioId, $postId);
    mysqli_stmt_execute($stmt);
}

function descurtirPost($usuarioId, $postId) {
    $conn = conectar();
    $sql = "DELETE FROM curtidas WHERE usuario_id = ? AND post_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'ii', $usuarioId, $postId);
    mysqli_stmt_execute($stmt);
}

function contarCurtidasPost($postId) {
    $conn = conectar();
    $sql = "SELECT COUNT(*) FROM curtidas WHERE post_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $postId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_row($result);
    return $row[0];
}
?>