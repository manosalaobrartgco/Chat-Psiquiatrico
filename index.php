<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <title>Mensajería Psiquiátrico Gregorio Pacheco</title>

    <!-- TIPOGRAFÍA -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- ESTILOS -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #005f96, #00bcd4);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .contenedor {
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            border-radius: 15px;
            padding: 30px;
            color: #fff;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.7s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
            }
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 22px;
            font-weight: 600;
        }

        label {
            display: block;
            margin-top: 15px;
            font-size: 14px;
            font-weight: 600;
        }

        .input-text {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            border: none;
            border-radius: 8px;
            outline: none;
            background: rgba(255, 255, 255, 0.75);
            font-size: 15px;
        }

        .btn {
            width: 100%;
            margin-top: 25px;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #004d73;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            background: #006fa7;
        }

        .link {
            display: block;
            text-align: center;
            margin-top: 18px;
            font-weight: 600;
            color: #fff;
            text-decoration: none;
        }

        .pie {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            opacity: 0.9;
            color: white;
        }
    </style>
</head>

<body>

    <div class="contenedor">
        <h1>Bienvenidos al Chat de la Institución</h1>

        <form action="iniciar_sesion.php" method="POST">

            <label>Nombre</label>
            <input class="input-text" type="text" name="F_Nombre" required />

            <label>Contraseña</label>
            <input class="input-text" type="password" name="F_Pasword" required />

            <button class="btn" type="submit">Iniciar Sesión</button>
        </form>

        <a class="link" href="Registrarse.php">Crear Cuenta Nueva</a>

        <p class="pie">Instituto Nacional de Psiquiatría Gregorio Pacheco — Sucre, Bolivia</p>
    </div>
<script src="eventos.js"></script>
</body>

</html>
