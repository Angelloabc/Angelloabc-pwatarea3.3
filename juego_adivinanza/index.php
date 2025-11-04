<?php
// Generar número aleatorio entre 1 y 10
$numero_aleatorio = rand(1, 10);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Juego de Adivinanza</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #667eea, #764ba2);
      color: white;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      flex-direction: column;
    }

    .contenedor {
      background: rgba(0, 0, 0, 0.3);
      padding: 40px;
      border-radius: 20px;
      text-align: center;
      box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    }

    h1 {
      margin-bottom: 20px;
    }

    input {
      padding: 10px;
      border-radius: 5px;
      border: none;
      width: 80px;
      text-align: center;
      font-size: 18px;
      margin-bottom: 15px;
    }

    button {
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      background-color: #FFD700;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background-color: #FFC300;
    }

    #mensaje {
      margin-top: 20px;
      font-size: 20px;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="contenedor">
    <h1>🎯 Juego de Adivinanza</h1>
    <p>Estoy pensando en un número entre <strong>1 y 10</strong>. ¡Adivina cuál es!</p>

    <input type="number" id="intento" min="1" max="10" placeholder="Tu número">
    <button onclick="verificar()">Adivinar</button>

    <p id="mensaje"></p>
  </div>

  <script>
    // Obtenemos el número aleatorio generado por PHP
    const numeroSecreto = <?php echo $numero_aleatorio; ?>;
    let intentos = 0;

    function verificar() {
      const intento = parseInt(document.getElementById('intento').value);
      const mensaje = document.getElementById('mensaje');
      intentos++;

      if (isNaN(intento) || intento < 1 || intento > 10) {
        mensaje.textContent = "⚠️ Ingresa un número válido entre 1 y 10.";
        return;
      }

      if (intento === numeroSecreto) {
        mensaje.textContent = `🎉 ¡Correcto! El número era ${numeroSecreto}. Lo lograste en ${intentos} intento(s).`;
        mensaje.style.color = "#00FF7F";
      } else if (intento < numeroSecreto) {
        mensaje.textContent = "🔼 El número secreto es mayor.";
        mensaje.style.color = "#FFD700";
      } else {
        mensaje.textContent = "🔽 El número secreto es menor.";
        mensaje.style.color = "#FF6347";
      }
    }
  </script>
</body>
</html>
