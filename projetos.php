<?php
session_start();
require_once 'conexao.php';

// Verifica se a conexão está OK
if (!$conn) {
    die("Erro na conexão com o banco de dados.");
}

// Processar exclusão de projeto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['excluir_id'])) {
    $idExcluir = intval($_POST['excluir_id']);
    if ($idExcluir > 0) {
        $sqlDelete = "DELETE FROM tb_projetos WHERE id = ?";
        $stmt = $conn->prepare($sqlDelete);
        if ($stmt) {
            $stmt->bind_param('i', $idExcluir);
            $stmt->execute();
            if ($stmt->affected_rows > 0) {
                $_SESSION['sucesso'] = "Projeto excluído com sucesso.";
            } else {
                $_SESSION['erro'] = "Projeto não encontrado ou já excluído.";
            }
            $stmt->close();
        } else {
            $_SESSION['erro'] = "Erro ao preparar a exclusão.";
        }
        header("Location: projetos.php");
        exit;
    }
}

// Buscar todos os projetos com o nome do aluno associado
$sql = "SELECT p.id AS projeto_id, p.nome AS projeto_nome, p.descricao, p.status, p.mes,
            a.id AS aluno_id, a.nome AS aluno_nome
            FROM tb_projetos p
            LEFT JOIN tb_alunos a ON p.aluno_id = a.id
            ORDER BY p.id DESC";

$res = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <title>Lista de Projetos</title>
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin="" />
    <link
        rel="stylesheet"
        as="style"
        onload="this.rel='stylesheet'"
        href="https://fonts.googleapis.com/css2?display=swap&family=Noto+Sans%3Awght%40400%3B500%3B700%3B900&family=Work+Sans%3Awght%40400%3B500%3B700%3B900"
    />
    <link rel="icon" type="image/x-icon" href="data:image/x-icon;base64," />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
</head>
<body>
    <div class="relative flex size-full min-h-screen flex-col bg-[#14191f] dark group/design-root overflow-x-hidden" style='font-family: "Work Sans", "Noto Sans", sans-serif;'>
        <div class="layout-container flex h-full grow flex-col">
            <header class="flex items-center justify-between whitespace-nowrap border-b border-solid border-b-[#293542] px-4 sm:px-6 lg:px-10 py-3">
                <div class="flex items-center gap-4 text-white">
                    <div class="size-4">
                        <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M24 4H6V17.3333V30.6667H24V44H42V30.6667V17.3333H24V4Z" fill="currentColor"></path>
                        </svg>
                    </div>
                    <h2 class="text-white text-lg font-bold leading-tight tracking-[-0.015em]">Lista de Projetos</h2>
                </div>
                <div class="flex flex-1 justify-end gap-4 sm:gap-8">
                    <div class="flex gap-2">
                        <a href="adicionar_projeto.php" class="flex min-w-[120px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-xl h-8 sm:h-10 px-3 sm:px-4 bg-[#d2e2f3] text-[#14191f] text-sm font-bold leading-normal tracking-[0.015em]">
                            <span class="truncate">Adicionar Projeto</span>
                        </a>
                        <button
                            id="toggle-theme"
                            class="flex max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-xl h-8 sm:h-10 bg-[#293542] text-white gap-2 text-sm font-bold leading-normal tracking-[0.015em] min-w-0 px-2.5"
                            aria-label="Alternar modo claro e escuro"
                        >
                            <div class="text-white" data-icon="Sun" data-size="20px" data-weight="regular">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" fill="currentColor" viewBox="0 0 256 256">
                                    <path
                                        d="M120,40V16a8,8,0,0,1,16,0V40a8,8,0,0,1-16,0Zm72,88a64,64,0,1,1-64-64A64.07,64.07,0,0,1,192,128Zm-16,0a48,48,0,1,0-48,48A48.05,48.05,0,0,0,176,128ZM58.34,69.66A8,8,0,0,0,69.66,58.34l-16-16A8,8,0,0,0,42.34,53.66Zm0,116.68-16,16a8,8,0,0,0,11.32,11.32l16-16a8,8,0,0,0-11.32-11.32ZM192,72a8,8,0,0,0,5.66-2.34l16-16a8,8,0,0,0-11.32-11.32l-16,16A8,8,0,0,0,192,72Zm5.66,114.34a8,8,0,0,0-11.32,11.32l16,16a8,8,0,0,0,11.32-11.32ZM48,128a8,8,0,0,0-8-8H16a8,8,0,0,0,0,16H40A8,8,0,0,0,48,128Zm80,80a8,8,0,0,0-8,8v24a8,8,0,0,0,16,0V216A8,8,0,0,0,128,208Zm112-88H216a8,8,0,0,0,0,16h24a8,8,0,0,0,0-16Z"
                                    ></path>
                                </svg>
                            </div>
                            <span class="hidden sm:inline">Modo Escuro</span>
                        </button>
                    </div>
                </div>
            </header>
            <div class="px-4 sm:px-6 lg:px-40 flex flex-1 justify-center py-5">
                <div class="layout-content-container flex flex-col max-w-[1100px] flex-1">
                    <?php if (isset($_SESSION['sucesso'])): ?>
                        <div class="rounded-md bg-green-50 dark:bg-green-700 p-4 mb-4">
                            <div class="flex">
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-green-800 dark:text-green-400"><?= htmlspecialchars($_SESSION['sucesso']) ?></h3>
                                </div>
                            </div>
                        </div>
                        <?php unset($_SESSION['sucesso']); ?>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['erro'])): ?>
                        <div class="rounded-md bg-red-50 dark:bg-red-700 p-4 mb-4">
                            <div class="flex">
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-red-800 dark:text-red-400"><?= htmlspecialchars($_SESSION['erro']) ?></h3>
                                </div>
                            </div>
                        </div>
                        <?php unset($_SESSION['erro']); ?>
                    <?php endif; ?>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                        <?php if (!$res || $res->num_rows === 0): ?>
                            <p class="text-white text-lg">Nenhum projeto cadastrado.</p>
                        <?php else: ?>
                            <?php while ($projeto = $res->fetch_assoc()): ?>
                                <div class="bg-[#1e293b] rounded-xl p-4 sm:p-6 flex flex-col">
                                    <div>
                                        <h3 class="text-white text-xl font-semibold mb-2"><?= htmlspecialchars($projeto['projeto_nome']) ?></h3>
                                        <a href="ver_projetos.php?aluno_id=<?= intval($projeto['aluno_id']) ?>" class="inline-block text-indigo-300 hover:text-indigo-400 text-sm font-semibold mb-2">
                                            <?= htmlspecialchars($projeto['aluno_nome'] ?: 'Aluno não informado') ?>
                                        </a>
                                        <p class="text-gray-300 text-sm mb-4">
                                            <strong>Descrição:</strong> <?= nl2br(htmlspecialchars($projeto['descricao'])) ?>
                                        </p>
                                        <p class="text-gray-300 text-sm mb-2">
                                            <strong>Status:</strong> <?= htmlspecialchars($projeto['status']) ?>
                                        </p>
                                        <p class="text-gray-300 text-sm">
                                            <strong>Mês:</strong> <?= htmlspecialchars($projeto['mes']) ?>
                                        </p>
                                    </div>
                                    <div class="mt-auto">
                                        <form method="post" onsubmit="return confirm('Confirma a exclusão do projeto <?= htmlspecialchars(addslashes($projeto['projeto_nome'])) ?>?');">
                                            <input type="hidden" name="excluir_id" value="<?= $projeto['projeto_id'] ?>">
                                            <button type="submit" class="inline-flex items-center justify-center rounded-md bg-red-500 px-3 py-2 text-sm font-semibold text-white hover:bg-red-400 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-500 w-full mt-4">
                                                Excluir
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Função para salvar preferência de tema no localStorage
        function setTheme(dark) {
            if (dark) {
                document.body.classList.add('dark');
                toggleBtn.querySelector('span').textContent = 'Modo Claro';
            } else {
                document.body.classList.remove('dark');
                toggleBtn.querySelector('span').textContent = 'Modo Escuro';
            }
            localStorage.setItem('theme', dark ? 'dark' : 'light');
        }

        // Referência ao botão
        const toggleBtn = document.getElementById('toggle-theme');

        // Checa preferencia salva ou padrão do sistema
        const savedTheme = localStorage.getItem('theme');
        const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;

        if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
            setTheme(true);
        } else {
            setTheme(false);
        }

        // Evento do botão para alternar tema
        toggleBtn.addEventListener('click', () => {
            const isDark = document.body.classList.contains('dark');
            setTheme(!isDark);
        });
    <script src="assets/js/lightning.js"></script>
</body>
</html>