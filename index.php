<?php
session_start();
require_once 'DB/connexion.php';
require_once 'DB/functions.php';
include_once 'header.php';
if (!empty($_SESSION['user'])) {
    include_once 'layout/navBar.php';
    $page = (isset($_GET['page'])) ? $_GET['page'] : "";
    $page .= ".php";
    if (file_exists('view/' . $page)) {
        include_once 'view/' . $page;
    } else {
        echo "<p>Page non trouvée</p>";
    }
    echo "</main>";
    require_once("layout/footer.php");
    echo "</body>";
    echo "</html>";
} else {
    require_once "pageconnexion.php";
}
