<?php
// app/views/users/index.php - Interface professionnelle de gestion des utilisateurs
$activeTab = 'users';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des utilisateurs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{background:#f0f2f5;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif}
        .container{max-width:1400px;margin:0 auto;padding:20px}
        .card{background:#fff;border-radius:20px;padding:25px;margin-bottom:25px;box-shadow:0 5px 20px rgba(0,0,0,0.08);border:none}
        .card-header{background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;border-radius:15px 15px 0 0;padding:15px 20px;margin:-25px -25px 20px -25px}
        .btn-back{background:#6c757d;color:#fff;padding:8px 20px;border-radius:10px;text-decoration:none;transition:.3s}
        .btn-back:hover{background:#5a6268;color:#fff}
        .badge-super{background:#dc3545;padding:5px 12px;border-radius:20px}
        .badge-admin{background:#ffc107;color:#333;padding:5px 12px;border-radius:20px}
        .badge-user{background:#17a2b8;padding:5px 12px;border-radius:20px}
        .table{background:#fff;border-radius:15px;overflow:hidden}
        .table th{background:#f8f9fa;color:#333;font-weight:600;border-bottom:2px solid #e0e0e0}
        .table td{vertical-align:middle}
        .btn-sm{padding:5px 12px;border-radius:8px;margin:2px}
        .permission-group{background:#f8f9fa;border-radius:12px;padding:15px;margin-bottom:15px}
        .permission-group h6{color:#667eea;margin-bottom:12px;font-weight:600}
        .form-check{display:inline-block;margin-right:20px;margin-bottom:8px}
        .form-check-input{width:18px;height:18px;cursor:pointer}
        .form-check-label{font-size:0.85rem;margin-left:5px;cursor:pointer}
        .modal-content{border-radius:20px;border:none}
        .modal-header{background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;border-radius:20px 20px 0 0}
        .btn-close-white{filter:brightness(0) invert(1)}
        .btn-primary-custom{background:linear-gradient(135deg,#667eea,#764ba2);border:none;padding:10px 25px;border-radius:10px;transition:.3s}
        .btn-primary-custom:hover{transform:translateY(-2px);box-shadow:0 5px 15px rgba(102,126,234,0.4)}
        .stat-badge{background:#e8f0fe;color:#667eea;padding:10px;border-radius:12px;text-align:center}
        .search-bar{background:#fff;border-radius:15px;padding:10px 20px;margin-bottom:20px;display:flex;gap:15px;align-items:center;box-shadow:0 2px 10px rgba(0,0,0,0.05)}
        .search-bar input{flex:1;border:none;padding:10px;outline:none}
        .search-bar button{background:linear-gradient(135deg,#667eea,#764ba2);border:none;color:#fff;padding:8px 20px;border-radius:10px}
    </style>
</head>
<body>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-users-cog me-2" style="color:#667eea"></i> Gestion des utilisateurs</h2>
        <a href="?action=dashboard" class="btn-back"><i class="fas fa-arrow-left"></i> Retour au dashboard</a>
    </div>
    
    <?php if(isset($_SESSION['message'])): ?>
        <div class="alert alert-<?= $_SESSION['message_type'] ?> alert-dismissible fade show"><?= $_SESSION['message'] ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
    <?php endif; ?>
    
    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-md-3"><div class="stat-badge"><i class="fas fa-users fa-2x mb-2 d-block"></i><h3><?= count($users) ?></h3><small>Utilisateurs total</small></div></div>
        <div class="col-md-3"><div class="stat-badge"><i class="fas fa-crown fa-2x mb-2 d-block"></i><h3><?= count(array_filter($users, fn($u)=>$u['role']=='super_admin')) ?></h3><small>Super Admins</small></div></div>
        <div class="col-md-3"><div class="stat-badge"><i class="fas fa-user-shield fa-2x mb-2 d-block"></i><h3><?= count(array_filter($users, fn($u)=>$u['role']=='admin')) ?></h3><small>Admins</small></div></div>
        <div class="col-md-3"><div class="stat-badge"><i class="fas fa-user fa-2x mb-2 d-block"></i><h3><?= count(array_filter($users, fn($u)=>$u['role']=='user')) ?></h3><small>Utilisateurs</small></div></div>
    </div>
    
    <!-- Formulaire d'ajout -->
    <div class="card">
        <div class="card-header"><i class="fas fa-user-plus me-2"></i> Ajouter un utilisateur</div>
        <div class="card-body">
            <form method="POST" action="?action=user-add" class="row g-3">
                <div class="col-md-3"><input type="text" name="username" class="form-control" placeholder="Nom d'utilisateur *" required></div>
                <div class="col-md-3"><input type="password" name="password" class="form-control" placeholder="Mot de passe *" required></div>
                <div class="col-md-2">
                    <select name="role" class="form-select">
                        <option value="user">👤 Utilisateur</option>
                        <option value="admin">👑 Administrateur</option>
                        <option value="super_admin">⭐ Super Admin</option>
                    </select>
                </div>
                <div class="col-md-2"><input type="text" name="nom" class="form-control" placeholder="Nom complet"></div>
                <div class="col-md-2"><button type="submit" class="btn btn-primary w-100"><i class="fas fa-save"></i> Ajouter</button></div>
            </form>
        </div>
    </div>
    
    <!-- Liste des utilisateurs -->
    <div class="card">
        <div class="card-header"><i class="fas fa-list me-2"></i> Liste des utilisateurs</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag"></i> ID</th>
                            <th><i class="fas fa-user"></i> Utilisateur</th>
                            <th><i class="fas fa-tag"></i> Rôle</th>
                            <th><i class="fas fa-envelope"></i> Email</th>
                            <th><i class="fas fa-calendar"></i> Créé le</th>
                            <th><i class="fas fa-clock"></i> Dernière connexion</th>
                            <th><i class="fas fa-cog"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $u): 
                            $perms = is_array($u['permissions']) ? $u['permissions'] : json_decode($u['permissions'] ?? '{}', true);
                            $roleClass = $u['role'] == 'super_admin' ? 'badge-super' : ($u['role'] == 'admin' ? 'badge-admin' : 'badge-user');
                            $roleIcon = $u['role'] == 'super_admin' ? '👑' : ($u['role'] == 'admin' ? '⚙️' : '👤');
                        ?>
                        <tr>
                            <td><?= $u['id'] ?></td>
                            <td>
                                <strong><?= htmlspecialchars($u['username']) ?></strong><br>
                                <small class="text-muted"><?= htmlspecialchars($u['nom'] ?? '-') ?></small>
                            </td>
                            <td><span class="badge <?= $roleClass ?>"><?= $roleIcon ?> <?= ucfirst($u['role']) ?></span></td>
                            <td><?= htmlspecialchars($u['email'] ?? '-') ?></td>
                            <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                            <td><?= $u['last_login'] ? date('d/m/Y H:i', strtotime($u['last_login'])) : '-' ?></td>
                            <td>
                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#permModal<?= $u['id'] ?>" title="Permissions"><i class="fas fa-key"></i></button>
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $u['id'] ?>" title="Modifier"><i class="fas fa-edit"></i></button>
                                <?php if($u['id'] != $_SESSION['user']['id']): ?>
                                <a href="?action=user-delete&id=<?= $u['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cet utilisateur ?')" title="Supprimer"><i class="fas fa-trash"></i></a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        
                        <!-- MODAL PERMISSIONS -->
                        <div class="modal fade" id="permModal<?= $u['id'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title"><i class="fas fa-key me-2"></i> Permissions - <?= htmlspecialchars($u['username']) ?></h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST" action="?action=user-permissions">
                                        <div class="modal-body">
                                            <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                            
                                            <div class="alert alert-info">
                                                <i class="fas fa-info-circle"></i> Définissez les droits d'accès pour cet utilisateur.
                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="permission-group">
                                                        <h6><i class="fas fa-warehouse me-2"></i> Gestion des stocks</h6>
                                                        <label class="form-check"><input type="checkbox" class="form-check-input" name="stocks_create" value="1" <?= ($perms['stocks_create']??false) ? 'checked' : '' ?>> <span class="form-check-label">➕ Créer mouvements</span></label>
                                                        <label class="form-check"><input type="checkbox" class="form-check-input" name="stocks_read" value="1" <?= ($perms['stocks_read']??true) ? 'checked' : '' ?>> <span class="form-check-label">👁️ Voir les stocks</span></label>
                                                        <label class="form-check"><input type="checkbox" class="form-check-input" name="stocks_update" value="1" <?= ($perms['stocks_update']??false) ? 'checked' : '' ?>> <span class="form-check-label">✏️ Modifier mouvements</span></label>
                                                        <label class="form-check"><input type="checkbox" class="form-check-input" name="stocks_delete" value="1" <?= ($perms['stocks_delete']??false) ? 'checked' : '' ?>> <span class="form-check-label">🗑️ Supprimer mouvements</span></label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="permission-group">
                                                        <h6><i class="fas fa-box me-2"></i> Gestion des produits</h6>
                                                        <label class="form-check"><input type="checkbox" class="form-check-input" name="produits_create" value="1" <?= ($perms['produits_create']??false) ? 'checked' : '' ?>> <span class="form-check-label">➕ Créer produits</span></label>
                                                        <label class="form-check"><input type="checkbox" class="form-check-input" name="produits_read" value="1" <?= ($perms['produits_read']??true) ? 'checked' : '' ?>> <span class="form-check-label">👁️ Voir produits</span></label>
                                                        <label class="form-check"><input type="checkbox" class="form-check-input" name="produits_update" value="1" <?= ($perms['produits_update']??false) ? 'checked' : '' ?>> <span class="form-check-label">✏️ Modifier produits</span></label>
                                                        <label class="form-check"><input type="checkbox" class="form-check-input" name="produits_delete" value="1" <?= ($perms['produits_delete']??false) ? 'checked' : '' ?>> <span class="form-check-label">🗑️ Supprimer produits</span></label>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="row mt-2">
                                                <div class="col-md-6">
                                                    <div class="permission-group">
                                                        <h6><i class="fas fa-store me-2"></i> Gestion des sites</h6>
                                                        <label class="form-check"><input type="checkbox" class="form-check-input" name="sites_read" value="1" <?= ($perms['sites_read']??false) ? 'checked' : '' ?>> <span class="form-check-label">👁️ Voir sites</span></label>
                                                        <label class="form-check"><input type="checkbox" class="form-check-input" name="sites_update" value="1" <?= ($perms['sites_update']??false) ? 'checked' : '' ?>> <span class="form-check-label">✏️ Modifier sites</span></label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="permission-group">
                                                        <h6><i class="fas fa-chart-line me-2"></i> Autres droits</h6>
                                                        <label class="form-check"><input type="checkbox" class="form-check-input" name="export" value="1" <?= ($perms['export']??false) ? 'checked' : '' ?>> <span class="form-check-label">📊 Exporter données (CSV)</span></label>
                                                        <?php if($u['role'] != 'super_admin'): ?>
                                                        <div class="mt-2 text-muted small"><i class="fas fa-lock"></i> Les Super Admins ont tous les droits</div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times"></i> Annuler</button>
                                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer les permissions</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        <!-- MODAL MODIFICATION -->
                        <div class="modal fade" id="editModal<?= $u['id'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-warning text-dark">
                                        <h5 class="modal-title"><i class="fas fa-edit me-2"></i> Modifier - <?= htmlspecialchars($u['username']) ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST" action="?action=user-update">
                                        <div class="modal-body">
                                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                            <div class="mb-3"><label>Nom d'utilisateur</label><input type="text" class="form-control" value="<?= htmlspecialchars($u['username']) ?>" readonly disabled></div>
                                            <div class="mb-3"><label>Nouveau mot de passe</label><input type="password" name="password" class="form-control" placeholder="Laisser vide pour ne pas changer"></div>
                                            <div class="mb-3"><label>Rôle</label><select name="role" class="form-select"><option value="user" <?= $u['role']=='user'?'selected':'' ?>>Utilisateur</option><option value="admin" <?= $u['role']=='admin'?'selected':'' ?>>Administrateur</option><option value="super_admin" <?= $u['role']=='super_admin'?'selected':'' ?>>Super Admin</option></select></div>
                                            <div class="mb-3"><label>Nom complet</label><input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($u['nom'] ?? '') ?>"></div>
                                            <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($u['email'] ?? '') ?>"></div>
                                            <div class="mb-3"><label><input type="checkbox" name="est_actif" value="1" <?= $u['est_actif'] ? 'checked' : '' ?>> Compte actif</label></div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>