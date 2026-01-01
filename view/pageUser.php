<?php
$id = $_SESSION['user']['id_user'];
$taches = getTachesUser($id);
?>


<h4 class="mt-5 mb-3 fw-bold">Liste des tâches</h4>

<div class="row g-3">
    <?php foreach ($taches as $t) : ?>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body">

                    <h5 class="card-title fw-semibold"><?= htmlspecialchars($t['nom_tache']); ?></h5>

                    <p class="text-muted mb-2"><?= htmlspecialchars($t['description']); ?></p>

                    <?php if ($t['statut'] == "Terminée") : ?>
                        <span class="badge bg-success px-3 py-2 rounded-pill">Terminée</span>
                    <?php else : ?>
                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">En cours</span>
                    <?php endif; ?>

                    <div class="mt-3 d-flex gap-2">
                        <a href="?page=updateTache&id=<?= $t['id_tache'] ?>" class="btn btn-primary btn-sm rounded-pill">Modifier</a>
                        <a href="?page=deleteTache&id=<?= $t['id_tache'] ?>" class="btn btn-danger btn-sm rounded-pill">Supprimer</a>
                    </div>

                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>


</body>

</html>