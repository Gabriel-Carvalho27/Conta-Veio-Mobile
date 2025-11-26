<?php
session_start();
include "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $senha = $_POST["senha"];


    $stmt = $conn->prepare("SELECT * FROM responsaveis WHERE email = ? AND senha = ?");
    $stmt->bind_param("ss", $email, $senha);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $_SESSION["logado"] = true;
        header("Location: chamada.php");
        exit;
    } else {
        echo "<script>alert('Login inválido');</script>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Conta Veio</title>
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
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }



        .login-box {
            background-color: var(--box-background-color);
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            padding: 30px;
            max-width: 450px;
            width: 90%;
            margin: 20px;
            text-align: center;
        }

        .login-box h1 {
            margin-bottom: 10px;
            font-size: 2em;
        }

        .login-box h2 {
            margin-bottom: 20px;
            font-size: 1.3em;
        }

        .login-box form {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
        }

        .login-box .input-group {
            display: flex;
            align-items: center;
            width: 100%;
            margin-bottom: 15px;
            box-sizing: border-box;
        }

        .login-box .input-group i {
            margin-right: 10px;
            color: #666666;
            min-width: 20px;
        }

        .login-box .input-group input {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 5px;
            background-color: var(--input-background-color);
            color: var(--text-color);
            font-size: 1em;
        }

        .login-box button {
            background-color: var(--button-background-color);
            color: #ffffff;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
            width: 100%;
            font-size: 1em;
            margin-top: 10px;
        }

        .login-box button:hover {
            background-color: var(--button-hover-color);
        }

        .login-box a {
            color: var(--link-color);
            text-decoration: none;
            display: block;
            margin-top: 15px;
            font-size: 0.95em;
        }

        .login-box a:hover {
            text-decoration: underline;
        }

        /* Responsivo para tablets */
        @media screen and (max-width: 768px) {
            .login-box {
                padding: 25px;
            }

            .login-box h1 {
                font-size: 1.8em;
            }

            .login-box h2 {
                font-size: 1.2em;
            }

            .theme-toggle {
                padding: 8px;
                font-size: 0.9em;
            }
        }

        /* Responsivo para smartphones */
        @media screen and (max-width: 480px) {
            .login-box {
                padding: 20px;
                width: 95%;
            }

            .login-box h1 {
                font-size: 1.5em;
            }

            .login-box h2 {
                font-size: 1.1em;
            }

            .login-box .input-group input {
                padding: 10px;
                font-size: 0.95em;
            }

            .login-box button {
                padding: 10px 16px;
                font-size: 0.95em;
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
    <div class="login-box">
        <h1>Conta Veio</h1>
        <h2>Login do Responsável</h2>
        <form method="POST">
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Email" required>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="senha" placeholder="Senha" required>
            </div>
            <button type="submit"><i class="fas fa-sign-in-alt"></i> Entrar</button>
            <a href="cadastro_responsavel.php"><i class="fas fa-user-plus"></i> Cadastrar Responsável</a>
        </form>
    </div>

    <script>
        // Oculta o menu de três barras e a barra de busca para a página de login
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggle = document.querySelector('.menu-toggle');
            if (menuToggle) {
                menuToggle.style.display = 'none';
            }
            const smallToggle = document.querySelector('.theme-toggle-small');
            if (smallToggle) {
                smallToggle.style.display = 'block';
            }
            // Oculta a barra de busca no menu lateral, caso o menu seja aberto por algum motivo
            const buscaInput = document.getElementById('busca-sidebar');
            if (buscaInput) {
                buscaInput.style.display = 'none';
            }
        });
    </script>
</body>
</html>
