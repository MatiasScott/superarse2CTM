<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="img/logo.jpeg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso al Sistema de Asistencia</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <main class="login-container">
        <div class="login-card">
            <div class="login-header">
                <i class="fas fa-lock login-icon"></i>
                <h2>Acceso al Sistema de Asistencia</h2>
            </div>
            
            <?php if (!empty($errorMessage)): ?>
                <div class="message error-message">
                    <p><?= htmlspecialchars($errorMessage) ?></p>
                </div>
            <?php endif; ?>

            <form action="index.php?action=login" method="POST" class="login-form">
                <div class="form-group">
                    <label for="username">
                        <i class="fas fa-user-circle"></i> Usuario
                    </label>
                    <input type="text" id="username" name="username" required autocomplete="username">
                </div>
                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-key"></i> Contraseña
                    </label>
                    <input type="password" id="password" name="password" required autocomplete="current-password">
                </div>
                <button type="submit" class="btn-submit">Ingresar</button>
            </form>
        </div>
    </main>
</body>
</html>