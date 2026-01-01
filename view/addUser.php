<?php
if (isset($_POST) && !empty($_POST)) {
    extract($_POST);
    addUser($nom, $prenom, $role, $email, $password);
    header("Location: ?page=listUsers");
}

?>
<div class="mb-4">
    <h2 class="fw-bold text-primary">Ajouter un nouveau utilisateur</h2>
    <p class="text-muted">Veuillez remplir les champs ci-dessous pour enregistrer un utilisateur.</p>
</div>


<form method="post" class="row g-3 shadow-sm p-4 rounded-4 bg-light">
    <div class="col-md-6">
        <label for="nom" class="form-label">Nom</label>
        <input type="text" class="form-control" id="nom" name="nom" required>
    </div>
    <div class="col-md-6">
        <label for="prenom" class="form-label">Prénom</label>
        <input type="text" class="form-control" id="prenom" name="prenom" required>
    </div>
    <div class="col-md-6">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" required>
    </div>
    <div class="col-md-6">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" required>
    </div>
    <div class="col-md-6">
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