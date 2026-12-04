<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registro de empresas</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f4f7;
            margin: 0;
            padding: 30px;
        }

        .contenedor {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1, h2 {
            color: #168044;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            box-sizing: border-box;
        }

        button {
            margin-top: 20px;
            padding: 12px;
            background: #168044;
            color: white;
            border: none;
            cursor: pointer;
        }

        .mensaje {
            padding: 12px;
            margin-bottom: 15px;
            background: #e8f5e9;
        }

        .error {
            color: #b00020;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
    </style>

    <script>
        function validarFormulario(event) {
            const formulario = event.target;

            const razonSocial = formulario.razon_social.value.trim();
            const nit = formulario.nit.value.trim();
            const correo = formulario.correo.value.trim();
            const telefono = formulario.telefono.value.trim();
            const ciudad = formulario.ciudad.value.trim();

            const patronNit = /^[0-9]{6,15}(-[0-9])?$/;
            const patronTelefono = /^[0-9+\-\s]{7,20}$/;

            if (razonSocial.length < 3) {
                alert("Ingresa una razón social válida.");
                event.preventDefault();
                return false;
            }

            if (!patronNit.test(nit)) {
                alert("El NIT no tiene un formato válido.");
                event.preventDefault();
                return false;
            }

            if (!correo.includes("@") || !correo.includes(".")) {
                alert("Ingresa un correo válido.");
                event.preventDefault();
                return false;
            }

            if (!patronTelefono.test(telefono)) {
                alert("Ingresa un teléfono válido.");
                event.preventDefault();
                return false;
            }

            if (ciudad.length < 2) {
                alert("Ingresa una ciudad válida.");
                event.preventDefault();
                return false;
            }

            return true;
        }
    </script>
</head>

<body>
    <div class="contenedor">

        <h1>Registro de empresas</h1>

        <?php if (!empty($resultado["mensaje"])): ?>
            <div class="mensaje">
                <?= htmlspecialchars($resultado["mensaje"]) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($resultado["errores"])): ?>
            <ul class="error">
                <?php foreach ($resultado["errores"] as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form
            action="index.php"
            method="POST"
            onsubmit="validarFormulario(event)"
        >
            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($csrfToken) ?>"
            >

            <label for="razon_social">Razón social:</label>
            <input
                type="text"
                id="razon_social"
                name="razon_social"
                minlength="3"
                maxlength="150"
                required
            >

            <label for="nit">NIT:</label>
            <input
                type="text"
                id="nit"
                name="nit"
                maxlength="17"
                required
            >

            <label for="correo">Correo electrónico:</label>
            <input
                type="email"
                id="correo"
                name="correo"
                maxlength="150"
                required
            >

            <label for="telefono">Teléfono:</label>
            <input
                type="tel"
                id="telefono"
                name="telefono"
                maxlength="20"
                required
            >

            <label for="ciudad">Ciudad:</label>
            <input
                type="text"
                id="ciudad"
                name="ciudad"
                maxlength="100"
                required
            >

            <button type="submit">Registrar empresa</button>
        </form>

        <hr>

        <h2>Empresas registradas</h2>

        <?php if (!empty($empresas)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Empresa</th>
                        <th>NIT</th>
                        <th>Ciudad</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($empresas as $empresa): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($empresa["razon_social"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($empresa["nit"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($empresa["ciudad"]) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No hay empresas registradas.</p>
        <?php endif; ?>

    </div>
</body>
</html>