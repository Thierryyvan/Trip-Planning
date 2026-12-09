<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { background: white; max-width: 500px; margin: 0 auto; padding: 30px; border-radius: 8px; }
        .code { font-size: 36px; font-weight: bold; letter-spacing: 8px; color: #3273dc; text-align: center; padding: 20px; background: #f0f4ff; border-radius: 8px; margin: 20px 0; }
        .footer { color: #888; font-size: 12px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Réinitialisation de mot de passe</h2>
        <p>Vous avez demandé à réinitialiser votre mot de passe sur <strong>Trip Planner</strong>.</p>
        <p>Voici votre code de réinitialisation :</p>
        <div class="code">{{ $code }}</div>
        <p>Ce code est valable <strong>15 minutes</strong>.</p>
        <p>Si vous n'avez pas demandé cette réinitialisation, ignorez cet email.</p>
        <div class="footer">Trip Planner — Ne répondez pas à cet email.</div>
    </div>
</body>
</html>