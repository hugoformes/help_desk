<?php
    session_start();

    session_destroy();

    header('Localition: index.php');
?>