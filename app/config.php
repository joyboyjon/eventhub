<?php

// Setarile aplicatiei. Valorile de mai jos sunt cele implicite din XAMPP.
return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'eventhub',
        'user' => 'root',
        'password' => '',
    ],

    // true = erorile neasteptate apar complet pe ecran (util cat lucram la proiect).
    // false = utilizatorul vede doar o pagina de eroare prietenoasa (pentru prezentare).
    'debug' => true,
];