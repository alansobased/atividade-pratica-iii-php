<?php include 'layout/header.php'; ?>
<div class="grid grid-cols-1 lg:grid-cols-4 min-h-screen">
    <?php include 'layout/sidebar.php'; ?>
    
    <main class="lg:col-span-3 p-6 lg:p-8 max-w-3xl mx-auto w-full">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">
            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6">
                <img src="assets/uploads/<?= htmlspecialchars($usuario['foto']) ?>" 
                     class="w-24 h-24 rounded-full object-cover ring-4 ring-gray-100">
                <div class="flex-1 text-center sm:text-left">
                    <h1 class="text-2xl font-bold text-gray-900"><?= htmlspecialchars($usuario['nome']) ?></h1>
                    <p class="text-gray-500">@<?= htmlspecialchars($usuario['username']) ?></p>
                    <div class="flex flex-wrap justify-center sm:justify-start gap-5 mt-3 text-sm">
                        <div><span class="font-semibold"><?= $seguidores ?></span> seguidores</div>
                        <div><span class="font-semibold"><?= $seguindo ?></span> seguindo</div>
                        <div><span class="font-semibold"><?= $postsCount ?></span> posts</div>
                    </div>
                </div>
                <?php if ($usuarioLogadoId != $usuario['id']): ?>
                    <a href="index.php?rota=usuario&id=<?= $usuario['id'] ?>&seguir=1" 
                       class="px-5 py-2 rounded-xl font-medium transition <?= $jaSegue ? 'bg-red-100 text-red-700 hover:bg-red-200' : 'bg-blue-600 text-white hover:bg-blue-700' ?>">
                        <?= $jaSegue ? 'Deixar de seguir' : 'Seguir' ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <h2 class="text-xl font-bold text-gray-800 mb-4">Posts</h2>
        <?php if (empty($posts)): ?>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center text-gray-500">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                <p>Este usuário ainda não publicou nada.</p>
            </div>
        <?php else: ?>
            <div class="space-y-5">
                <?php foreach ($posts as $post): ?>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                        <div class="flex items-start gap-3">
                            <img src="assets/uploads/<?= htmlspecialchars($post['foto']) ?>" 
                                 class="w-8 h-8 rounded-full object-cover">
                            <div class="flex-1">
                                <div class="flex items-baseline gap-2 flex-wrap">
                                    <span class="font-semibold text-gray-900"><?= htmlspecialchars($post['nome']) ?></span>
                                    <span class="text-xs text-gray-400"><?= date('d/m/Y H:i', strtotime($post['created_at'])) ?></span>
                                </div>
                                <p class="mt-2 text-gray-800 whitespace-pre-line"><?= nl2br(htmlspecialchars($post['conteudo'])) ?></p>
                                <div class="mt-3 flex items-center gap-3">
                                    <div class="flex items-center gap-1 text-gray-500 text-sm">
                                        <svg class="w-4 h-4 text-red-500 fill-current" viewBox="0 0 24 24">
                                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                        </svg>
                                        <span><?= $post['total_curtidas'] ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</div>
<?php include 'layout/footer.php'; ?>