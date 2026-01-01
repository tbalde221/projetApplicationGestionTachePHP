<?php
if (isset($_POST) && !empty($_POST)) {
    extract($_POST);
    $idUser = $_SESSION['user']['id_user'];
    addTache($statut, $description, $tache, $idUser);
}
?>
<form method="post" class="shadow-sm p-4 rounded-4 bg-white" style="max-width: 550px;">

    <!-- Titre -->
    <h4 class="mb-4 fw-bold">Ajouter une tâche</h4>

    <!-- Champ Tâche -->
    <div class="mb-3">
        <label for="tache" class="form-label">Titre</label>
        <input
            type="text"
            class="form-control form-control-lg"
            id="tache"
            name="tache"
            placeholder="Entrez le titre de la tâche"
            required>
    </div>

    <!-- Champ Description -->
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea
            name="description"
            id="description"
            class="form-control"
            rows="3"
            placeholder="Décrivez la tâche ici..."></textarea>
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
            Ajouter la tâche
        </button>
    </div>

</form>