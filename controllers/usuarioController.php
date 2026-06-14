<?php
function executarMeuPerfil() {
    if (!usuarioEstaLogado()) {
        header('Location: index.php?rota=login');
        exit;
    }
    $usuarioId = $_SESSION['usuario_id'];
    $usuario = buscarUsuarioPorId($usuarioId);
    $erro = '';
    $sucesso = '';

    // editar o perfil
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editar_perfil'])) {
        $nome = trim($_POST['nome'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $dataNasc = $_POST['data_nascimento'] ?? '';
        $genero = $_POST['genero'] ?? '';

        if (empty($nome) || empty($username) || empty($email) || empty($dataNasc) || empty($genero)) {
            $erro = 'Todos os campos são obrigatórios.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erro = 'E-mail inválido.';
        } elseif ($email !== $usuario['email'] && buscarUsuarioPorEmail($email)) {
            $erro = 'E-mail já cadastrado por outro usuário.';
        } elseif ($username !== $usuario['username'] && buscarUsuarioPorUsername($username)) {
            $erro = 'Username já existe.';
        } else {
            atualizarPerfil($usuarioId, $nome, $username, $email, $dataNasc, $genero);
            $_SESSION['usuario_nome'] = $nome;
            $_SESSION['usuario_username'] = $username;
            $sucesso = 'Perfil atualizado com sucesso!';
            $usuario = buscarUsuarioPorId($usuarioId); // recarregar dados
        }
    }

    // trocar a senha
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['alterar_senha'])) {
        $senhaAtual = $_POST['senha_atual'] ?? '';
        $novaSenha = $_POST['nova_senha'] ?? '';
        $confirmar = $_POST['confirmar_senha'] ?? '';

        if (!password_verify($senhaAtual, $usuario['senha'])) {
            $erro = 'Senha atual incorreta.';
        } elseif (strlen($novaSenha) < 6 || !preg_match('/[A-Z]/', $novaSenha) || !preg_match('/[0-9]/', $novaSenha)) {
            $erro = 'Nova senha deve ter no mínimo 6 caracteres, 1 maiúscula e 1 número.';
        } elseif ($novaSenha !== $confirmar) {
            $erro = 'Confirmação de nova senha não coincide.';
        } else {
            $novaSenhaHash = password_hash($novaSenha, PASSWORD_DEFAULT);
            atualizarSenha($usuarioId, $novaSenhaHash);
            $sucesso = 'Senha alterada com sucesso!';
        }
    }

    // mudar de foto
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto'])) {
        $foto = $_FILES['foto'];
        $extensoes = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));
        if ($foto['error'] === UPLOAD_ERR_OK && in_array($ext, $extensoes) && $foto['size'] < 2 * 1024 * 1024) {
            $nomeArquivo = 'usuario_' . $usuarioId . '_' . time() . '.' . $ext;
            $destino = 'assets/uploads/' . $nomeArquivo;
            if (move_uploaded_file($foto['tmp_name'], $destino)) {
                atualizarFoto($usuarioId, $nomeArquivo);
                $_SESSION['usuario_foto'] = $nomeArquivo;
                $sucesso = 'Foto atualizada com sucesso!';
                $usuario = buscarUsuarioPorId($usuarioId);
            } else {
                $erro = 'Erro ao fazer upload da foto.';
            }
        } else {
            $erro = 'Formato inválido ou arquivo muito grande.';
        }
    }

    $seguidores = contarSeguidores($usuarioId);
    $seguindo = contarSeguindo($usuarioId);
    $postsCount = contarPostsUsuario($usuarioId);
    include 'views/meu_perfil.php';
}

function executarBuscarUsuarios() {
    if (!usuarioEstaLogado()) {
        header('Location: index.php?rota=login');
        exit;
    }
    $termo = '';
    $resultados = [];
    $erro = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buscar'])) {
        $termo = trim($_POST['termo'] ?? '');
        if (empty($termo)) {
            $erro = 'Digite um termo para busca.';
        } else {
            $resultados = buscarUsuariosPorNomeOuUsername($termo, $_SESSION['usuario_id']);
            if (empty($resultados)) {
                $erro = 'Nenhum usuário encontrado.';
            }
        }
    }
    include 'views/buscar_usuarios.php';
}

function executarPerfilUsuario($id) {
    if (!usuarioEstaLogado()) {
        header('Location: index.php?rota=login');
        exit;
    }
    $usuario = buscarUsuarioPorId($id);
    if (!$usuario) {
        header('Location: index.php?rota=feed');
        exit;
    }
    $usuarioLogadoId = $_SESSION['usuario_id'];
    $seguidores = contarSeguidores($id);
    $seguindo = contarSeguindo($id);
    $postsCount = contarPostsUsuario($id);
    $posts = listarPostsPorUsuario($id);
    $jaSegue = ($usuarioLogadoId != $id) ? usuarioSegue($usuarioLogadoId, $id) : false;

    // seguir/deixar seguir
    if (isset($_GET['seguir'])) {
        if ($usuarioLogadoId != $id) {
            if ($jaSegue) {
                deixarSeguir($usuarioLogadoId, $id);
            } else {
                seguir($usuarioLogadoId, $id);
            }
        }
        header("Location: index.php?rota=usuario&id=$id");
        exit;
    }

    include 'views/perfil_usuario.php';
}
?>