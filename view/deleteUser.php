<?php
if (isset($_GET) && !empty($_GET)) {
    $id =  $_GET['id'];
    deleteUser($id);
    header("Location: ?page=listUsers");
}
