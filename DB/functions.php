<?php
function getUsers()
{
    global $db;
    $sql = 'SELECT * FROM users ORDER BY nom_user ASC';
    return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}
function getUserById($id)
{
    global $db;
    $sql = "SELECT * FROM users WHERE id_user = '$id'";
    return $db->query($sql)->fetch(PDO::FETCH_ASSOC);
}
function getTaches()
{
    global $db;
    $sql = 'SELECT * FROM taches';
    return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}
function getTachesUser($id)
{
    global $db;
    $sql = "SELECT * FROM taches WHERE id_user = '$id'";
    return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}
function getTacheById($id)
{
    global $db;
    $sql = "SELECT * FROM taches WHERE id_tache = '$id'";
    return $db->query($sql)->fetch(PDO::FETCH_ASSOC);
}
function addUser($nom, $prenom, $role, $email, $password)
{
    global $db;
    $sql = "INSERT INTO users 
    (id_user, nom_user, prenom_user, role_user, `password`, email)
    VALUES
    (null, '$nom', '$prenom', '$role', '$password', '$email')";
    return $db->exec($sql);
}
function addTache($statut, $description, $titre, $idUser)
{
    global $db;
    $sql = "INSERT INTO taches (id_tache,statut, `description`, nom_tache, id_user)VALUES
    (null, '$statut', '$description', '$titre', $idUser)";
    return $db->exec($sql);
}
function deleteUser($idUser)
{
    global $db;
    $sql = "DELETE FROM users WHERE id_user = $idUser";
    return $db->exec($sql);
}
function deleteTache($id)
{
    global $db;
    $sql = "DELETE FROM taches WHERE id_tache = $id";
    return $db->exec($sql);
}
function updateUser($id, $nom, $prenom, $role, $email)
{
    global $db;
    $sql = "UPDATE users SET nom_user = '$nom', prenom_user = '$prenom', role_user = '$role', email = '$email' WHERE id_user = '$id'";
    return $db->exec($sql);
}
function updateTache($id, $titre, $description, $statut)
{
    global $db;
    $sql = "UPDATE taches SET nom_tache = '$titre', `description` = '$description', statut = '$statut' WHERE id_tache = '$id'";
    return $db->exec($sql);
}
