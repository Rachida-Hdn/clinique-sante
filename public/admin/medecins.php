<?php
require_once __DIR__ . '/../../config/config.php';
requireRole('admin');
require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/Medecin.php';
require_once __DIR__ . '/../../models/Specialite.php';

$pageTitle = 'Gestion des Médecins';
$activeMenu = 'medecins';
$sidebarLinks = require __DIR__ . '/_sidebar.php';

$userModel = new User();
$medecinModel = new Medecin();
$specialiteModel = new Specialite();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add' && verifyCsrf()) {
    $email = clean($_POST['email']);
    if ($userModel->emailExists($email)) {
        setFlash('danger', 'Cet email est déjà utilisé.');
    } else {
        $userId = $userModel->create([
            'nom' => clean($_POST['nom']), 'prenom' => clean($_POST['prenom']),
            'email' => $email, 'telephone' => clean($_POST['telephone']),
            'password' => $_POST['password'] ?: 'Medecin@123', 'role' => 'medecin',
        ]);
        $medecinModel->create($userId, [
            'specialite_id' => $_POST['specialite_id'] ?: null, 'num_ordre' => clean($_POST['num_ordre']),
            'description' => clean($_POST['description']), 'tarif_consultation' => $_POST['tarif_consultation'] ?: 200,
            'horaire_debut' => $_POST['horaire_debut'] ?: '09:00', 'horaire_fin' => $_POST['horaire_fin'] ?: '17:00',
        ]);
        setFlash('success', 'Médecin ajouté avec succès.');
    }
    redirect('admin/medecins.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'edit' && verifyCsrf()) {
    $medecinId = (int)$_POST['medecin_id'];
    $medecin = $medecinModel->findById($medecinId);
    if ($medecin) {
        $userModel->updateProfile((int)$medecin['user_id'], [
            'nom' => clean($_POST['nom']), 'prenom' => clean($_POST['prenom']), 'telephone' => clean($_POST['telephone']),
        ]);
        $medecinModel->update($medecinId, [
            'specialite_id' => $_POST['specialite_id'] ?: null, 'num_ordre' => clean($_POST['num_ordre']),
            'description' => clean($_POST['description']), 'tarif_consultation' => $_POST['tarif_consultation'] ?: 200,
            'horaire_debut' => $_POST['horaire_debut'] ?: '09:00', 'horaire_fin' => $_POST['horaire_fin'] ?: '17:00',
        ]);
        setFlash('success', 'Médecin mis à jour.');
    }
    redirect('admin/medecins.php');
}

if (isset($_GET['delete'])) {
    $medecinModel->delete((int)$_GET['delete']);
    setFlash('success', 'Médecin supprimé.');
    redirect('admin/medecins.php');
}

$search = clean($_GET['q'] ?? '');
$specialiteFiltre = !empty($_GET['specialite_id']) ? (int)$_GET['specialite_id'] : null;
$medecins = ($search || $specialiteFiltre) ? $medecinModel->searchAndFilter($search, $specialiteFiltre) : $medecinModel->getAllWithDetails();
$specialites = $specialiteModel->getAll();

require_once __DIR__ . '/../partials/dashboard-header.php';
?>

<div class="panel">
    <div class="panel-header">
        <h3>Liste des médecins (<?= count($medecins) ?>)</h3>
        <button class="btn btn-primary btn-sm" onclick="document.getElementById('addModal').style.display='flex'">
            <i class="fa-solid fa-plus"></i> Ajouter un médecin
        </button>
    </div>
    <form method="GET" style="display:flex; gap:10px; margin-bottom:18px; flex-wrap:wrap;">
        <div class="input-wrap" style="max-width:280px; flex:1;">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="q" class="form-control" placeholder="Rechercher un médecin (nom, email)..." value="<?= clean($search) ?>">
        </div>
        <select name="specialite_id" class="form-control" style="max-width:220px; padding-left:12px;" onchange="this.form.submit()">
            <option value="">Toutes les spécialités</option>
            <?php foreach ($specialites as $s): ?>
                <option value="<?= $s['id'] ?>" <?= $specialiteFiltre == $s['id'] ? 'selected' : '' ?>><?= clean($s['nom']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-outline btn-sm"><i class="fa-solid fa-filter"></i> Filtrer</button>
        <?php if ($search || $specialiteFiltre): ?>
            <a href="<?= BASE_URL ?>/admin/medecins.php" class="btn btn-outline btn-sm">Réinitialiser</a>
        <?php endif; ?>
    </form>

    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>Médecin</th><th>Spécialité</th><th>Email</th><th>Téléphone</th><th>Tarif</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if (empty($medecins)): ?>
                <tr><td colspan="7" style="text-align:center; color:var(--text-muted); padding:24px;">Aucun médecin.</td></tr>
            <?php endif; ?>
            <?php foreach ($medecins as $m): ?>
                <tr>
                    <td><span class="table-avatar"><?= strtoupper(substr($m['prenom'],0,1).substr($m['nom'],0,1)) ?></span>Dr. <?= clean($m['prenom'] . ' ' . $m['nom']) ?></td>
                    <td><?= clean($m['specialite_nom'] ?: '-') ?></td>
                    <td><?= clean($m['email']) ?></td>
                    <td><?= clean($m['telephone'] ?: '-') ?></td>
                    <td><?= formatMontant($m['tarif_consultation']) ?></td>
                    <td><span class="badge <?= statutBadgeClass($m['statut']) ?>"><?= ucfirst($m['statut']) ?></span></td>
                    <td style="white-space:nowrap;">
                        <button class="btn-icon" title="Modifier" onclick='openEdit(<?= json_encode($m) ?>)'><i class="fa-solid fa-pen"></i></button>
                        <a class="btn-icon danger" title="Supprimer" href="?delete=<?= $m['id'] ?>" onclick="return confirm('Supprimer ce médecin ?')"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="addModal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header"><h3>Ajouter un médecin</h3><span onclick="document.getElementById('addModal').style.display='none'">&times;</span></div>
        <form method="POST">
            <?= csrfField() ?><input type="hidden" name="action" value="add">
            <div class="form-grid">
                <div class="form-group"><label>Nom *</label><input type="text" name="nom" class="form-control" style="padding-left:12px;" required></div>
                <div class="form-group"><label>Prénom *</label><input type="text" name="prenom" class="form-control" style="padding-left:12px;" required></div>
                <div class="form-group"><label>Email *</label><input type="email" name="email" class="form-control" style="padding-left:12px;" required></div>
                <div class="form-group"><label>Téléphone</label><input type="text" name="telephone" class="form-control" style="padding-left:12px;"></div>
                <div class="form-group"><label>Spécialité</label>
                    <select name="specialite_id" class="form-control">
                        <option value="">-- Choisir --</option>
                        <?php foreach ($specialites as $s): ?><option value="<?= $s['id'] ?>"><?= clean($s['nom']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group"><label>N° Ordre</label><input type="text" name="num_ordre" class="form-control" style="padding-left:12px;"></div>
                <div class="form-group"><label>Tarif consultation (DH)</label><input type="number" step="0.01" name="tarif_consultation" class="form-control" style="padding-left:12px;" value="200"></div>
                <div class="form-group"><label>Mot de passe initial</label><input type="text" name="password" class="form-control" style="padding-left:12px;" placeholder="Medecin@123"></div>
                <div class="form-group"><label>Horaire début</label><input type="time" name="horaire_debut" class="form-control" style="padding-left:12px;" value="09:00"></div>
                <div class="form-group"><label>Horaire fin</label><input type="time" name="horaire_fin" class="form-control" style="padding-left:12px;" value="17:00"></div>
            </div>
            <div class="form-group"><label>Description</label><textarea name="description" class="form-control"></textarea></div>
            <button type="submit" class="btn btn-primary btn-block">Enregistrer</button>
        </form>
    </div>
</div>

<div id="editModal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header"><h3>Modifier le médecin</h3><span onclick="document.getElementById('editModal').style.display='none'">&times;</span></div>
        <form method="POST">
            <?= csrfField() ?><input type="hidden" name="action" value="edit"><input type="hidden" name="medecin_id" id="e_id">
            <div class="form-grid">
                <div class="form-group"><label>Nom *</label><input type="text" name="nom" id="e_nom" class="form-control" style="padding-left:12px;" required></div>
                <div class="form-group"><label>Prénom *</label><input type="text" name="prenom" id="e_prenom" class="form-control" style="padding-left:12px;" required></div>
                <div class="form-group"><label>Téléphone</label><input type="text" name="telephone" id="e_telephone" class="form-control" style="padding-left:12px;"></div>
                <div class="form-group"><label>Spécialité</label>
                    <select name="specialite_id" id="e_specialite" class="form-control">
                        <option value="">-- Choisir --</option>
                        <?php foreach ($specialites as $s): ?><option value="<?= $s['id'] ?>"><?= clean($s['nom']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group"><label>N° Ordre</label><input type="text" name="num_ordre" id="e_num_ordre" class="form-control" style="padding-left:12px;"></div>
                <div class="form-group"><label>Tarif consultation (DH)</label><input type="number" step="0.01" name="tarif_consultation" id="e_tarif" class="form-control" style="padding-left:12px;"></div>
                <div class="form-group"><label>Horaire début</label><input type="time" name="horaire_debut" id="e_hd" class="form-control" style="padding-left:12px;"></div>
                <div class="form-group"><label>Horaire fin</label><input type="time" name="horaire_fin" id="e_hf" class="form-control" style="padding-left:12px;"></div>
            </div>
            <div class="form-group"><label>Description</label><textarea name="description" id="e_description" class="form-control"></textarea></div>
            <button type="submit" class="btn btn-primary btn-block">Mettre à jour</button>
        </form>
    </div>
</div>

<style>
.modal-overlay { display:none; position:fixed; inset:0; background:rgba(12,35,64,0.5); align-items:center; justify-content:center; z-index:500; padding:20px; }
.modal-box { background:#fff; border-radius:var(--radius); width:100%; max-width:640px; max-height:90vh; overflow-y:auto; padding:26px; }
.modal-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; }
.modal-header span { cursor:pointer; font-size:22px; color:var(--text-muted); }
</style>
<script>
function openEdit(m) {
    document.getElementById('e_id').value = m.id;
    document.getElementById('e_nom').value = m.nom;
    document.getElementById('e_prenom').value = m.prenom;
    document.getElementById('e_telephone').value = m.telephone || '';
    document.getElementById('e_specialite').value = m.specialite_id || '';
    document.getElementById('e_num_ordre').value = m.num_ordre || '';
    document.getElementById('e_tarif').value = m.tarif_consultation;
    document.getElementById('e_hd').value = m.horaire_debut ? m.horaire_debut.substring(0,5) : '';
    document.getElementById('e_hf').value = m.horaire_fin ? m.horaire_fin.substring(0,5) : '';
    document.getElementById('e_description').value = m.description || '';
    document.getElementById('editModal').style.display = 'flex';
}
</script>

<?php require_once __DIR__ . '/../partials/dashboard-footer.php'; ?>
