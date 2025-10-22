<?php
class Database {
    private $usuarios_file = __DIR__ . '/../data/usuarios.json';
    private $tarefas_file = __DIR__ . '/../data/tarefas.json';
    
    public function __construct() {
        if (!file_exists(__DIR__ . '/../data')) {
            mkdir(__DIR__ . '/../data', 0777, true);
        }
        if (!file_exists($this->usuarios_file)) {
            file_put_contents($this->usuarios_file, json_encode([]));
        }
        if (!file_exists($this->tarefas_file)) {
            file_put_contents($this->tarefas_file, json_encode([]));
        }
    }
    
    public function getUsuarios() {
        return json_decode(file_get_contents($this->usuarios_file), true) ?: [];
    }
    
    public function saveUsuarios($usuarios) {
        file_put_contents($this->usuarios_file, json_encode($usuarios, JSON_PRETTY_PRINT));
    }
    
    public function getTarefas() {
        return json_decode(file_get_contents($this->tarefas_file), true) ?: [];
    }
    
    public function saveTarefas($tarefas) {
        file_put_contents($this->tarefas_file, json_encode($tarefas, JSON_PRETTY_PRINT));
    }
}

$db = new Database();
?>