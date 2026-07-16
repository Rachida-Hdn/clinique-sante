<?php
require_once __DIR__ . '/../../config/config.php';
requireRole('admin');
require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/Patient.php';

$pageTitle = 'Gestion des Patients';
$activeMenu = 'patients';
$sidebarLinks = require __DIR__ . '/_sidebar.php';

$userModel = new User();
$patientModel = new Patient();

// -------- Ajouter un patient --------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    if (verifyCsrf()) {
        $email = clean($_POST['email']);
        if ($userModel->emailExists($email)) {
            setFlash('danger', 'Cet email est déjà utilisé.');
        } else {
            $userId = $userModel->create([
                'nom' => clean($_POST['nom']), 'prenom' => clean($_POST['prenom']),
                'email' => $email, 'telephone' => clean($_POST['telephone']),
                'password' => $_POST['password'] ?: 'Patient@123', 'role' => 'patient',
            ]);
            $patientModel->create($userId, [
                'cin' => clean($_POST['cin']), 'date_naissance' => $_POST['date_naissance'] ?: null,
                'sexe' => $_POST['sexe'] ?: null, 'adresse' => clean($_POST['adresse']),
                'ville' => clean($_POST['ville']), 'groupe_sanguin' => clean($_POST['groupe_sanguin']),
            ]);
            setFlash('success', 'Patient ajouté avec succès.');
        }
    }
    redirect('admin/patients.php');
}

// -------- Modifier un patient --------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit') {
    if (verifyCsrf()) {
        $patientId = (int)$_POST['patient_id'];
        $patient = $patientModel->findById($patientId);
        if ($patient) {
            $userModel->updateProfile((int)$patient['user_id'], [
                'nom' => clean($_POST['nom']), 'prenom' => clean($_POST['prenom']), 'telephone' => clean($_POST['telephone']),
            ]);
            $patientModel->update($patientId, [
                'cin' => clean($_POST['cin']), 'date_naissance' => $_POST['date_naissance'] ?: null,
                'sexe' => $_POST['sexe'] ?: null, 'adresse' => clean($_POST['adresse']),
                'ville' => clean($_POST['ville']), 'groupe_sanguin' => clean($_POST['groupe_sanguin']),
                'allergies' => clean($_POST['allergies']), 'antecedents' => clean($_POST['antecedents']),
            ]);
            setFlash('success', 'Patient mis à jour avec succès.');
        }
    }
    redirect('admin/patients.php');
}

// -------- Supprimer un patient --------
if (isset($_GET['delete'])) {
    $patientModel->delete((int)$_GET['delete']);
    setFlash('success', 'Patient supprimé avec succès.');
    redirect('admin/patients.php');
}

$search = clean($_GET['q'] ?? '');
$patients = $search ? $patientModel->search($search) : $patientModel->getAllWithDetails();

require_once __DIR__ . '/../partials/dashboard-header.php';
?>

<div class="panel">
    <div class="panel-header">
        <h3>Liste des patients (<?= count($patients) ?>)</h3>
        <button class="btn btn-primary btn-sm" onclick="document.getElementById('addModal').style.display='flex'">
            <i class="fa-solid fa-plus"></i> Ajouter un patient
        </button>
    </div>

    <form method="GET" style="margin-bottom:18px; max-width:340px;">
        <div class="input-wrap">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="q" class="form-control" placeholder="Rechercher nom, email, CIN..." value="<?= clean($search) ?>">
        </div>
    </form>

    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>Patient</th><th>Email</th><th>Téléphone</th><th>CIN</th><th>Ville</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if (empty($patients)): ?>
                <tr><td colspan="7" style="text-align:center; color:var(--text-muted); padding:24px;">Aucun patient trouvé.</td></tr>
            <?php endif; ?>
            <?php foreach ($patients as $p): ?>
                <tr>
                    <td><span class="table-avatar"><?= strtoupper(substr($p['prenom'],0,1).substr($p['nom'],0,1)) ?></span><?= clean($p['prenom'] . ' ' . $p['nom']) ?></td>
                    <td><?= clean($p['email']) ?></td>
                    <td><?= clean($p['telephone'] ?: '-') ?></td>
                    <td><?= clean($p['cin'] ?: '-') ?></td>
                    <td><?= clean($p['ville'] ?: '-') ?></td>
                    <td><span class="badge <?= statutBadgeClass($p['statut'] ?? 'actif') ?>"><?= ucfirst($p['statut'] ?? 'actif') ?></span></td>
                    <td style="white-space:nowrap;">
                        <button class="btn-icon" title="Modifier" onclick='openEdit(<?= json_encode($p) ?>)'><i class="fa-solid fa-pen"></i></button>
                        <a class="btn-icon danger" title="Supprimer" href="?delete=<?= $p['id'] ?>" onclick="return confirm('Supprimer ce patient ?')"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Ajouter -->
<div id="addModal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header"><h3>Ajouter un patient</h3><span onclick="document.getElementById('addModal').style.display='none'">&times;</span></div>
        <form method="POST">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="add">
            <div class="form-grid">
                <div class="form-group"><label>Nom *</label><input type="text" name="nom" class="form-control" style="padding-left:12px;" required></div>
                <div class="form-group"><label>Prénom *</label><input type="text" name="prenom" class="form-control" style="padding-left:12px;" required></div>
                <div class="form-group"><label>Email *</label><input type="email" name="email" class="form-control" style="padding-left:12px;" required></div>
                <div class="form-group"><label>Téléphone</label><input type="text" name="telephone" class="form-control" style="padding-left:12px;"></div>
                <div class="form-group"><label>CIN</label><input type="text" name="cin" class="form-control" style="padding-left:12px;"></div>
                <div class="form-group"><label>Date de naissance</label><input type="date" name="date_naissance" class="form-control" style="padding-left:12px;"></div>
                <div class="form-group"><label>Sexe</label>
                    <select name="sexe" class="form-control"><option value="">--</option><option value="H">Homme</option><option value="F">Femme</option></select>
                </div>
                <div class="form-group"><label>Groupe sanguin</label><input type="text" name="groupe_sanguin" class="form-control" style="padding-left:12px;" placeholder="A+, O-, ..."></div>
                <div class="form-group"><label>Ville</label><input type="text" name="ville" class="form-control" style="padding-left:12px;"></div>
                <div class="form-group"><label>Mot de passe initial</label><input type="text" name="password" class="form-control" style="padding-left:12px;" placeholder="Patient@123"></div>
            </div>
            <div class="form-group"><label>Adresse</label><input type="text" name="adresse" class="form-control" style="padding-left:12px;"></div>
            <button type="submit" class="btn btn-primary btn-block">Enregistrer</button>
        </form>
    </div>
</div>

<!-- Modal Modifier -->
<div id="editModal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header"><h3>Modifier le patient</h3><span onclick="document.getElementById('editModal').style.display='none'">&times;</span></div>
        <form method="POST">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="patient_id" id="edit_id">
            <div class="form-grid">
                <div class="form-group"><label>Nom *</label><input type="text" name="nom" id="edit_nom" class="form-control" style="padding-left:12px;" required></div>
                <div class="form-group"><label>Prénom *</label><input type="text" name="prenom" id="edit_prenom" class="form-control" style="padding-left:12px;" required></div>
                <div class="form-group"><label>Téléphone</label><input type="text" name="telephone" id="edit_telephone" class="form-control" style="padding-left:12px;"></div>
                <div class="form-group"><label>CIN</label><input type="text" name="cin" id="edit_cin" class="form-control" style="padding-left:12px;"></div>
                <div class="form-group"><label>Date de naissance</label><input type="date" name="date_naissance" id="edit_date_naissance" class="form-control" style="padding-left:12px;"></div>
                <div class="form-group"><label>Sexe</label>
                    <select name="sexe" id="edit_sexe" class="form-control"><option value="">--</option><option value="H">Homme</option><option value="F">Femme</option></select>
                </div>
                <div class="form-group"><label>Groupe sanguin</label><input type="text" name="groupe_sanguin" id="edit_groupe_sanguin" class="form-control" style="padding-left:12px;"></div>
                <div class="form-group"><label>Ville</label><input type="text" name="ville" id="edit_ville" class="form-control" style="padding-left:12px;"></div>
            </div>
            <div class="form-group"><label>Adresse</label><input type="text" name="adresse" id="edit_adresse" class="form-control" style="padding-left:12px;"></div>
            <div class="form-group"><label>Allergies</label><textarea name="allergies" id="edit_allergies" class="form-control"></textarea></div>
            <div class="form-group"><label>Antécédents médicaux</label><textarea name="antecedents" id="edit_antecedents" class="form-control"></textarea></div>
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
function openEdit(p) {
    document.getElementById('edit_id').value = p.id;
    document.getElementById('edit_nom').value = p.nom;
    document.getElementById('edit_prenom').value = p.prenom;
    document.getElementById('edit_telephone').value = p.telephone || '';
    document.getElementById('edit_cin').value = p.cin || '';
    document.getElementById('edit_date_naissance').value = p.date_naissance || '';
    document.getElementById('edit_sexe').value = p.sexe || '';
    document.getElementById('edit_groupe_sanguin').value = p.groupe_sanguin || '';
    document.getElementById('edit_ville').value = p.ville || '';
    document.getElementById('edit_adresse').value = p.adresse || '';
    document.getElementById('edit_allergies').value = p.allergies || '';
    document.getElementById('edit_antecedents').value = p.antecedents || '';
    document.getElementById('editModal').style.display = 'flex';
}
</script>

<?php require_once __DIR__ . '/../partials/dashboard-footer.php'; ?>
