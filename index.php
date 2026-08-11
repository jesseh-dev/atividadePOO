<?php

require_once __DIR__ . '/Contato.php';
require_once __DIR__ . '/GerenciadorDeContatos.php';

session_start();

/*
|--------------------------------------------------------------------------
| Cria o gerenciador apenas na primeira vez
|--------------------------------------------------------------------------
*/
if (!isset($_SESSION['gerenciador'])) {
    $_SESSION['gerenciador'] = new GerenciadorDeContatos();
}

$gerenciadorDeContatos = $_SESSION['gerenciador'];

/*
|--------------------------------------------------------------------------
| Processa os formulários
|--------------------------------------------------------------------------
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $acao = $_POST['acao'] ?? '';

    /*
    |--------------------------------------------------------------------------
    | Adicionar contato
    |--------------------------------------------------------------------------
    */
    if ($acao === 'adicionar') {

        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telefone = trim($_POST['telefone'] ?? '');

        if (
            $nome !== '' &&
            $email !== '' &&
            $telefone !== ''
        ) {
            $gerenciadorDeContatos->adicionarContato(
                $nome,
                $email,
                $telefone
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Excluir contato
    |--------------------------------------------------------------------------
    */
    if ($acao === 'deletar') {

        $indice = filter_input(
            INPUT_POST,
            'indice',
            FILTER_VALIDATE_INT
        );

        if ($indice !== false && $indice !== null) {
            $gerenciadorDeContatos->deletarContato($indice);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Atualizar contato
    |--------------------------------------------------------------------------
    */
    if ($acao === 'atualizar') {

        $indice = filter_input(
            INPUT_POST,
            'indice',
            FILTER_VALIDATE_INT
        );

        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telefone = trim($_POST['telefone'] ?? '');

        if (
            $indice !== false &&
            $indice !== null &&
            $nome !== '' &&
            $email !== '' &&
            $telefone !== ''
        ) {
            $gerenciadorDeContatos->atualizarContato(
                $indice,
                $nome,
                $email,
                $telefone
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Salva as alterações na sessão
    |--------------------------------------------------------------------------
    */
    $_SESSION['gerenciador'] = $gerenciadorDeContatos;

    /*
    |--------------------------------------------------------------------------
    | Impede o reenvio do formulário ao atualizar a página
    |--------------------------------------------------------------------------
    */
    header('Location: index.php');
    exit;
}

$contatos = $gerenciadorDeContatos->getContatos();

$busca = trim($_GET['busca'] ?? '');

if ($busca !== '') {
    $contatos = $gerenciadorDeContatos->buscarContatos($busca);
} else {
    $contatos = $gerenciadorDeContatos->getContatos();
}

$totalContatos = $gerenciadorDeContatos->contarContatos();

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Gerenciador de Contatos</title>

    <div class="contador-contatos">
    Total de contatos cadastrados:
    <strong><?= $totalContatos ?></strong>
</div>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <main class="container">

        <h1>Gerenciador de Contatos</h1>

        <!-- Formulário para adicionar contato -->
        <form method="POST" class="formulario">

            <input
                type="hidden"
                name="acao"
                value="adicionar"
            >

            <div class="campo">

                <label for="nome">
                    Nome
                </label>

                <input
                    type="text"
                    id="nome"
                    name="nome"
                    placeholder="Digite o nome"
                    required
                >

            </div>

            <div class="campo">

                <label for="email">
                    E-mail
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Digite o e-mail"
                    required
                >

            </div>

            <div class="campo">

                <label for="telefone">
                    Telefone
                </label>

                <input
                    type="text"
                    id="telefone"
                    name="telefone"
                    placeholder="Digite o telefone"
                    required
                >

            </div>

            <button
                type="submit"
                class="botao-adicionar"
            >
                Adicionar contato
            </button>

        </form>

        <!-- Lista de contatos -->
        <section class="contatos">

            <form method="GET" class="formulario-busca">

                <div class="campo-busca">
            <input
            type="text"
            name="busca"
            placeholder="Buscar contato pelo nome"
            value="<?= htmlspecialchars($busca, ENT_QUOTES, 'UTF-8') ?>"
        >

        <button type="submit" class="botao-buscar">
            Buscar
        </button>

        <?php if ($busca !== ''): ?>

            <a href="index.php" class="botao-limpar">
                Limpar
            </a>

        <?php endif; ?>

    </div>

        </form>

            <h2>Lista de contatos</h2>

            <?php if (empty($contatos)): ?>

                <p class="mensagem-vazia">
                    Nenhum contato cadastrado.
                </p>

            <?php else: ?>

                <ul class="lista-contatos">

                    <?php foreach ($contatos as $indice => $contato): ?>

                        <li class="contato">

                            <div class="dados-contato">

                                <strong>
                                    <?= htmlspecialchars(
                                        $contato->getNome(),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </strong>

                                <span>
                                    <?= htmlspecialchars(
                                        $contato->getEmail(),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </span>

                                <span>
                                    <?= htmlspecialchars(
                                        $contato->getTelefone(),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </span>

                            </div>

                            <div class="acoes-contato">

                                <!-- Formulário de edição -->
                                <details class="area-editar">

                                    <summary class="botao-editar">
                                        Editar
                                    </summary>

                                    <form
                                        method="POST"
                                        class="formulario-editar"
                                    >

                                        <input
                                            type="hidden"
                                            name="acao"
                                            value="atualizar"
                                        >

                                        <input
                                            type="hidden"
                                            name="indice"
                                            value="<?= $indice ?>"
                                        >

                                        <div class="campo">

                                            <label>
                                                Nome
                                            </label>

                                            <input
                                                type="text"
                                                name="nome"
                                                value="<?= htmlspecialchars(
                                                    $contato->getNome(),
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>"
                                                required
                                            >

                                        </div>

                                        <div class="campo">

                                            <label>
                                                E-mail
                                            </label>

                                            <input
                                                type="email"
                                                name="email"
                                                value="<?= htmlspecialchars(
                                                    $contato->getEmail(),
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>"
                                                required
                                            >

                                        </div>

                                        <div class="campo">

                                            <label>
                                                Telefone
                                            </label>

                                            <input
                                                type="text"
                                                name="telefone"
                                                value="<?= htmlspecialchars(
                                                    $contato->getTelefone(),
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>"
                                                required
                                            >

                                        </div>

                                        <button
                                            type="submit"
                                            class="botao-salvar"
                                        >
                                            Salvar alterações
                                        </button>

                                    </form>

                                </details>

                                <!-- Formulário para excluir -->
                                <form method="POST">

                                    <input
                                        type="hidden"
                                        name="acao"
                                        value="deletar"
                                    >

                                    <input
                                        type="hidden"
                                        name="indice"
                                        value="<?= $indice ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="botao-deletar"
                                    >
                                        Excluir
                                    </button>

                                </form>

                            </div>

                        </li>

                    <?php endforeach; ?>

                </ul>

            <?php endif; ?>

        </section>

    </main>

</body>

</html>