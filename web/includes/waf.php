<?php
// includes/waf.php

function sanitizar_waf($input) {
    // Lista de palabras clave SQL típicas
    #$blacklist = array('UNION', 'SELECT', 'OR', 'AND', 'SLEEP', 'DROP', 'INFORMATION_SCHEMA');
     $blacklist = array();
    // El WAF intenta eliminar las palabras, pero al no ser recursivo, 
    // se puede evadir (ej. escribiendo UNIunionON)
    foreach ($blacklist as $badword) {
        $input = str_ireplace($badword, '', $input);
    }
    
    return $input;
}
?>