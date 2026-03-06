<?php
// functions.php
// Contiene tutta la logica per la generazione della password

function generaPassword($lunghezza, $opzioni = []) {
    // Definiamo i set di caratteri disponibili
    $sets = [
        'minuscole' => 'abcdefghijklmnopqrstuvwxyz',
        'maiuscole' => 'ABCDEFGHIJKLMNOPQRSTUVWXYZ',
        'numeri'    => '0123456789',
        'simboli'   => '!@#$%&*?^-_=+',
    ];

    // Costruiamo il "serbatoio" solo con i set scelti dall'utente
    $caratteri = '';
    foreach ($opzioni as $chiave) {
        if (isset($sets[$chiave])) {
            $caratteri .= $sets[$chiave];
        }
    }

    // Se l'utente non ha scelto nessun set, usiamo tutto per sicurezza
    if (empty($caratteri)) {
        foreach ($sets as $set) {
            $caratteri .= $set;
        }
    }

    // Genera la password pescando casualmente dal serbatoio
    $totale = strlen($caratteri);
    $password = '';

    for ($i = 0; $i < $lunghezza; $i++) {
        $indice = rand(0, $totale - 1);
        $password .= $caratteri[$indice];
    }

    return $password;
}
