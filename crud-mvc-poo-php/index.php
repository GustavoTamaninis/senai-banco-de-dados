<?php 
    require_once './controllers/clientsController.php';

    $action = !empty($_GET['a']) ? $_GET['a'] : 'getAll'; // Se não houver nenhuma ação, será chamada a ação 'getAll' - ou seja, listar tudo da db.

    $controller = new clientsController();
    $controller->{$action}();
?>