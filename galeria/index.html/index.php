<?php
// Carpeta donde están las imágenes
$directorio = "imagenes/";

// Obtener lista de imágenes (solo archivos .jpg, .png, .jpeg)
$imagenes = glob($directorio . "*.{jpg,jpeg,png,gif}", GLOB_BRACE);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Galería de Imágenes</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #89f7fe, #66a6ff);
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    h1 {
      color: #fff;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
      margin: 30px 0;
    }

    .galeria {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      width: 90%;
      max-width: 1000px;
      margin-bottom: 40px;
    }

    .galeria img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      transition: transform 0.3s, box-shadow 0.3s;
      cursor: pointer;
    }

    .galeria img:hover {
      transform: scale(1.05);
      box-shadow: 0 6px 20px rgba(0,0,0,0.4);
    }

    /* Ventana emergente */
    .modal {
      display: none;
      position: fixed;
      z-index: 10;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.8);
      justify-content: center;
      align-items: center;
    }

    .modal img {
      max-width: 90%;
      max-height: 80%;
      border-radius: 15px;
      box-shadow: 0 0 30px rgba(255,255,255,0.4);
    }

    .cerrar {
      position: absolute;
      top: 20px;
      right: 40px;
      color: white;
      font-size: 35px;
      font-weight: bold;
      cursor: pointer;
    }
  </style>
</head>
<body>

  <h1>📸 Mi Galería de Imágenes</h1>

  <div class="galeria">
    <?php
      foreach ($imagenes as $img) {
        echo "<img src='$img' alt='Imagen'>";
      }
    ?>
  </div>

  <!-- Ventana modal -->
  <div id="modal" class="modal" onclick="cerrarModal()">
    <span class="cerrar">&times;</span>
    <img id="imagenGrande">
  </div>

  <script>
    // Mostrar imagen en ventana emergente
    const modal = document.getElementById('modal');
    const imagenGrande = document.getElementById('imagenGrande');

    document.querySelectorAll('.galeria img').forEach(img => {
      img.addEventListener('click', () => {
        modal.style.display = 'flex';
        imagenGrande.src = img.src;
      });
    });

    function cerrarModal() {
      modal.style.display = 'none';
    }
  </script>

</body>
</html>
