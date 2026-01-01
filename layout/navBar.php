<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold text-uppercase d-flex align-items-center gap-2" href="#"> <i class="bi bi-piggy-bank-fill"></i> <?php
                                                                                                                                        if ($_SESSION['user']['role_user'] == 'Administrateur') {
                                                                                                                                            echo 'Administrateur';
                                                                                                                                        } else {
                                                                                                                                            echo 'Utilisateur';
                                                                                                                                        }
                                                                                                                                        ?> </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"> <a class="nav-link active d-flex align-items-center gap-2" aria-current="page" href="?page=accueil"> <i class="bi bi-house-door-fill"></i> Accueil </a> </li>
                <?php if ($_SESSION['user']['role_user'] == 'Administrateur'): ?>
                    echo '<li class="nav-item"> <a class="nav-link d-flex align-items-center gap-2" href="?page=listUsers"> <i class="bi bi-people-fill"></i> Utilisateurs </a> </li>';
                <?php endif; ?>
                <li class="nav-item"> <a class="nav-link d-flex align-items-center gap-2" href="?page=addTache"> <i class="bi bi-person-lines-fill"></i> Ajouter une tache </a> </li>
                <li class="nav-item"> <a class="nav-link d-flex align-items-center gap-2 text-danger" href="?page=deconnexion"> <i class="bi bi-box-arrow-right"></i> Déconnexion </a> </li>
            </ul>
            <form class="d-flex align-items-center gap-2" role="search">
                <div class="input-group"> <input type="search" class="form-control rounded-start" placeholder="Rechercher..." aria-label="Recherche"> <button class="btn btn-outline-primary rounded-end" type="submit"> <i class="bi bi-search"></i> </button> </div>
            </form>
        </div>
    </div>
</nav>
<main class="container py-4">