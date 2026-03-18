<!-- Consultas / Regras de Negócios -->
<?php
    require_once('./configuration/connect.php');

    class ClientModel extends Connect
    {
        private $table;

        function __construct()
        {
            parent::__construct(); //"invocando" o construtor da classe-pai.
            $this->table = 'clients';
        }

        function getAll()
        {
            $sqlSelect = $this->connection->query("SELECT * FROM $this->table");
            $resultQuery = $sqlSelect->fetchAll();
            return $resultQuery;
        }
    }
?>