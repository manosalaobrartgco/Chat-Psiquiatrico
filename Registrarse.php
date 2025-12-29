<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Registro – Chat Psiquiátrico Gregorio Pacheco</title>

    <style>
        /* --- Fondo elegante --- */
        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            background: linear-gradient(135deg, #0a0f2d, #203a43, #2c5364);
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, Helvetica, sans-serif;
            color: #fff;
        }

        /* --- Contenedor principal estilo Glass --- */
        .contenedor {
            width: 380px;
            padding: 30px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.4);
            animation: aparecer 0.7s ease-out;
        }

        @keyframes aparecer {
            from {
                opacity: 0;
                transform: translateY(-15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: 300;
            letter-spacing: 1px;
        }

        /* --- Inputs del formulario --- */
        .grupo {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 15px;
            color: #d6eaff;
        }

        .caja {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: none;
            outline: none;
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            font-size: 16px;
            transition: 0.3s;
        }

        .caja:focus {
            background: rgba(255, 255, 255, 0.3);
            box-shadow: 0 0 8px #54d7ff;
        }

        /* --- Botón --- */
        .boton {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border: none;
            border-radius: 10px;
            background: #54d7ff;
            color: #000;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .boton:hover {
            background: #ffffff;
            color: #000;
            box-shadow: 0 0 10px #fff;
        }

        /* --- Link inferior --- */
        .link {
            text-align: center;
            margin-top: 18px;
        }

        .link a {
            color: #8adcff;
            text-decoration: none;
            font-size: 16px;
        }

        .piePagination {
            position: absolute;
            bottom: 15px;
            width: 100%;
            text-align: center;
            font-size: 13px;
            color: #cbe9ff;
            opacity: 0.7;
        }
    </style>
</head>

<body>

    <div class="contenedor">

        <h1>Registrarse</h1>

        <form action="Proceso_Registro.php" method="POST">

            <div class="grupo">
                <label>Servicio / Unidad</label>
                <input class="caja" type="text" name="F_Servicio" required>
            </div>

            <div class="grupo">
                <label>Nombre Completo</label>
                <input class="caja" type="text" name="F_Nombre" required>
            </div>

            <div class="grupo">
                <label>Teléfono</label>
                <input class="caja" type="text" name="F_Telefono">
            </div>

            <div class="grupo">
                <label>Contraseña</label>
                <input class="caja" type="password" name="F_Contrasenia" required>
            </div>

            <button class="boton" type="submit">Registrarse</button>

        </form>

        <div class="link">
            <a href="iniciar_sesion.php">¿Ya tienes una cuenta? Iniciar sesión</a>
        </div>

    </div>

    <p class="piePagination">Instituto Nacional de Psiquiatría Gregorio Pacheco – Sucre, Bolivia</p>

</body>

</html>
