<?php
include 'conexao.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "ID do idoso não fornecido ou inválido.";
    exit;
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM idosos WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo "Erro na preparação da consulta: " . $conn->error;
    exit;
}

$stmt->bind_param("i", $id);

if (!$stmt->execute()) {
    echo "Erro ao executar a consulta: " . $stmt->error;
    exit;
}

$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {
    echo "Idoso não encontrado.";
    exit;
}

$idoso = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Idoso - Conta Veio</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --background-color: #f0f4f8;
            --text-color: #333333;
            --box-background-color: #ffffff;
            --input-background-color: #e0e0e0;
            --button-background-color: #007bff;
            --button-hover-color: #0056b3;
            --link-color: #007bff;
        }

        [data-theme="dark"] {
            --background-color: #121212;
            --text-color: #ffffff;
            --box-background-color: #1e1e1e;
            --input-background-color: #333333;
            --button-background-color: #4444ff;
            --button-hover-color: #3333cc;
            --link-color: #4444ff;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: var(--background-color);
            color: var(--text-color);
            padding: 20px;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }



        .form-container {
            background-color: var(--box-background-color);
            padding: 30px;
            border-radius: 10px;
            max-width: 500px;
            width: 90%;
            margin: 20px auto;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 1.8em;
        }

        .form-container label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            font-size: 0.95em;
        }

        .form-container input,
        .form-container select,
        .form-container textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: var(--input-background-color);
            color: var(--text-color);
            font-size: 1em;
            box-sizing: border-box;
        }

        .form-container button {
            background-color: var(--button-background-color);
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 8px; /* Borda mais arredondada */
            cursor: pointer;
            width: 100%;
            font-size: 1em;
            transition: all 0.3s ease; /* Transição para todos os efeitos */
            /* Uniformidade de botões */
            min-width: 150px;
            height: 45px; /* Altura ligeiramente maior */
            box-sizing: border-box;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px; /* Espaçamento maior */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Sombra suave */
        }

        .form-container button:hover {
            background-color: var(--button-hover-color);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Sombra mais proeminente no hover */
            transform: translateY(-1px); /* Leve levantamento */
        }

        .back-link-button {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            width: 100%;
        }

        .back-button {
            background-color: #6c757d;
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-size: 1em;
            transition: background-color 0.3s;
            /* Uniformidade de botões */
            min-width: 150px;
            height: 45px; /* Altura ligeiramente maior */
            box-sizing: border-box;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px; /* Espaçamento maior */
        }

        .back-button:hover {
            background-color: #5a6268;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transform: translateY(-1px);
        }

        /* Estilos para o Pop-up de Notificação (Copiado de chamada.php) */
        .notification-popup {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: var(--box-background-color);
            color: var(--text-color);
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            z-index: 2000;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s, visibility 0.3s;
            font-size: 1.2em;
            text-align: center;
            min-width: 250px;
        }

        .notification-popup.show {
            opacity: 1;
            visibility: visible;
        }

        .notification-popup.success {
            border-left: 5px solid #28a745;
        }

        .notification-popup.error {
            border-left: 5px solid #dc3545;
        }

        .notification-popup i {
            margin-right: 10px;
        }

        /* Responsivo para tablets */
        @media screen and (max-width: 768px) {
            body {
                padding: 15px;
            }

            .form-container {
                padding: 25px;
            }

            .form-container h2 {
                font-size: 1.5em;
            }

            .form-container input,
            .form-container select,
            .form-container textarea {
                padding: 10px;
                font-size: 0.95em;
            }

        .form-container button {
            padding: 10px 16px;
            font-size: 0.95em;
            height: 40px; /* Ajuste de altura para responsividade */
        }

            .theme-toggle {
                padding: 8px;
                font-size: 0.9em;
            }
        }

        /* Responsivo para smartphones */
        @media screen and (max-width: 480px) {
            body {
                padding: 10px;
            }

            .form-container {
                padding: 20px;
                width: 95%;
            }

            .form-container h2 {
                font-size: 1.3em;
                margin-bottom: 20px;
            }

            .form-container label {
                font-size: 0.9em;
            }

            .form-container input,
            .form-container select,
            .form-container textarea {
                padding: 10px;
                font-size: 0.9em;
                margin-bottom: 12px;
            }

        .form-container button {
            padding: 8px;
            font-size: 0.9em;
            height: 35px; /* Ajuste de altura para responsividade em mobile */
        }

            .theme-toggle {
                top: 5px;
                right: 5px;
                padding: 8px;
            }

            .theme-toggle i {
                font-size: 0.9em;
            }
        }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="form-container">
        <h2>Editar Informações do Idoso</h2>
        <form action="atualizar_idoso.php" method="POST">
            <input type="hidden" name="id" value="<?= htmlspecialchars($idoso['id']) ?>">

            <label for="nome"><i class="fas fa-user"></i> Nome:</label>
            <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($idoso['nome']) ?>" required autocomplete="off">

            <label for="data_nascimento"><i class="fas fa-calendar-alt"></i> Data de Nascimento:</label>
            <input type="date" id="data_nascimento" name="data_nascimento" value="<?= htmlspecialchars($idoso['data_nascimento']) ?>" required>

            <label for="cpf"><i class="fas fa-id-card"></i> CPF:</label>
            <input type="text" id="cpf" name="cpf" value="<?= htmlspecialchars($idoso['cpf']) ?>" required autocomplete="off">

            <label for="endereco"><i class="fas fa-map-marker-alt"></i> Endereço:</label>
            <input type="text" id="endereco" name="endereco" value="<?= htmlspecialchars($idoso['endereco']) ?>" autocomplete="off">

            <label for="telefone"><i class="fas fa-phone"></i> Telefone:</label>
            <input type="text" id="telefone" name="telefone" value="<?= htmlspecialchars($idoso['telefone']) ?>" autocomplete="off">

            <button type="submit"><i class="fas fa-save"></i> Atualizar</button>
        </form>
        <a href="chamada.php" class="back-link-button"><button class="back-button"><i class="fas fa-arrow-left"></i> Voltar</button></a>
    </div>

	    <div id="notification-popup" class="notification-popup"></div>

	    <script>
        // Oculta o menu de três barras e a barra de busca, exibe o botão de tema pequeno
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggle = document.querySelector('.menu-toggle');
            if (menuToggle) {
                menuToggle.style.display = 'none';
            }
            const buscaInput = document.getElementById('busca-sidebar');
            if (buscaInput) {
                buscaInput.style.display = 'none';
            }
            const smallToggle = document.querySelector('.theme-toggle-small');
            if (smallToggle) {
                smallToggle.style.display = 'block';
            }
        });
    </script>
</body>
</html>
