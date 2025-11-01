<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erreur de licence</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #343a40;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 30px;
            text-align: center;
        }
        h1 {
            color: #dc3545;
            margin-bottom: 20px;
        }
        p {
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .contact {
            background-color: #f8f9fa;
            border-radius: 6px;
            padding: 15px;
            margin-top: 30px;
        }
        .logo {
            margin-bottom: 30px;
            max-width: 150px;
        }
        .error-code {
            font-family: monospace;
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 4px;
            margin: 20px 0;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <div class="container">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo">
        <h1>Erreur de licence</h1>
        
        <p>{{ $message ?? 'Cette application a été désactivée en raison d\'un problème de licence.' }}</p>
        
        <div class="error-code">
            Code d'erreur: {{ md5(request()->ip() . date('Y-m-d')) }}
        </div>
        
        <p>Cette application est protégée par des droits d'auteur et nécessite une licence valide pour fonctionner.</p>
        
        <div class="contact">
            <p>Pour résoudre ce problème, veuillez contacter :</p>
            <p><strong>Mohamed Elkhouli</strong><br>
            Email: mohamedelkhouliS@gmail.com</p>
        </div>
    </div>
</body>
</html>
