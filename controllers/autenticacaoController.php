<?php
function executarLogin() {
    if (usuarioEstaLogado()) {
        header('Location: index.php?rota=feed');
        exit;
    }
    $erro = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['email'] ?? '';
        $senha = $_POST['senha'] ?? '';
        $usuario = buscarUsuarioPorEmail($email);
        if ($usuario && password_verify($senha, $usuario['senha'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_username'] = $usuario['username'];
            $_SESSION['usuario_foto'] = $usuario['foto'];
            header('Location: index.php?rota=feed');
            exit;
        } else {
            $erro = 'E-mail ou senha inválidos.';
        }
    }
    include 'views/login.php';
}

function executarCadastro() {
    if (usuarioEstaLogado()) {
        header('Location: index.php?rota=feed');
        exit;
    }
    $erro = '';
    $dados = [];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $dados = $_POST;
        $nome = trim($_POST['nome'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';
        $confirmar = $_POST['confirmar'] ?? '';
        $dataNasc = $_POST['data_nascimento'] ?? '';
        $genero = $_POST['genero'] ?? '';

        if (empty($nome) || empty($username) || empty($email) || empty($senha) || empty($dataNasc) || empty($genero)) {
            $erro = 'Todos os campos são obrigatórios.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erro = 'E-mail inválido.';
        } elseif (strlen($senha) < 6 || !preg_match('/[A-Z]/', $senha) || !preg_match('/[0-9]/', $senha)) {
            $erro = 'Senha deve ter no mínimo 6 caracteres, 1 letra maiúscula e 1 número.';
        } elseif ($senha !== $confirmar) {
            $erro = 'As senhas não coincidem.';
        } elseif (!in_array($genero, ['Feminino', 'Masculino', 'Outro'])) {
            $erro = 'Gênero inválido.';
        } elseif (buscarUsuarioPorEmail($email)) {
            $erro = 'E-mail já cadastrado.';
        } elseif (buscarUsuarioPorUsername($username)) {
            $erro = 'Username já existe.';
        } else {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            criarUsuario($nome, $username, $email, $senhaHash, $dataNasc, $genero);
            header('Location: index.php?rota=login');
            exit;
        }
    }
    include 'views/cadastro.php';
}

function executarLogout() {
    session_destroy();
    header('Location: index.php?rota=login');
    exit;
}
?>