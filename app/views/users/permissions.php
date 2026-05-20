<?php
// app/views/users/permissions.php
?>
<div class="card">
    <div class="card-header">Permissions pour : <?= htmlspecialchars($user['username']) ?></div>
    <div class="card-body">
        <form method="POST" action="?action=user-permissions">
            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
            <div class="row">
                <div class="col-md-6">
                    <h5>Permissions de consultation</h5>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="can_view_stock" value="1" <?= $perms['can_view_stock'] ? 'checked' : '' ?>> <label>Voir les stocks</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="can_view_products" value="1" <?= $perms['can_view_products'] ? 'checked' : '' ?>> <label>Voir les produits</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="can_view_sites" value="1" <?= $perms['can_view_sites'] ? 'checked' : '' ?>> <label>Voir les sites</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="can_view_users" value="1" <?= $perms['can_view_users'] ? 'checked' : '' ?>> <label>Voir les utilisateurs</label></div>
                </div>
                <div class="col-md-6">
                    <h5>Permissions de modification</h5>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="can_edit_stock" value="1" <?= $perms['can_edit_stock'] ? 'checked' : '' ?>> <label>Modifier les stocks</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="can_edit_products" value="1" <?= $perms['can_edit_products'] ? 'checked' : '' ?>> <label>Modifier les produits</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="can_edit_sites" value="1" <?= $perms['can_edit_sites'] ? 'checked' : '' ?>> <label>Modifier les sites</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="can_edit_users" value="1" <?= $perms['can_edit_users'] ? 'checked' : '' ?>> <label>Modifier les utilisateurs</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="can_export" value="1" <?= $perms['can_export'] ? 'checked' : '' ?>> <label>Exporter les données</label></div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Enregistrer les permissions</button>
        </form>
    </div>
</div>