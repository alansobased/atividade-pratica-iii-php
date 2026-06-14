<?php
function executarCurtir() {
    if (!usuarioEstaLogado()) {
        http_response_code(401);
        echo json_encode(['erro' => 'Não autorizado']);
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['erro' => 'Método não permitido']);
        exit;
    }
    $postId = $_POST['post_id'] ?? 0;
    $usuarioId = $_SESSION['usuario_id'];
    if (!$postId) {
        echo json_encode(['erro' => 'ID do post inválido']);
        exit;
    }
    if (usuarioCurtiu($usuarioId, $postId)) {
        descurtirPost($usuarioId, $postId);
        $curtiu = false;
    } else {
        curtirPost($usuarioId, $postId);
        $curtiu = true;
    }
    $totalCurtidas = contarCurtidasPost($postId);
    header('Content-Type: application/json');
    echo json_encode(['curtiu' => $curtiu, 'curtidas' => $totalCurtidas]);
    exit;
}
?>