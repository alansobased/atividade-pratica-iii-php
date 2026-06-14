<?php include 'layout/header.php'; ?>
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-50 to-gray-100">
    <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-md">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">Bem-vindo de volta</h2>
            <p class="text-gray-500 mt-2">Acesse sua conta</p>
        </div>

        <?php if (!empty($erro)): ?>
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-md">
                <p class="text-red-700 text-sm"><?= htmlspecialchars($erro) ?></p>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-gray-700 font-medium mb-1">E-mail</label>
                <input type="email" name="email" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-1">Senha</label>
                <input type="password" name="senha" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
            </div>
            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
                Entrar
            </button>
        </form>

        <p class="text-center text-gray-600 mt-6">
            Não tem conta? 
            <a href="index.php?rota=cadastro" class="text-blue-600 hover:text-blue-800 font-medium">Cadastre-se</a>
        </p>
    </div>
</div>
<?php include 'layout/footer.php'; ?>