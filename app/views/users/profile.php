<?php
// app/views/users/profile.php
$activeTab = 'profile';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon profil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body{background:#f0f2f5;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif}
        .container{padding:20px;max-width:600px;margin:0 auto}
        .card{background:#fff;border-radius:15px;padding:25px;box-shadow:0 2px 10px rgba(0,0,0,0.05)}
        .avatar{width:100px;height:100px;background:linear-gradient(135deg,#667eea,#764ba2);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px}
        .avatar i{font-size:3rem;color:#fff}
        .btn-back{background:#6c757d;color:#fff;padding:8px 20px;border-radius:8px;text-decoration:none}
    </style>
</head>
<body>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2><i class="fas fa-user-circle me-2"></i> Mon profil</h2>
        <a href="?action=dashboard" class="btn-back"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>
    
    <?php if(isset($_SESSION['message'])): ?>
        <div class="alert alert-<?= $_SESSION['message_type'] ?>"><?= $_SESSION['message'] ?></div>
        <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
    <?php endif; ?>
    
    <div class="card">
        <div class="avatar"><i class="fas fa-user"></i></div>
        <h4 class="text-center"><?= htmlspecialchars($user['username']) ?></h4>
        <p class="text-center text-muted">
            <span class="badge <?= $user['role'] == 'super_admin' ? 'bg-danger' : ($user['role'] == 'admin' ? 'bg-warning' : 'bg-info') ?>">
                <?= ucfirst($user['role']) ?>
            </span>
        </p>
        
        <form method="POST" action="?action=user-update-profile">
            <div class="mb-3"><label>Nom d'utilisateur</label><input type="text" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" readonly disabled></div>
            <div class="mb-3"><label>Nom complet</label><input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($user['nom'] ?? '') ?>"></div>
            <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>"></div>
            <div class="mb-3"><label>Nouveau mot de passe</label><input type="password" name="password" class="form-control" placeholder="Laisser vide pour ne pas changer"></div>
            <div class="mb-3"><label>Confirmer le mot de passe</label><input type="password" name="password_confirm" class="form-control" placeholder="Confirmer le mot de passe"></div>
            <button type="submit" name="update_profile" class="btn btn-primary w-100"><i class="fas fa-save"></i> Mettre à jour</button>
        </form>
        
        <hr>
        <div class="text-muted small">
            <p><i class="fas fa-calendar"></i> Compte créé le : <?= date('d/m/Y H:i', strtotime($user['created_at'])) ?></p>
            <?php if($user['last_login']): ?>
            <p><i class="fas fa-clock"></i> Dernière connexion : <?= date('d/m/Y H:i', strtotime($user['last_login'])) ?></p>
            <p><i class="fas fa-network-wired"></i> Dernière IP : <?= htmlspecialchars($user['last_ip'] ?? '-') ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>