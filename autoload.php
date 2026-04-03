<?php
spl_autoload_register(function ($class_name) {
    $base_dir = __DIR__ . "/";

    $possible_paths = [
        $base_dir . $class_name . '.php',                     // Diretório raiz do projeto
        $base_dir . 'classes/' . $class_name . '.php',        // Pasta 'classes'
        $base_dir . 'classes/racas/' . $class_name . '.php',  // Pasta 'racas'
        $base_dir . 'classes/classes/' . $class_name . '.php' // Pasta 'classes/classes'
    ];

    foreach ($possible_paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
    
    echo "Classe {$class_name} não encontrada em nenhum dos caminhos possíveis.";
});