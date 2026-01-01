<?php
if (isset($_GET) && !empty($_GET)) {
    $id = $_GET['id'];
    $client = getUserById($id);
}
if (isset($_POST) && !empty($_POST)) {
    extract($_POST);
    updateUser($id, $nom, $prenom, $role, $email);
    header("Location: ?page=listUsers");
    exit();
}
?>
<div class="mb-4">
    <h2 class="fw-bold text-primary">Modifier les informations d'un utilisateur</h2>
    <p class="text-muted">Veuillez remplir les champs ci-dessous.</p>
</div>


<form method="post" class="row g-3 shadow-sm p-4 rounded-4 bg-light">
    <div class="col-md-6">
        <label for="nom" class="form-label">Nom</label>
        <input type="text" class="form-control" id="nom" name="nom" required value="<?= htmlspecialchars($client['nom_user']); ?>">
    </div>
    <div class="col-md-6">
        <label for="prenom" class="form-label">Prénom</label>
        <input type="text" class="form-control" id="prenom" name="prenom" required value="<?= htmlspecialchars($client['prenom_user']); ?>">
    </div>
    <div class="col-md-6">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" required value="<?= htmlspecialchars($client['email']); ?>">
    </div>
    <div class="col-md-6">
        <label for="role" class="form-label">Rôle</label>
        <select name="role" id="role" class="form-control" required>
            <option value="" disabled selected>--- Choix du rôle ---</option>
            <option value="Administrateur">Administrateur</option>
            <option value="Simple">Utilisateur</option>
        </select>
    </div>
    <div class="col-12 text-end">
        <button type="submit" class="btn btn-primary rounded-pill">
            <i class="bi bi-person-plus me-1"></i> Enregistrer
        </button>
        <a href="?page=listUsers" class="btn btn-outline-secondary rounded-pill">Retour</a>
    </div>
</form>