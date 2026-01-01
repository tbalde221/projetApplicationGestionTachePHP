<?php
$users = getUsers();
?>
<section>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-primary mb-0">Liste des utilisateurs</h2>
            <p class="text-muted">Visualisez et gérez les informations de vos utilisateurs.</p>
        </div>
        <a href="?page=addUser" class="btn btn-primary rounded-pill">
            <i class="bi bi-person-plus me-1"></i> Ajouter un utilisateur
        </a>
    </div>
</section>

<section>
    <div class="table-responsive shadow-sm rounded-4 overflow-hidden">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nom</th>
                    <th scope="col">Prénom</th>
                    <th scope="col">Rôle</th>
                    <th scope="col">Email</th>
                    <th scope="col" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $index = 1;
                foreach ($users as $user) {
                    echo "<tr>
                    <th scope='row'>{$index}</th>
                    <td>{$user['nom_user']}</td>
                    <td>{$user['prenom_user']}</td>
                    <td>{$user['role_user']}</td>
                    <td>{$user['email']}</td>
                    <td class='text-end'>
                    <a href='?page=updateUser&id={$user['id_user']}' class='btn btn-sm btn-outline-secondary rounded-pill me-2'>
                        <i class='bi bi-pencil'></i>
                    </a>
                    <a href='?page=deleteUser&id={$user['id_user']}' class='btn btn-sm btn-outline-danger rounded-pill'>
                      <i class='bi bi-trash'></i>
                    </a>

                    </td>
                </tr>";
                    $index++;
                }
                ?>

            </tbody>
        </table>
    </div>
</section>