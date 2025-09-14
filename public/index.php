<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Site em Construção</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            text-align: center;
            padding-top: 50px;
        }
        .logo {
            width: 200px;
            margin-bottom: 20px;
        }
        .info {
            background-color: #fff;
            display: inline-block;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .version {
            margin-top: 15px;
            font-size: 14px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="info">
        <h1>🚧 Site em construção 🚧</h1>
        <p>Estamos trabalhando para trazer algo incrível. Volte em breve!</p>

        <div class="version">
            <?php
                echo "Versão do PHP: " . phpversion() . "<br>";

                if (isset($_SERVER['SERVER_SOFTWARE'])) {
                    echo "Servidor: " . $_SERVER['SERVER_SOFTWARE'];
                } else {
                    echo "Informação do Apache não disponível.";
                }
            ?>
        </div>
    </div>
</body>
</html>
