<?php
if (isset($_GET) && !empty($_GET)) {
    $id =  $_GET['id'];
    $ok = deleteTache($id);
    header("Location: ?page=accueil");
    exit();
}
