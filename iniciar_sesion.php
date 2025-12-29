<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión – Chat Psiquiátrico</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            background: linear-gradient(135deg, #000428, #004e92);
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, Helvetica, sans-serif;
            color: #fff;
        }

        .contenedor {
            width: 360px;
            padding: 30px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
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
            font-weight: 300;
            margin-bottom: 25px;
        }

        .grupo {
            margin-bottom: 18px;
        }

        label {
            font-size: 15px;
            margin-bottom: 5px;
            display: block;
        }

        .caja {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: none;
            outline: none;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            font-size: 16px;
            transition: 0.3s;
        }

        .caja:focus {
            background: rgba(255, 255, 255, 0.35);
        }

        .boton {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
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
            background: #fff;
            box-shadow: 0 0 10px #fff;
        }

        .mensajeError {
            text-align: center;
            color: #ffb3b3;
            margin-bottom: 10px;
        }

        .link {
            text-align: center;
            margin-top: 15px;
        }

        .link a {
            color: #aeeaff;
            text-decoration: none;
        }
    </style>

</head>

<body>

    <div class="contenedor">
        <h1>Iniciar Sesión</h1>

        <?php
        session_start();
        include("Conexion.php");

        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            $nombre = $_POST['F_Nombre'] ?? '';
            $pass = $_POST['F_Pasword'] ?? '';

            if (!empty($nombre) && !empty($pass)) {

                $conexion = mysqli_connect($host, $user, $pw, $bd);

                if ($conexion) {

                    // CONSULTA SEGURA
                    $sql = $conexion->prepare("SELECT id, servicio_unidad, nombre, pasword 
                                               FROM usuarios 
                                               WHERE nombre = ?");
                    $sql->bind_param("s", $nombre);
                    $sql->execute();
                    $resultado = $sql->get_result();

                    if ($resultado->num_rows > 0) {

                        $vector = $resultado->fetch_assoc();

                        // verificar contraseña
                        if (password_verify($pass, $vector['pasword'])) {

                            // iniciar sesión
                            $_SESSION['id'] = $vector['id'];
                            $_SESSION['Nombre'] = $vector['nombre'];
                            $_SESSION['Servicio_Unidad'] = $vector['servicio_unidad'];

                            echo "<p style='text-align:center'><img src='../imagenes/spinner-ani48.gif'><br>Validando...</p>";
                            echo "<meta http-equiv='refresh' content='2; url=cuenta.php'>";
                        } else {
                            echo "<p class='mensajeError'>Contraseña incorrecta</p>";
                        }
                    } else {
                        echo "<p class='mensajeError'>El usuario no existe</p>";
                    }

                    $sql->close();
                    mysqli_close($conexion);
                } else {
                    echo "<p class='mensajeError'>No se pudo conectar al servidor</p>";
                }
            } else {
                echo "<p class='mensajeError'>Complete todos los campos</p>";
            }
        }
        ?>

        <form method="POST">

            <div class="grupo">
                <label>Nombre</label>
                <input type="text" name="F_Nombre" class="caja" required>
            </div>

            <div class="grupo">
                <label>Contraseña</label>
                <input type="password" name="F_Pasword" class="caja" required>
            </div>

            <button type="submit" class="boton">Entrar</button>

        </form>

        <div class="link">
            <a href="Registrarse.php">Crear una cuenta nueva</a>
        </div>
    </div>

</body>

</html>
