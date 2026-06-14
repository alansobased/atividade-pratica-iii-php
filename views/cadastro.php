<?php include 'layout/header.php'; ?>
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-50 to-gray-100 py-12">
    <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-md">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">Criar conta</h2>
            <p class="text-gray-500 mt-2">Preencha os dados abaixo</p>
        </div>

        <?php if (!empty($erro)): ?>
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-md">
                <p class="text-red-700 text-sm"><?= htmlspecialchars($erro) ?></p>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-gray-700 font-medium mb-1">Nome completo</label>
                <input type="text" name="nome" value="<?= htmlspecialchars($dados['nome'] ?? '') ?>" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-1">Username</label>
                <input type="text" name="username" value="<?= htmlspecialchars($dados['username'] ?? '') ?>" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-1">E-mail</label>
                <input type="email" name="email" value="<?= htmlspecialchars($dados['email'] ?? '') ?>" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-1">Senha</label>
                <input type="password" name="senha" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-1">Confirmar senha</label>
                <input type="password" name="confirmar" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-1">Data de nascimento</label>
                <input type="date" name="data_nascimento" value="<?= htmlspecialchars($dados['data_nascimento'] ?? '') ?>" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-1">Gênero</label>
                <select name="genero" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">Selecione</option>
                    <option <?= (isset($dados['genero']) && $dados['genero'] == 'Feminino') ? 'selected' : '' ?>>Feminino</option>
                    <option <?= (isset($dados['genero']) && $dados['genero'] == 'Masculino') ? 'selected' : '' ?>>Masculino</option>
                    <option <?= (isset($dados['genero']) && $dados['genero'] == 'Outro') ? 'selected' : '' ?>>Outro</option>
                </select>
            </div>
            <button type="submit"
                    class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
                Cadastrar
            </button>
        </form>

        <p class="text-center text-gray-600 mt-6">
            Já tem conta? 
            <a href="index.php?rota=login" class="text-blue-600 hover:text-blue-800 font-medium">Faça login</a>
        </p>
    </div>
</div>
<?php include 'layout/footer.php'; ?>