<?php
function criarPost($usuarioId, $conteudo) {
    $conn = conectar();
    $sql = "INSERT INTO posts (usuario_id, conteudo) VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'is', $usuarioId, $conteudo);
    mysqli_stmt_execute($stmt);
    return mysqli_insert_id($conn);
}

function listarPostsFeed($usuarioId) {
    $conn = conectar();
    $sql = "SELECT p.*, u.nome, u.username, u.foto,
            (SELECT COUNT(*) FROM curtidas WHERE post_id = p.id) as total_curtidas,
            (SELECT COUNT(*) FROM curtidas WHERE post_id = p.id AND usuario_id = ?) as usuario_curtiu
            FROM posts p
            JOIN usuarios u ON p.usuario_id = u.id
            WHERE p.usuario_id = ? 
               OR p.usuario_id IN (SELECT seguindo_id FROM seguidores WHERE seguidor_id = ?)
            ORDER BY p.created_at DESC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'iii', $usuarioId, $usuarioId, $usuarioId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function listarPostsPorUsuario($usuarioId) {
    $conn = conectar();
    $sql = "SELECT p.*, u.nome, u.username, u.foto,
            (SELECT COUNT(*) FROM curtidas WHERE post_id = p.id) as total_curtidas
            FROM posts p
            JOIN usuarios u ON p.usuario_id = u.id
            WHERE p.usuario_id = ?
            ORDER BY p.created_at DESC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $usuarioId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>