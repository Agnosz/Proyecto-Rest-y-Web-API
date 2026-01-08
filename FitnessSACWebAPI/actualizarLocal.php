<?php
    $idLocal   = $_POST["idLocal"];
    $nombre    = $_POST["nombre"];
    $direccion = $_POST["direccion"];
    $capacidad = $_POST["capacidad"];

    $data = array(
        "idLocal"   => intval($idLocal),
        "nombre"    => $nombre,
        "direccion" => $direccion,
        "capacidad" => intval($capacidad)
    );

    $dataJson = json_encode($data);
    $url = "http://localhost:8080/ResFitnessSac/locales";

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJson);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $resultado = curl_exec($ch);
    curl_close($ch);

    header("Location:index.php");
?>
