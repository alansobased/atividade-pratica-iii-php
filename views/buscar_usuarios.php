<?php include 'layout/header.php'; ?>
<div class="grid grid-cols-1 lg:grid-cols-4 min-h-screen">
    <?php include 'layout/sidebar.php'; ?>
    
    <main class="lg:col-span-3 p-6 lg:p-8 max-w-3xl mx-auto w-full">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Pesquisar usuários</h1>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">
            <form method="POST" class="flex gap-3">
                <input type="text" name="termo" value="<?= htmlspecialchars($termo) ?>" 
                       placeholder="Digite nome ou username..." 
                       class="flex-1 px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                <button name="buscar" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-xl font-medium transition">
                    Buscar
                </button>
            </form>
        </div>

        <?php if (!empty($erro)): ?>
            <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded-md">
                <p class="text-yellow-700"><?= htmlspecialchars($erro) ?></p>
            </div>
        <?php endif; ?>

        <?php if ($resultados): ?>
            <div class="space-y-4">
                <?php foreach ($resultados as $user): ?>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <img src="assets/uploads/<?= htmlspecialchars($user['foto']) ?>" 
                                 class="w-12 h-12 rounded-full object-cover ring-2 ring-gray-200">
                            <div>
                                <p class="font-semibold text-gray-900"><?= htmlspecialchars($user['nome']) ?></p>
                                <p class="text-sm text-gray-500">@<?= htmlspecialchars($user['username']) ?></p>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <a href="index.php?rota=usuario&id=<?= $user['id'] ?>" 
                               class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl transition">
                                Ver perfil
                            </a>
                            <?php if ($user['id'] != $_SESSION['usuario_id']): ?>
                                <?php $jaSegue = usuarioSegue($_SESSION['usuario_id'], $user['id']); ?>
                                <a href="index.php?rota=usuario&id=<?= $user['id'] ?>&seguir=1" 
                                   class="px-4 py-2 text-sm font-medium rounded-xl transition <?= $jaSegue ? 'bg-red-100 text-red-700 hover:bg-red-200' : 'bg-blue-600 text-white hover:bg-blue-700' ?>">
                                    <?= $jaSegue ? 'Deixar de seguir' : 'Seguir' ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($erro)): ?>
            <div class="text-center py-12 text-gray-500">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p>Nenhum usuário encontrado.</p>
            </div>
        <?php endif; ?>
    </main>
</div>
<?php include 'layout/footer.php'; ?>