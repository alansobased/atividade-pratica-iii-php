<?php
function buscarUsuarioPorEmail($email) {
    $conn = conectar();
    $sql = "SELECT * FROM usuarios WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

function buscarUsuarioPorUsername($username) {
    $conn = conectar();
    $sql = "SELECT * FROM usuarios WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

function buscarUsuarioPorId($id) {
    $conn = conectar();
    $sql = "SELECT * FROM usuarios WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

function criarUsuario($nome, $username, $email, $senhaHash, $dataNasc, $genero) {
    $conn = conectar();
    $sql = "INSERT INTO usuarios (nome, username, email, senha, data_nascimento, genero, foto) 
            VALUES (?, ?, ?, ?, ?, ?, 'padrao.png')";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'ssssss', $nome, $username, $email, $senhaHash, $dataNasc, $genero);
    mysqli_stmt_execute($stmt);
    return mysqli_insert_id($conn);
}

function atualizarFoto($id, $caminhoFoto) {
    $conn = conectar();
    $sql = "UPDATE usuarios SET foto = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'si', $caminhoFoto, $id);
    mysqli_stmt_execute($stmt);
}

function atualizarSenha($id, $novaSenhaHash) {
    $conn = conectar();
    $sql = "UPDATE usuarios SET senha = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'si', $novaSenhaHash, $id);
    mysqli_stmt_execute($stmt);
}

function atualizarPerfil($id, $nome, $username, $email, $dataNasc, $genero) {
    $conn = conectar();
    $sql = "UPDATE usuarios SET nome = ?, username = ?, email = ?, data_nascimento = ?, genero = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'sssssi', $nome, $username, $email, $dataNasc, $genero, $id);
    mysqli_stmt_execute($stmt);
}

function contarPostsUsuario($usuarioId) {
    $conn = conectar();
    $sql = "SELECT COUNT(*) FROM posts WHERE usuario_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $usuarioId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_row($result);
    return $row[0];
}

function usuarioEstaLogado() {
    return isset($_SESSION['usuario_id']);
}
?>