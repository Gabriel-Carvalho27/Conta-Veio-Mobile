<?php
session_start();
require_once "conexao.php";


if (!isset($_SESSION["logado"])) {
    header("Location: index.php");
    exit;
}

date_default_timezone_set('America/Sao_Paulo');

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"]) && $_POST["action"] === "registrar_chamada") {
    $idoso_id = intval($_POST["idoso_id"]);
    $status = $_POST["status"];
    $data = date("Y-m-d");
    $hora = date("H:i:s");

    $stmt = $conn->prepare("INSERT INTO chamadas (idoso_id, data_chamada, hora_chamada, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $idoso_id, $data, $hora, $status);
    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Chamada registrada!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Erro ao registrar chamada."]);
    }
    $stmt->close();
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chamada de Idosos</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --background-color: #f0f4f8;
            --text-color: #333;
            --box-background-color: #fff;
            --input-background-color: #e0e0e0;
            --button-background-color: #007bff;
            --button-hover-color: #0056b3;
            --link-color: #007bff;
        }

        [data-theme="dark"] {
            --background-color: #121212;
            --text-color: #fff;
            --box-background-color: #1e1e1e;
            --input-background-color: #333;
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
	            padding-top: 70px; /* Adicionar padding para o conteúdo principal não ficar escondido pelo menu fixo */
	        }

        .theme-toggle {
            position: fixed;
            top: 10px;
            right: 10px;
            background-color: var(--button-background-color);
            color: #fff;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
            z-index: 1000;
        }

        .theme-toggle:hover {
            background-color: var(--button-hover-color);
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background-color: var(--box-background-color);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            flex-wrap: wrap;
            gap: 10px;
        }

        .top-bar input {
            padding: 10px;
            border: none;
            border-radius: 5px;
            background-color: var(--input-background-color);
            color: var(--text-color);
            flex: 1;
            min-width: 150px;
            max-width: 300px;
        }

        .top-bar-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .top-bar a, .top-bar button {
            background-color: var(--button-background-color);
            color: #fff;
            border: none;
            padding: 10px 16px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s;
            font-size: 0.9em;
            white-space: nowrap;
        }

        .top-bar a:hover, .top-bar button:hover {
            background-color: var(--button-hover-color);
        }

        .container {
            max-width: 900px;
            margin: 20px auto;
            padding: 20px;
            background-color: var(--box-background-color);
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .container h2 {
            margin-bottom: 20px;
            text-align: center;
        }

        .idoso {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 15px;
            margin-bottom: 10px;
            background-color: var(--input-background-color);
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
            flex-wrap: wrap;
            gap: 10px;
        }

        .idoso:hover {
            transform: scale(1.02);
        }

        .idoso-info {
            flex: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            min-width: 200px;
        }

        .idoso strong {
            font-size: 1.1em;
        }

        .idade {
            min-width: 70px;
            text-align: center;
            font-size: 0.95em;
        }

        .idoso-buttons {
            display: flex;
            gap: 10px;
        }

        .idoso button {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.8em; /* Aumentar o tamanho do ícone */
            transition: all 0.3s ease;
            padding: 8px; /* Aumentar a área de clique */
            border-radius: 50%; /* Deixar circular */
            line-height: 1;
        }

        .idoso button:hover {
            transform: scale(1.1);
            background-color: var(--input-background-color); /* Fundo sutil no hover */
        }

        .idoso button.presente i {
            color: #28a745;
            text-shadow: 0 0 5px rgba(40, 167, 69, 0.5); /* Sombra para destacar */
        }

        .idoso button.ausente i {
            color: #dc3545;
            text-shadow: 0 0 5px rgba(220, 53, 69, 0.5); /* Sombra para destacar */
        }

        /* Estilos para o Pop-up de Notificação */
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
            .top-bar {
                padding: 10px 15px;
            }

            .top-bar input {
                width: 100%;
                max-width: 100%;
                margin-bottom: 5px;
            }

            .top-bar-actions {
                width: 100%;
                justify-content: center;
            }

            .top-bar a, .top-bar button {
                flex: 1;
                text-align: center;
                padding: 8px 12px;
                font-size: 0.85em;
            }

            .container {
                margin: 15px;
                padding: 15px;
            }

            .container h2 {
                font-size: 1.3em;
            }

            .idoso {
                padding: 10px;
            }

            .idoso strong {
                font-size: 1em;
            }

            .idade {
                font-size: 0.9em;
                min-width: 60px;
            }
        }

        /* Responsivo para smartphones */
        @media screen and (max-width: 480px) {
            .theme-toggle {
                top: 5px;
                right: 5px;
                padding: 8px;
                font-size: 0.85em;
            }

            .top-bar {
                padding: 10px;
            }

            .top-bar a, .top-bar button {
                padding: 8px 10px;
                font-size: 0.8em;
            }

            .top-bar a i, .top-bar button i {
                margin-right: 3px;
            }

            .container {
                margin: 10px;
                padding: 12px;
            }

            .container h2 {
                font-size: 1.1em;
                margin-bottom: 15px;
            }

            .idoso {
                flex-direction: column;
                align-items: flex-start;
                padding: 12px;
            }

            .idoso-info {
                width: 100%;
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }

            .idade {
                text-align: left;
            }

            .idoso-buttons {
                width: 100%;
                justify-content: center;
                margin-top: 10px;
            }

        .idoso button {
            font-size: 1.8em; /* Manter o tamanho do ícone consistente */
            padding: 8px;
        }
        }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>
    <div class="container">
        <h2>Chamada de Hoje - <?php echo date("d/m/Y"); ?></h2>
        <?php
        $sql = "SELECT * FROM idosos ORDER BY nome";
        $result = $conn->query($sql);

        while ($row = $result->fetch_assoc()) {
            $nome = htmlspecialchars($row['nome']);
            $idade = intval($row['idade']);
            $id = intval($row['id']);

            echo "<div class='idoso'>";
            echo "<div class='idoso-info'>";
            echo "<strong>$nome</strong>";
            echo "<span class='idade'>$idade anos</span>";
            echo "</div>";
            echo "<div class='idoso-buttons'>";
            echo "<button class='presente' onclick='registrarChamada($id, \"Presente\")' title='Marcar como Presente'><i class='fas fa-check-circle'></i></button>";
            echo "<button class='ausente' onclick='registrarChamada($id, \"Ausente\")' title='Marcar como Ausente'><i class='fas fa-times-circle'></i></button>";
            echo "</div>";
            echo "</div>";
        }

        $conn->close();
        ?>
    </div>

	    <div id="notification-popup" class="notification-popup"></div>

	    <script>


        function registrarChamada(idosoId, status) {
            fetch('', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams({
                    action: 'registrar_chamada',
                    idoso_id: idosoId,
                    status: status
                })
            })
            .then(response => response.json())
	            .then(data => {
	                const popup = document.getElementById('notification-popup');
	                if (data.success) {
	                    const message = status === 'Presente' ? 'Presença registrada' : 'Falta registrada';
	                    showPopup(message, 'success');
	                } else {
	                    showPopup('Erro ao registrar chamada.', 'error');
	                }
	            })
	            .catch(error => {
	                console.error("Erro:", error);
	                showPopup('Erro ao registrar chamada.', 'error');
	            });
	        }

	        function showPopup(message, type) {
	            const popup = document.getElementById('notification-popup');
	            const icon = type === 'success' ? '<i class="fas fa-check-circle"></i>' : '<i class="fas fa-times-circle"></i>';
	            
	            popup.innerHTML = icon + message;
	            popup.className = `notification-popup show ${type}`;

	            setTimeout(() => {
	                popup.classList.remove('show');
	            }, 2000); // O pop-up desaparece após 2 segundos
	        }

        // Configuração do menu lateral para a página de chamada
        document.addEventListener('DOMContentLoaded', function() {
            const buscaInput = document.getElementById('busca-sidebar');
            if (buscaInput) {
                buscaInput.style.display = 'block'; // Mostrar a barra de busca no menu lateral
                buscaInput.addEventListener('keyup', function() {
                    const filtro = this.value.toLowerCase();
                    const idosos = document.querySelectorAll('.idoso');
                    
                    idosos.forEach(function(idoso) {
                        const nome = idoso.querySelector('strong').textContent.toLowerCase();
                        if (nome.includes(filtro)) {
                            idoso.style.display = 'flex';
                        } else {
                            idoso.style.display = 'none';
                        }
                    });
                });
            }
            // Oculta o botão de tema pequeno, pois o menu de três barras está visível
            const smallToggle = document.querySelector('.theme-toggle-small');
            if (smallToggle) {
                smallToggle.style.display = 'none';
            }
        });
    </script>
</body>
</html>
