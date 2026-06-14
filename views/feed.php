<?php include 'layout/header.php'; ?>
<div class="grid grid-cols-1 lg:grid-cols-4 min-h-screen">
    <?php include 'layout/sidebar.php'; ?>
    
    <main class="lg:col-span-3 p-6 lg:p-8 max-w-3xl mx-auto w-full">
        <!-- Card de criar post -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">
            <div class="flex items-center gap-4">
                <img src="assets/uploads/<?= htmlspecialchars($_SESSION['usuario_foto']) ?>" 
                     class="w-12 h-12 rounded-full object-cover ring-2 ring-gray-200">
                <div class="flex-1">
                    <p class="font-semibold text-gray-800"><?= htmlspecialchars($_SESSION['usuario_nome']) ?></p>
                    <p class="text-sm text-gray-500">@<?= htmlspecialchars($_SESSION['usuario_username']) ?></p>
                </div>
            </div>
            <form method="POST" class="mt-4 flex gap-2">
                <input type="text" name="conteudo" placeholder="O que você está pensando?" 
                       class="flex-1 px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-xl font-medium transition">
                    Publicar
                </button>
            </form>
        </div>

        <?php if (!empty($mensagem)): ?>
            <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded-md">
                <p class="text-green-700 text-sm"><?= htmlspecialchars($mensagem) ?></p>
            </div>
        <?php endif; ?>

        <!-- Lista de posts -->
        <div class="space-y-6">
            <?php foreach ($posts as $post): ?>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 transition hover:shadow-md" data-post-id="<?= $post['id'] ?>">
                    <div class="flex items-start gap-3">
                        <img src="assets/uploads/<?= htmlspecialchars($post['foto']) ?>" 
                             class="w-10 h-10 rounded-full object-cover">
                        <div class="flex-1">
                            <div class="flex items-baseline gap-2 flex-wrap">
                                <span class="font-semibold text-gray-900"><?= htmlspecialchars($post['nome']) ?></span>
                                <span class="text-sm text-gray-500">@<?= htmlspecialchars($post['username']) ?></span>
                                <span class="text-xs text-gray-400">• <?= date('d/m/Y H:i', strtotime($post['created_at'])) ?></span>
                            </div>
                            <p class="mt-2 text-gray-800 whitespace-pre-line"><?= nl2br(htmlspecialchars($post['conteudo'])) ?></p>
                            <div class="mt-4 flex items-center gap-6">
                                <button class="curtir-btn flex items-center gap-2 group transition" data-post-id="<?= $post['id'] ?>">
                                    <svg class="heart-icon w-6 h-6 <?= $post['usuario_curtiu'] ? 'text-red-500 fill-current' : 'text-gray-500 group-hover:text-red-400 fill-none' ?>" 
                                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                    </svg>
                                    <span class="curtidas-count text-sm font-medium text-gray-700"><?= $post['total_curtidas'] ?></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
</div>
<script src="assets/js/ajax.js"></script>
<?php include 'layout/footer.php'; ?>