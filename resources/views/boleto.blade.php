{{-- filepath: f:\Proyectos\boda_barbara\resources\views\boleto.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Boleto de Invitación</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            background: #fff;
            color: #111;
            font-family: 'Montserrat', Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .boleto-container {
            max-width: 400px;
            margin: 40px auto;
            border: 2px dashed #111;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 2px 16px rgba(0,0,0,0.06);
            padding: 32px 24px;
            text-align: center;
        }
        .boleto-title {
            font-family: 'Playfair Display', serif;
            font-size: 2em;
            letter-spacing: 2px;
            margin-bottom: 10px;
            color: #111;
        }
        .boleto-nombres {
            font-size: 1.2em;
            font-weight: bold;
            margin-bottom: 18px;
            color: #222;
        }
        .boleto-info {
            font-size: 1em;
            margin-bottom: 10px;
            color: #444;
        }
        .boleto-fecha {
            font-size: 1.1em;
            margin: 18px 0 10px 0;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .boleto-codigo {
            margin: 24px 0 0 0;
            font-size: 0.95em;
            color: #888;
            letter-spacing: 2px;
        }
        .boleto-footer {
            margin-top: 30px;
            font-size: 0.9em;
            color: #aaa;
        }
        .boleto-logo {
            width: 60px;
            margin-bottom: 18px;
            filter: grayscale(100%);
        }
        @media (max-width: 500px) {
            .boleto-container {
                padding: 18px 5px;
            }
        }
    </style>
</head>
<body>
    <div class="boleto-container">
        {{-- Logo minimalista (puedes cambiar la ruta si tienes un logo en blanco y negro) --}}
        
        <div class="boleto-title">BARBARA & RODRIGO</div>
        <div class="boleto-nombres">
            {{-- Aquí va el nombre del invitado --}}
            {{ $nombre ?? 'Invitado(a)' }}
        </div>
        <div class="boleto-info">
            Ceremonia: Parroquia San Pedro Apóstol<br>
            18:00 hrs<br>
            Av. Hidalgo 75, Zapopan, Jal.
        </div>
        <div class="boleto-info">
            Recepción: Quinta Carolina<br>
            20:00 hrs<br>
            Calle 1° de Enero Ote, Col. Nuevo México, 45138 Jal.
        </div>
        <div class="boleto-fecha">
            29 · NOV · 2025
        </div>
        <div class="boleto-footer">
            Presenta este boleto en la entrada.<br>
            <span style="font-size:0.85em;">Formal</span>
        </div>
    </div>
</body>