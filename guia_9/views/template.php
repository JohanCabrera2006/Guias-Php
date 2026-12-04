<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Proyecto de aprendizaje del patron MVC en PHP 8.x">
    <title>Aplicando el patrón MVC</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f6f9;
            color: #263238;
            line-height: 1.6;
        }

        header {
            padding: 28px 20px;
            text-align: center;
            background: #0b5d3b;
            color: #ffffff;
        }

        header h1 {
            margin: 0;
            font-size: 28px;
        }

        header p {
            margin: 8px 0 0;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            padding: 15px;
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        nav a {
            padding: 10px 16px;
            border-radius: 6px;
            color: #0b5d3b;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover,
        nav a:focus {
            background: #e2f2e9;
        }

        main {
            width: min(900px, 92%);
            min-height: 330px;
            margin: 30px auto;
            padding: 28px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.07);
        }

        .contenido h2 {
            margin-top: 0;
            color: #0b5d3b;
        }

        .tarjetas {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 16px;
            margin-top: 22px;
        }

        .tarjeta {
            padding: 18px;
            border: 1px solid #dce7e1;
            border-radius: 8px;
            background: #f8fbf9;
        }

        footer {
            padding: 18px;
            text-align: center;
            color: #ffffff;
            background: #263238;
        }

        @media (max-width: 600px) {
            header h1 {
                font-size: 22px;
            }

            main {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <header>
        <h1>Aplicando el patrón MVC</h1>
        <p>Proyecto de aprendizaje con PHP 8.x</p>
    </header>

    <?php
    // Menu de navegacion compartido por todos los modulos.
    require __DIR__ . "/modules/navegacion.php";
    ?>

    <main>
        <section class="contenido">
            <?php
            // El controlador decide que modulo se debe mostrar.
            $mvc = new MVCController();
            $mvc->enlacesPaginasController();
            ?>
        </section>
    </main>

    <footer>
        <p>Proyecto académico SENA ADSO - Arquitectura MVC en PHP</p>
    </footer>
</body>
</html>
