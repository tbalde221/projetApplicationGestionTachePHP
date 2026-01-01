<?php
if (isset($_GET) && !empty($_GET)) {
    $id = $_GET['id'];
    $tache = getTacheById($id);
}
if (isset($_POST) && !empty($_POST)) {
    extract($_POST);
    updateTache($id, $titre, $description, $statut);
    header("Location: ?page=accueil");
    exit();
}
?>
<form method="post" class="shadow-sm p-4 rounded-4 bg-white" style="max-width: 550px;">

    <!-- Titre -->
    <h4 class="mb-4 fw-bold">Modifier une tâche</h4>

    <!-- Champ Tâche -->
    <div class="mb-3">
        <label for="tache" class="form-label">Titre</label>
        <input
            type="text"
            class="form-control form-control-lg"
            id="tache"
            name="titre"
            placeholder="Entrez le titre de la tâche"
            required value="<?= htmlspecialchars($tache['nom_tache']); ?>">
    </div>

    <!-- Champ Description -->
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea
            name="description"
            id="description"
            class="form-control"
            rows="3"
            placeholder="Décrivez la tâche ici..."><?= htmlspecialchars($tache['description']); ?></textarea>
    </div>

    <!-- Champ Statut -->
    <div class="mb-3">
        <label for="statut" class="form-label">Statut</label>
        <select
            name="statut"
            id="status"
            class="form-select">
            <option value="En cours">En cours</option>
            <option value="Terminée">Terminée</option>
        </select>
    </div>

    <!-- Bouton -->
    <div class="text-start">
        <button type="submit" class="btn btn-success px-4 rounded-pill">
            Modifier la tâche
        </button>
    </div>

</form>