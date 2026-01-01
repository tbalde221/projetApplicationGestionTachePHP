<?php
if (isset($_POST['connexion'])) {
    $login = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);
    $trouver = false;
    $role = "";
    $users = getUsers();
    foreach ($users as $user) {
        if ($user['email'] == $login && $user['password'] == $password) {
            $trouver = true;
            $role = $user['role_user'];
            $_SESSION['user'] = $user;
            break;
        }
    }
    if ($trouver == true) {
        if ($role == 'Administrateur') {
            header("Location: ?page=pageAdmin");
            exit();
        } elseif ($role == 'Simple') {
            header("Location: ?page=pageUser");
            exit();
        }
    }
}









?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - Espace Bancaire</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #e3eafc, #f5f7fa);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-container {
            background-color: #ffffff;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 420px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, .25);
        }

        .icon-input {
            position: relative;
        }

        .icon-input i {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            color: #6c757d;
        }

        .icon-input input {
            padding-left: 2.5rem;
        }

        .login-footer {
            margin-top: 1rem;
            text-align: center;
        }

        .login-footer a {
            text-decoration: none;
            color: #0d6efd;
            font-size: 0.95rem;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <!-- <div class="login-container">
    <div class="login-header">
      <h2>Connexion à votre Application de Gestion des Tâches</h2>
      <?php if (isset($erreur)) : ?>
        <div class="alert alert-danger" role="alert">
          <?= $erreur ?>
        </div>
      <?php endif; ?>

    </div> -->
    <form method="post">
        <div class="mb-3 icon-input">
            <label for="email" class="form-label">Adresse email</label>
            <i class="bi bi-envelope-fill"></i>
            <input type="email" class="form-control" id="email" name="email" required placeholder="votre@email.com">
        </div>

        <div class="mb-3 icon-input">
            <label for="password" class="form-label">Mot de passe</label>
            <i class="bi bi-lock-fill"></i>
            <input type="password" class="form-control" id="password" name="password" required placeholder="Votre mot de passe">
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary" name="connexion">Se connecter</button>
        </div>
    </form>
    </div>
</body>

</html>