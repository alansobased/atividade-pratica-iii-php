<?php
function executarFeed() {
    if (!usuarioEstaLogado()) {
        header('Location: index.php?rota=login');
        exit;
    }
    $usuarioId = $_SESSION['usuario_id'];
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['conteudo'])) {
        $conteudo = trim($_POST['conteudo']);
        if (!empty($conteudo)) {
            criarPost($usuarioId, $conteudo);
        }
        header('Location: index.php?rota=feed');
        exit;
    }
    $posts = listarPostsFeed($usuarioId);
    include 'views/feed.php';
}
?>