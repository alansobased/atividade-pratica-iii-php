<?php include 'layout/header.php'; ?>
<div class="grid grid-cols-1 lg:grid-cols-4 min-h-screen">
    <?php include 'layout/sidebar.php'; ?>
    
    <main class="lg:col-span-3 p-6 lg:p-8 max-w-4xl mx-auto w-full">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Meu Perfil</h1>

        <?php if (!empty($erro)): ?>
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-md">
                <p class="text-red-700"><?= htmlspecialchars($erro) ?></p>
            </div>
        <?php endif; ?>
        <?php if (!empty($sucesso)): ?>
            <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded-md">
                <p class="text-green-700"><?= htmlspecialchars($sucesso) ?></p>
            </div>
        <?php endif; ?>

        <!-- Foto de perfil -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6 flex flex-col sm:flex-row items-center gap-6">
            <img src="assets/uploads/<?= htmlspecialchars($usuario['foto']) ?>" 
                 class="w-28 h-28 rounded-full object-cover ring-4 ring-gray-100">
            <form method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-3 items-center">
                <input type="file" name="foto" accept="image/jpeg,image/png" 
                       class="text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-xl text-sm font-medium transition">
                    Atualizar foto
                </button>
            </form>
        </div>

        <!-- Estatísticas (posicionadas aqui, conforme solicitado) -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6 flex flex-wrap gap-6 justify-around">
            <div class="text-center">
                <span class="block text-2xl font-bold text-gray-800"><?= $seguidores ?></span>
                <span class="text-gray-500 text-sm">Seguidores</span>
            </div>
            <div class="text-center">
                <span class="block text-2xl font-bold text-gray-800"><?= $seguindo ?></span>
                <span class="text-gray-500 text-sm">Seguindo</span>
            </div>
            <div class="text-center">
                <span class="block text-2xl font-bold text-gray-800"><?= $postsCount ?></span>
                <span class="text-gray-500 text-sm">Posts</span>
            </div>
        </div>

        <!-- Editar informações -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Informações pessoais</h2>
            <form method="POST">
                <input type="hidden" name="editar_perfil" value="1">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Nome completo</label>
                        <input type="text" name="nome" value="<?= htmlspecialchars($usuario['nome']) ?>" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Username</label>
                        <input type="text" name="username" value="<?= htmlspecialchars($usuario['username']) ?>" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">E-mail</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Data de nascimento</label>
                        <input type="date" name="data_nascimento" value="<?= htmlspecialchars($usuario['data_nascimento']) ?>" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Gênero</label>
                        <select name="genero" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option <?= $usuario['genero'] == 'Feminino' ? 'selected' : '' ?>>Feminino</option>
                            <option <?= $usuario['genero'] == 'Masculino' ? 'selected' : '' ?>>Masculino</option>
                            <option <?= $usuario['genero'] == 'Outro' ? 'selected' : '' ?>>Outro</option>
                        </select>
                    </div>
                </div>
                <div class="mt-6">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2 rounded-xl transition">
                        Salvar alterações
                    </button>
                </div>
            </form>
        </div>

        <!-- Alterar senha -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Alterar senha</h2>
            <form method="POST" class="space-y-4">
                <input type="hidden" name="alterar_senha" value="1">
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Senha atual</label>
                    <input type="password" name="senha_atual" class="w-full md:w-96 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Nova senha</label>
                    <input type="password" name="nova_senha" class="w-full md:w-96 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Confirmar nova senha</label>
                    <input type="password" name="confirmar_senha" class="w-full md:w-96 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white font-medium px-6 py-2 rounded-xl transition">
                    Alterar senha
                </button>
            </form>
        </div>
    </main>
</div>
<?php include 'layout/footer.php'; ?>