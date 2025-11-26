<?php
include "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $idade = $_POST["idade"];
    $cpf = $_POST["cpf"];
    $telefone = $_POST["telefone"];
    $endereco = $_POST["endereco"];
    $observacoes = $_POST["observacoes"];

    $stmt = $conn->prepare("INSERT INTO idosos (nome, idade, cpf, telefone, endereco, observacoes) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sissss", $nome, $idade, $cpf, $telefone, $endereco, $observacoes);
    $stmt->execute();
    $stmt->close();

    header("Location: chamada.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Idoso - Conta Veio</title>
    <link rel="stylesheet" href="css/style.css">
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
            background-color: var(--background-color);
            color: var(--text-color);
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }



        .form-box {
            background-color: var(--box-background-color);
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            padding: 30px;
            max-width: 500px;
            width: 90%;
            margin: 20px auto;
            text-align: center;
        }

        .form-box h2 {
            margin-bottom: 25px;
            font-size: 1.8em;
        }

        .form-box form {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
        }

        .form-box .input-group {
            display: flex;
            align-items: center;
            width: 100%;
            margin-bottom: 15px;
            box-sizing: border-box;
        }

        .form-box .input-group i {
            margin-right: 10px;
            color: #666666;
            min-width: 20px;
        }

        .form-box .input-group input,
        .form-box .input-group textarea {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 5px;
            background-color: var(--input-background-color);
            color: var(--text-color);
            font-size: 1em;
            font-family: Arial, sans-serif;
        }

        .form-box .input-group textarea {
            min-height: 80px;
            resize: vertical;
        }

        .form-box button {
            background-color: var(--button-background-color);
            color: #ffffff;
            border: none;
            padding: 12px 20px;
            border-radius: 8px; /* Borda mais arredondada */
            cursor: pointer;
            transition: all 0.3s ease; /* Transição para todos os efeitos */
            width: 100%;
            margin-top: 10px;
            font-size: 1em;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Sombra suave */
        }

        .form-box button:hover {
            background-color: var(--button-hover-color);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Sombra mais proeminente no hover */
            transform: translateY(-1px); /* Leve levantamento */
        }

        .back-button-link {
            width: 100%;
            margin-top: 15px;
        }

        .back-button {
            background-color: #6c757d;
            width: 100%; /* Garante que o botão ocupe a largura total do link */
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

        /* Uniformidade de botões */
        .form-box button {
            min-width: 150px; /* Tamanho mínimo para uniformidade */
            height: 45px; /* Altura ligeiramente maior */
            box-sizing: border-box;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px; /* Espaçamento maior */
        }

        .form-box button.back-button {
            min-width: 150px;
            height: 45px;
        }

        /* Responsivo para tablets */
        @media screen and (max-width: 768px) {
            body {
                padding: 15px;
            }

            .form-box {
                padding: 25px;
            }

            .form-box h2 {
                font-size: 1.5em;
            }

            .form-box .input-group input,
            .form-box .input-group textarea {
                padding: 10px;
                font-size: 0.95em;
            }

        .form-box button {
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

            .form-box {
                padding: 20px;
                width: 95%;
            }

            .form-box h2 {
                font-size: 1.3em;
                margin-bottom: 20px;
            }

            .form-box .input-group {
                margin-bottom: 12px;
            }

            .form-box .input-group i {
                margin-right: 8px;
                font-size: 0.9em;
            }

            .form-box .input-group input,
            .form-box .input-group textarea {
                padding: 10px;
                font-size: 0.9em;
            }

            .form-box .input-group textarea {
                min-height: 70px;
            }

        .form-box button {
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
    <div class="form-box">
        <h2>Cadastrar Idoso</h2>
        <form method="POST">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="nome" placeholder="Nome completo" required>
            </div>
            <div class="input-group">
                <i class="fas fa-calendar-alt"></i>
                <input type="number" name="idade" placeholder="Idade" required>
            </div>
            <div class="input-group">
                <i class="fas fa-id-card"></i>
                <input type="text" name="cpf" placeholder="CPF" required>
            </div>
            <div class="input-group">
                <i class="fas fa-phone"></i>
                <input type="text" name="telefone" placeholder="Telefone" required>
            </div>
            <div class="input-group">
                <i class="fas fa-map-marker-alt"></i>
                <input type="text" name="endereco" placeholder="Endereço" required>
            </div>
            <div class="input-group">
                <i class="fas fa-sticky-note"></i>
                <textarea name="observacoes" placeholder="Observações"></textarea>
            </div>
            <button type="submit"><i class="fas fa-save"></i> Cadastrar</button>
        </form>


        <a href="chamada.php" class="back-button-link">
            <button class="back-button"><i class="fas fa-arrow-left"></i> Voltar</button>
        </a>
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
