<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pie de página</title>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    * {
      font-family: "Cinzel", sans-serif;
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    footer {
      width: 100%;
      background: linear-gradient(to right, #7c0b0b, #a32929);
      color: #f7ebdd;
      padding: 40px 20px;
    }
    .contenedor_pie {
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 20px;
      max-width: 1200px;
      margin: auto;
    }
    .seccion_pie {
      flex: 1 1 250px;
    }
    .titulo_escuela {
      font-size: 32px;
      text-transform: uppercase;
      letter-spacing: 1px;
      margin-bottom: 10px;
    }
    .titulo_seccion {
      font-size: 20px;
      text-transform: uppercase;
      margin-bottom: 10px;
    }
    p {
      font-size: 15px;
      margin: 5px 0;
    }
    .enlace_contacto {
      color: #f7ebdd;
      text-decoration: underline;
    }
    .formulario_comentario {
      background: #570a0a;
      padding: 15px;
      border-radius: 8px;
    }
    label {
      display: block;
      margin-top: 8px;
      font-weight: bold;
      font-size: 14px;
      color: #f7ebdd;
    }
    input, textarea, button {
      font-family: 'Cinzel', sans-serif;
    }
    input, textarea {
      width: 100%;
      padding: 6px;
      margin-top: 4px;
      border: none;
      border-radius: 4px;
    }
    textarea {
      background-color: #fdf0d5;
      color: #7c0b0b;
      font-weight: bold;
    }
    .boton_enviar {
      margin-top: 12px;
      padding: 8px 12px;
      background: #a32929;
      color: #fff;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      transition: background 0.3s;
      text-transform: uppercase;
    }
    .boton_enviar:hover {
      background: #7c0b0b;
    }
    .iconos_redes {
      display: flex;
      gap: 10px;
      align-items: center;
      flex-wrap: wrap;
      margin-top: 5px;
    }
    .icono_facebook, .icono_instagram, .icono_whatsapp {
      width: 40px;
      height: 40px;
      border-radius: 20%;
      background-color: white;
      padding: 5px;
      transition: transform 0.3s ease;
    }
    .icono_facebook:hover, .icono_instagram:hover, .icono_whatsapp:hover {
      transform: scale(1.1);
      background-color: #f0f0f0;
    }
    .derechos {
      text-align: center;
      margin-top: 20px;
      font-size: 14px;
      color: #f7ebdd;
    }
    @media screen and (max-width: 768px){
      .contenedor_pie {flex-direction: column; text-align: center;}
      .iconos_redes {justify-content: center;}
      .formulario_comentario {width: 100%;}
    }
  </style>
</head>
<body>
  <footer>
    <div class="contenedor_pie">

      <div class="seccion_pie">
        <h3 class="titulo_escuela">Unidad Educativa Thiomoco</h3>
      </div>

      <div class="seccion_pie">
        <h4 class="titulo_seccion">Contáctanos</h4>
        <p><strong>Dirección:</strong> Cantón Machajmarca, Distrito Escolar de Vinto, Cochabamba</p>
        <p><strong>Teléfonos:</strong> 
          <a class="enlace_contacto" href="tel:+4285610">(4) 428-5610</a> — 
          <a class="enlace_contacto" href="tel:+59170309818">70309818</a> — 
          <a class="enlace_contacto" href="tel:+59168516690">68516690</a>
        </p>
        <p><strong>Correo electrónico:</strong> 
          <a class="enlace_contacto" href="mailto:unidadeducativathiomoco@thiomoco.edu.bo">
            unidadeducativathiomoco@thiomoco.edu.bo
          </a>
        </p>
        <p><strong>Horario de atención:</strong> Lunes a Viernes de 08:00 a 12:30</p>
      </div>

      <div class="seccion_pie">
        <h4 class="titulo_seccion">Redes Sociales</h4>
        <div class="iconos_redes">
          <a href="https://www.facebook.com/p/Unidad-Educativa-Thiomoco-100068567814843/?locale=es_LA" target="_blank">
            <img src="img/facebook.jpg" alt="Facebook" class="icono_facebook">
          </a>
          <a href="https://www.instagram.com" target="_blank">
            <img src="img/instagram.jpg" alt="Instagram" class="icono_instagram">
          </a>
          <a href="https://wa.me/59170381253" target="_blank">
            <img src="img/whatsapp.jpg" alt="WhatsApp" class="icono_whatsapp">
          </a>
        </div>
      </div>

      <div class="seccion_pie">
        <h4 class="titulo_seccion">Deja tu comentario</h4>
        <form method="POST" action="guardar_comentario.php" class="formulario_comentario" id="formulario_comentario">
          <label for="nombre_usuario">Nombre:</label>
          <input type="text" name="nombre" id="nombre_usuario" required>

          <label for="mensaje_usuario">Comentario:</label>
          <textarea name="mensaje" id="mensaje_usuario" rows="3" required></textarea>

          <button type="submit" class="boton_enviar" id="boton_enviar_comentario">Enviar</button>
        </form>
      </div>

    </div>

    <div class="derechos">
      © Todos los derechos reservados
    </div>
  </footer>

  <script>
    document.getElementById('boton_enviar_comentario').addEventListener('click', function(e) {
      e.preventDefault();
      Swal.fire({
        title: '¿Estás seguro?',
        text: "¿Deseas enviar tu comentario?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: 'rgba(110, 2, 2, 1)',
        cancelButtonColor: '#17004eff',
        confirmButtonText: 'Sí, enviar',
        cancelButtonText: 'Cancelar'
      }).then((result) => {
        if (result.isConfirmed) {
          Swal.fire({
            title: '¡Éxito!',
            text: 'Comentario enviado correctamente.',
            icon: 'success',
            confirmButtonText: 'Aceptar'
          }).then(() => {
            document.getElementById('formulario_comentario').reset();
          });
        }
      });
    });
  </script>
</body>
</html>
