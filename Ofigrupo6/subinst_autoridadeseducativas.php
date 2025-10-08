<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autoridades educativas</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel&family=Lora&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .tabla-autoridades {
            display: none; 
        }
        
        h1 {
            opacity: 0;
        }
        
        .btn-atras {
            opacity: 0; 
        }

        body {
            font-family: 'Lora', serif;
            background-color:#420000;
            color: #333;
            margin: 0;
            padding: 0;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        .content-container {
            width: 100%;
            max-width: 1200px;
            padding: 40px 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        h1 {
            font-family: 'Cinzel', serif;
            text-align: center;
            color: #ffffff;
            margin-bottom: 30px;
            font-size: 2.5rem;
            position: relative;
        }
        
        .titulo-linea::after {
            content: "";
            display: block;
            width: 60px;
            height: 4px;
            background: #ffffff;
            margin: 10px auto 0;
            border-radius: 2px;
        }
        
        .tabla-autoridades {
            width: 90%;
            max-width: 900px;
            border-collapse: collapse;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            animation: fadeIn 1s ease-in-out;
            margin: 0 auto;
        }
        
        th {
            background-color: #8B0000;
            color: white;
            padding: 16px;
            font-size: 1rem;
            letter-spacing: 0.5px;
            text-align: left;
        }
        
        td {
            padding: 14px 16px;
            border-bottom: 1px solid #f1f1f1;
            font-size: 0.95rem;
        }
        
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        tr:hover {
            background-color: #ffe6e6;
            transition: background-color 0.3s ease;
        }
        
        .cargo {
            font-weight: bold;
            color: #B22222;
        }
        
        .btn-atras {
            display: block;
            margin: 30px auto;
            padding: 12px 28px;
            font-size: 1rem;
            background-color: #ffffff;
            border: none;
            border-radius: 25px;
            color: #B22222;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .btn-atras:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            h1 {font-size: 2rem; margin-bottom: 20px;}
            .tabla-autoridades {width: 100%; border-radius: 10px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);}
            thead {display: none;}
            .tabla-autoridades, tbody, tr, td {display: block; width: 100%;}
            tr {
                border: 1px solid #ddd;
                margin-bottom: 20px;
                border-radius: 8px;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
                background-color: white;
                border-bottom: 3px solid #8B0000;
            }
            td {border-bottom: none; text-align: right; padding-left: 50%; position: relative; border-radius: 0;}
            td::before {content: attr(data-label); position: absolute; left: 10px; width: 45%; padding-right: 10px; white-space: nowrap; text-align: left; font-weight: bold; color: #8B0000;}
            .cargo {color: #333; font-weight: 600;}
            .btn-atras {padding: 10px 20px; font-size: 0.9rem;}
        }
    </style>
</head>

<body>
    <?php include 'cabeceraprincipal.php'; ?>

    <div class="content-container">
        <h1 class="titulo-linea">AUTORIDADES EDUCATIVAS</h1>
        <table class="tabla-autoridades">
            <thead>
                <tr>
                    <th>Nº</th>
                    <th>NOMBRES COMPLETOS</th>
                    <th>CARGO</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td data-label="Nº">1</td>
                    <td data-label="NOMBRES COMPLETOS">LIC. ROSE MARY FLORES ARRATIA</td>
                    <td class="cargo" data-label="CARGO">DIRECTORA</td>
                </tr>
                <tr>
                    <td data-label="Nº">2</td>
                    <td data-label="NOMBRES COMPLETOS">CASTILLO VARGAS ABIGAIL</td>
                    <td class="cargo" data-label="CARGO">SECRETARIA</td>
                </tr>
                <tr>
                    <td data-label="Nº">3</td>
                    <td data-label="NOMBRES COMPLETOS">JHANET CHACON MAMANI</td>
                    <td class="cargo" data-label="CARGO">PORTERA</td>
                </tr>
            </tbody>
        </table>

        <button class="btn-atras">VOLVER</button>
    </div>

    <?php include 'piedepagina.php'; ?>
    
    <script>
        $(document).ready(function() {
            $('h1').animate({opacity: 1}, 800, function() {
                $('.tabla-autoridades').slideDown(1200, function() {
                    $('.btn-atras').animate({opacity: 1}, 500);
                });
            });

            $('.btn-atras').click(function() {
                $(this).fadeOut(200); 

                $('.tabla-autoridades').slideUp(800, function() {
                    $('h1').fadeOut(500, function() {
                        history.back();
                    });
                });
            });
        });
    </script>
</body>
</html>