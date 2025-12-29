<?php
session_start();
if (!isset($_SESSION['id']))
    exit();

include("Conexion.php");
$conexion = mysqli_connect($host, $user, $pw, $bd);

$yo = $_SESSION['id'];
$id_contacto = intval($_GET['id'] ?? 0);
$tipo = $_GET['tipo'] ?? 'interno'; // interno, personal, grupo

// Obtener información del contacto o grupo
if ($tipo == 'grupo') {
    $contacto = mysqli_fetch_assoc(mysqli_query(
        $conexion,
        "SELECT nombre, creado_por FROM grupos WHERE id=$id_contacto"
    ));
} else {
    $contacto = mysqli_fetch_assoc(mysqli_query(
        $conexion,
        "SELECT nombre FROM usuarios WHERE id=$id_contacto"
    ));
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Chat con <?php echo htmlspecialchars($contacto['nombre']); ?></title>
    <style>
    </style>
    <link rel="stylesheet" href="style.css">
</head>


<body>

    <div class="chat">
        <div class="header">
            <?php
            echo ($tipo == 'grupo' ? '👥' : '💬') . ' ' . htmlspecialchars($contacto['nombre']);
            ?>
            <?php if ($tipo == 'grupo' && $contacto['creado_por'] == $yo) { ?>
            <a href="miembros_grupo.php?id=<?= $id_contacto ?>" style="color:white;text-decoration:none;">⚙️</a>
            <?php } ?>
        </div>

        <div class="mensajes" id="mensajes"></div>

        <form class="form" id="formMensaje">
            <input type="text" id="mensaje" placeholder="Escribe un mensaje..." required>
            <button type="submit">➤</button>
        </form>
    </div>

    <script>
    const mensajes = document.getElementById('mensajes');
    const form = document.getElementById('formMensaje');
    const inputMensaje = document.getElementById('mensaje');
    const receptor = <?php echo $id_contacto; ?>;
    const tipo = '<?php echo $tipo; ?>';
    const yo = <?php echo $yo; ?>;

    function cargarMensajes() {
        //console.log('como programo eventos');
        
        fetch(`cargar_mensajes.php?receptor=${receptor}&tipo=${tipo}`)
            .then(res => res.json())
            .then(data => {
                mensajes.innerHTML = '';
                data.forEach(m => {
                    const div = document.createElement('div');
                    div.className = 'msg ' + (m.emisor == yo ? 'enviado' : 'recibido');
                    div.textContent = (m.emisor == yo ? 'Tú' : m.nombre) + ': ' + m.mensaje;
                    mensajes.appendChild(div);
                });
                mensajes.scrollTop = mensajes.scrollHeight;
            });
    }

    form.addEventListener('submit', e => {
        e.preventDefault();
        const mensaje = inputMensaje.value.trim();
        if (!mensaje) return;
        fetch('enviar_mensaje.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `receptor=${receptor}&mensaje=${encodeURIComponent(mensaje)}&tipo=${tipo}`
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    inputMensaje.value = '';
                    cargarMensajes();
                } else {
                    alert(data.error);
                }
            });
    });

    setInterval(cargarMensajes, 2000);
    cargarMensajes();
    </script>
<script src="eventos.js"></script>

</body>

</html>