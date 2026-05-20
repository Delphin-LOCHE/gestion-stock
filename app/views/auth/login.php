<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - Gestion Stock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 450px;
            margin: auto;
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .login-header i { font-size: 3rem; margin-bottom: 15px; }
        .login-header h2 { margin: 0; font-size: 1.5rem; }
        .login-body { padding: 30px; }
        .btn-login {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            padding: 12px;
            width: 100%;
            color: white;
            font-weight: bold;
            border-radius: 10px;
        }
        .demo-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="login-card">
        <div class="login-header">
            <i class="fas fa-boxes"></i>
            <h2>Gestion de Stock</h2>
            <p class="mb-0">Système professionnel</p>
        </div>
        <div class="login-body">
            <?php if(isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nom d'utilisateur</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mot de passe</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn-login">Se connecter</button>
            </form>
            <div class="demo-info">
                <strong>Comptes démo :</strong><br>
                <i class="fas fa-crown text-warning"></i> superadmin / admin123 - Accès total<br>
                <i class="fas fa-user-shield text-info"></i> admin / admin123 - Gestion<br>
                <i class="fas fa-user text-success"></i> user / user123 - Consultation
            </div>
        </div>
    </div>
</div>
</body>
</html>