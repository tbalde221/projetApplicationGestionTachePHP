<?php
if ($_SESSION['user']['role_user'] == "Administrateur") {
    header('Location: ?page=pageAdmin');
    exit();
} else {
    header('Location: ?page=pageUser');
    exit();
}
