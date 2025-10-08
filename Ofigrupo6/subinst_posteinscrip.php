<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Postulaciones-Inscripciones</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel&family=Lora&display=swap" rel="stylesheet">
    <style>
        body{
            margin: 0;
            font-family: 'Lora', serif;
            background: beige;
            color: #4a0000;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        h1, h2, h3, h4, h5, h6, .titulo_curso, u, b{
            font-family: 'Cinzel', serif;
            color: #ffffff;
        }
        .contenedor_inscripciones{
            max-width: 1300px;
            width: 95%;
            margin: 40px auto 60px;
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .columna_tablero{
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 20px;
            align-items: center;
        }
        .tarjeta_info{
            background-color: #4a0000;
            border-radius: 25px;
            padding: 1.25em;
            box-shadow: 6px 6px 12px #6a0000, -6px -6px 12px #ff6f6f;
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: default;
            user-select: none;
            width: 100%;
            max-width: 600px;
            margin-bottom: 30px;
        }
        .tarjeta_info:hover{
            transform: translateY(-8px);
            box-shadow: 12px 12px 24px #611515, -12px -12px 24px #cc6b6b, 0 0 20px 4px #ffb3b3;
        }
        .carrusel_galeria{
            background-image: url("img/IMG-20250729-WA0007.jpg");
            background-size: auto;
            background-position: center;
            height: 250px;
            width: 100%;
            border-radius: 12px;
            animation: slide 10s infinite;
            margin-top: 20px;
            box-shadow: 0 4px 15px rgba(53, 1, 1, 0.833);
        }
        @keyframes slide{
            25%{ background-image: url("img/IMG-20250729-WA0027.jpg"); }
            50%{ background-image: url("img/IMG-20250729-WA0010.jpg"); }
            75%{ background-image: url("img/IMG-20250729-WA0025.jpg"); }
        }
        
        @media (max-width: 768px){ 
            .contenidoHeader{ flex-direction: column; align-items: flex-start; gap: 15px; }
            .columna_tablero{ width: 100%; height: auto; }
            .tarjeta_info{ width: 90%; }
            .tituloLogo h1{ font-size: 1.2rem; }
            .elementoNavegacion{ padding: 10px 15px; }
            .titulo_curso{ font-size: 1.5rem; }
        }
    </style>
</head>
<body>

    <?php include 'cabeceraprincipal.php'; ?>

    <div class="contenedor_inscripciones">
        <section class="columna_tablero">
            <div class="tarjeta_info">
                <div class="titulo_curso">Inscripciones</div>
                <div class="cuerpo_info">
                    <u>1. Etapas del Proceso de Inscripción</u><br>
                    <ul>
                        <b>Preinscripción (Estudiantes nuevos)</b>
                        <li>Completar el formulario de inscripción (disponible en línea o en la secretaría).</li>
                        <li>Realizar una entrevista de admisión (se agenda tras la preinscripción).<br></li>
                        <b>Inscripción (Estudiantes antiguos)</b>
                        <li>Actualización de datos personales.</li>
                        <li>Confirmación de vacantes y estado académico.<br></li>
                    </ul>
                    <u>2. Requisitos para la Inscripción</u><br>
                    <b>Para estudiantes nuevos:<br></b>
                    <li>Formulario de inscripción completo (en línea o en la secretaría).</li>
                    <li>Certificado de nacimiento (original o copia legalizada).</li>
                    <li>Certificado de estudios del último año escolar.</li>
                    <li>Fotocopia de cédula de identidad del estudiante o apoderado.</li>
                    <li>2 fotos tamaño carnet del estudiante.</li>
                    <li>Entrevista de admisión, que se agendará tras la preinscripción.<br></li>
                    <b>Para estudiantes antiguos:<br></b>
                    <li>Actualización de datos personales.</li>
                    <li>Certificado de alumno regular (si se solicita otra institución).</li>
                    <li>Estar al día en compromisos académicos y financieros.</li>
                    <u>3. Información de Matrícula</u><br>
                    <ul>
                        <li>Modalidad: Presencial (en la secretaría del colegio).</li>
                        <li>Horario de atención: Lunes a viernes, de 08:30 a 13:00 hrs.</li>
                        <li>Valor de matrícula: [Indicar monto si aplica o señalar "gratuita"]</li>.
                    </ul>
                    <u>4. Observaciones Importantes</u><br>
                    Los cupos de matrícula se garantizan solo una vez entregada toda la documentación y realizado el pago (si corresponde).
                    La no presentación dentro de los plazos establecidos puede resultar en la pérdida del cupo.
                    Para cualquier consulta, puedes escribirnos a [correo@colegio.cl] o llamarnos al [teléfono de contacto].
                </div>
            </div>
        </section>

        <section class="columna_tablero">
            <div class="carrusel_galeria"></div>
            <div class="carrusel_galeria"></div>
        </section>
    </div>

        <?php include 'piedepagina.php'; ?>

</body>
</html>