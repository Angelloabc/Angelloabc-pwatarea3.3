<?php


$archivo = "contador.txt";


if (!file_exists($archivo)) {
    file_put_contents($archivo, 0);
}


$visitas = (int)file_get_contents($archivo);


$visitas++;


file_put_contents($archivo, $visitas);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contador de Visitas</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #74ABE2, #5563DE);
      color: white;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      flex-direction: column;
      margin: 0;
    }

    .contenedor {
      background-color: rgba(0, 0, 0, 0.2);
      padding: 40px;
      border-radius: 15px;
      text-align: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }

    h1 {
      margin-bottom: 10px;
    }

    .numero {
      font-size: 60px;
      font-weight: bold;
      color: #FFD700;
    }

    p {
      margin-top: 15px;
      font-size: 18px;
    }
  </style>
</head>
<body>
  <div class="contenedor">
    <h1>👀 Contador de Visitas</h1>
    <div class="numero"><?php echo $visitas; ?></div>
    <p>Gracias por visitar esta página.</p>
  </div>
</body>
</html>
