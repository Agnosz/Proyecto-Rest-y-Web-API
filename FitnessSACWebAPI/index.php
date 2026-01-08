<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Locales</title>

    <style>
    body {
        background: #1e1e2f;
        color: #e5e5e5;
        font-family: Arial, sans-serif;
        padding: 30px;
    }

    h1 {
        text-align: center;
        color: #fff;
        margin-bottom: 25px;
        text-shadow: 0 0 10px rgba(0,0,0,0.7);
    }

    .card {
        background: #2a2a3d;
        max-width: 1000px;
        margin: auto;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.35);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        color: #ddd;
    }

    table th {
        padding: 14px;
        background: linear-gradient(90deg, #5568ff, #6a82ff);
        color: white;
        border: none;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    table td {
        padding: 14px;
        border-bottom: 1px solid #444;
    }

    table tr:hover {
        background: #3b3b55;
    }


    .btn {
        padding: 10px 18px;
        border-radius: 10px;
        font-weight: bold;
        text-decoration: none;
        color: white;
        display: inline-block;
        transition: 0.3s ease;
    }

    .btn-new {
        background: linear-gradient(90deg, #3a8dff, #005dff);
        box-shadow: 0 0 12px rgba(0,122,255,0.7);
    }
    .btn-new:hover {
        background: linear-gradient(90deg, #5ca7ff, #1a75ff);
        box-shadow: 0 0 18px rgba(0,140,255,1);
        transform: translateY(-2px);
    }

    .btn-edit {
        background: linear-gradient(90deg, #34c759, #1faa4a);
        box-shadow: 0 0 12px rgba(50,205,50,0.6);
    }
    .btn-edit:hover {
        background: linear-gradient(90deg, #54e578, #28c060);
        box-shadow: 0 0 18px rgba(50,205,50,0.9);
        transform: translateY(-2px);
    }

    .btn-delete {
        background: linear-gradient(90deg, #ff4b4b, #cc0000);
        box-shadow: 0 0 12px rgba(255,0,0,0.7);
    }
    .btn-delete:hover {
        background: linear-gradient(90deg, #ff6b6b, #e60000);
        box-shadow: 0 0 18px rgba(255,50,50,1);
        transform: translateY(-2px);
    }

    .search-box input {
        padding: 10px;
        width: 250px;
        border-radius: 8px;
        border: 1px solid #666;
        background: #1b1b29;
        color: #fff;
    }

    .search-box button {
        padding: 10px 15px;
        border-radius: 8px;
        background: #5568ff;
        color: white;
        font-weight: bold;
        cursor: pointer;
        border: none;
        transition: 0.3s;
        box-shadow: 0 0 8px rgba(85,104,255,0.6);
    }

    .search-box button:hover {
        background: #4455dd;
        box-shadow: 0 0 15px rgba(85,104,255,1);
    }
</style>

</head>
<body>

    <h1>Gestión de Locales</h1>

    <div class="card">

        <h2>Buscar Local por Nombre</h2>

        <form class="search-box" action="index.php" method="POST">
            <input type="text" name="nombre" placeholder="Escribe un nombre...">
            <button name="buscar">Buscar</button>
        </form>

        <h2>Resultados</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Dirección</th>
                <th>Capacidad</th>
                <th>Acciones</th>
            </tr>

            <?php

                $urlBase = "http://localhost:8080/ResFitnessSac/locales";

                if (isset($_POST["buscar"])) {

                    $nombre = trim($_POST["nombre"]);

                    if ($nombre === "") {
                        $json = file_get_contents($urlBase);
                        $locales = json_decode($json, true);
                    } 
                    else {
                        $json = file_get_contents($urlBase);
                        $locales = json_decode($json, true);

                        $locales = array_filter($locales, function($loc) use ($nombre) {
                            return stripos($loc["nombre"], $nombre) !== false;
                        });
                    }

                } 
                else { 

                    $json = file_get_contents($urlBase);
                    $locales = json_decode($json, true);
                }



                if (empty($locales)) {
                    echo "<tr><td colspan='5' class='no-result'>No se encontraron resultados</td></tr>";
                } 
                else {
                    foreach ($locales as $loc) {
                        echo "<tr>";
                        echo "<td>{$loc['idLocal']}</td>";
                        echo "<td>{$loc['nombre']}</td>";
                        echo "<td>{$loc['direccion']}</td>";
                        echo "<td>{$loc['capacidad']}</td>";
                        echo "<td>
                                <a class='btn btn-edit' href='editarLocal.php?idLocal={$loc['idLocal']}'>Editar</a>
                                <a class='btn btn-delete' href='eliminarLocal.php?idLocal={$loc['idLocal']}'>Eliminar</a>
                            </td>";
                        echo "</tr>";
                    }
                }

            ?>
        </table>

        <a class="btn btn-new" href="nuevoLocal.html">Nuevo Local</a>

    </div>

</body>
</html>
