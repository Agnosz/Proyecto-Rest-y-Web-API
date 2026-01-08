<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Local</title>

  <style>
    * {
        box-sizing: border-box;
    }

    body {
        background: #1e1e2f;
        color: #e5e5e5;
        font-family: Arial, sans-serif;
        padding: 40px;
    }

    h1 {
        text-align: center;
        color: #ffffff;
        margin-bottom: 25px;
        text-shadow: 0 0 10px rgba(0,0,0,0.7);
    }

    .card {
        background: #2a2a3d;
        max-width: 600px;
        margin: auto;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.35);
    }

    label {
        display: block;
        margin-top: 15px;
        font-weight: bold;
        color: #cfcfcf;
    }

    input {
        width: 100%;
        padding: 12px;
        margin-top: 6px;
        background: #1b1b29;
        border-radius: 8px;
        border: 1px solid #555;
        color: #fff;
        font-size: 15px;
    }

    button {
        margin-top: 25px;
        width: 100%;
        padding: 12px;
        background: linear-gradient(90deg, #3a8dff, #005dff);
        border-radius: 10px;
        color: white;
        font-weight: bold;
        font-size: 16px;
        border: none;
        cursor: pointer;
        box-shadow: 0 0 12px rgba(0,122,255,0.7);
        transition: 0.25s;
    }

    button:hover {
        background: linear-gradient(90deg, #5ca7ff, #1a75ff);
        box-shadow: 0 0 18px rgba(0,140,255,1);
        transform: translateY(-2px);
    }
</style>

</head>
<body>

<h1>Editar Local</h1>

<div class="card">

    <form action="actualizarLocal.php" method="POST">

        <?php
            $id = $_GET["idLocal"];
            $url = "http://localhost:8080/ResFitnessSac/locales/" . $id;
            $datos = file_get_contents($url);
            $local = json_decode($datos, true);

            echo "<label>Código:</label>";
            echo "<input type='text' name='idLocal' value='{$local['idLocal']}' readonly>";

            echo "<label>Nombre:</label>";
            echo "<input type='text' name='nombre' value='{$local['nombre']}'>";

            echo "<label>Dirección:</label>";
            echo "<input type='text' name='direccion' value='{$local['direccion']}'>";

            echo "<label>Capacidad:</label>";
            echo "<input type='number' name='capacidad' value='{$local['capacidad']}'>";
        ?>

        <button>Guardar Cambios</button>
    </form>

</div>
</body>
</html>
