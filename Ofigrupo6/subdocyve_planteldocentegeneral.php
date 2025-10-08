<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plantel Docente</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel&family=Lora&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.3.min.js"></script>
    <style>
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            background-color:#420000;
            display: flex;
            justify-content: flex-start;
            align-items: center;
            flex-direction: column;
            font-family: 'Lora', serif;
            color: #ffffffff;
            box-sizing: border-box;
            width: 100%;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Cinzel', serif;
            color: #ffffff;
            text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.4);
            margin-top: 40px;
            margin-bottom: 40px;
            text-align: center;
            padding: 0 15px;
        }

        .btns {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
            justify-content: center;
            padding: 20px;
            max-width: 800px;
            width: 90%;
        }

        .btn {
            background: white;
            border: 2px solid #800000;
            color: #800000;
            padding: 20px 40px;
            font-size: 18px;
            border-radius: 12px;
            box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.2);
            cursor: pointer;
            transition: transform 300ms ease, box-shadow 300ms ease, background 300ms ease, color 300ms ease;
            position: relative;
            overflow: hidden;
            font-family: 'Lora', serif;
            flex-grow: 1;
            min-width: 250px;
            text-align: center;
        }

        .btn:hover {
            transform: scale(1.08);
            box-shadow: 0px 12px 20px rgba(0, 0, 0, 0.3);
            background: #800000;
            color: white;
        }

        main {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px 0;
            flex-grow: 1;
        }

        @media (max-width: 768px) {
            h1 {font-size: 24px; margin-top: 30px; margin-bottom: 30px;}
            .btns {gap: 20px; padding: 15px; flex-direction: column; width: 95%;}
            .btn {padding: 18px 20px; font-size: 16px; min-width: auto; width: 100%;}
        }
    </style>
</head>

<body>

    <?php include 'cabeceraprincipal.php'; ?>

    <main>
        <h1>PLANTEL DOCENTE - UNIDAD EDUCATIVA THIOMOCO</h1>
        <div class="btns">
            <button class="btn prim" onclick="window.location.href='subplanteldocentegeneral_iniprim.php'">
                Docentes de Inicial y Primaria
            </button>
            <button class="btn secu" onclick="window.location.href='subplanteldocentegeneral_sec.php'">
                Docentes de Secundaria
            </button>
        </div>
    </main>

    <?php include 'piedepagina.php'; ?>

    <script>
        $(document).ready(function(){
            $('.btn').hover(function(){
                $(this).stop(true, true).animate({ opacity: 0.85 }, 200);
            }, function() {
                $(this).stop(true, true).animate({ opacity: 1 }, 100);
            });
        });
    </script>

</body>
</html>