<?php 
// Tableau des entreprises disponibles sur la plateforme 
$entreprises = [ 
    1 => [ 
        'id'          => 1, 
        'nom'         => 'Banque Atlantique', 
        'secteur'     => 'Banque & Finance', 
        'description' => 'Services bancaires pour particuliers et 
entreprises.', 
        'login'       => 'admin_banque', 
        'motDePasse'  => 'banque123', 
    ], 
    2 => [ 
        'id'          => 2, 
        'nom'         => 'Clinique Espoir', 
        'secteur'     => 'Santé', 
        'description' => 'Centre médical polyvalent, consultations et 
urgences.', 
        'login'       => 'admin_clinique', 
        'motDePasse'  => 'clinique123', 
    ], 
    3 => [ 
        'id'          => 3, 
        'nom'         => 'Mairie Centrale', 
        'secteur'     => 'Administration publique', 
        'description' => 'Services administratifs et état civil.', 
        'login'       => 'admin_mairie', 
        'motDePasse'  => 'mairie123', 
    ], 
]; 
 
// Tableau des services, indexé par id_entreprise 
$services = [ 
    1 => [ 
        ['id' => 'S1', 'nom' => 'Retrait d\'argent',    'description' => 
'Retrait aux guichets'], 

     ['id' => 'S2', 'nom' => 'Ouverture de compte', 'description' => 
'Création d\'un nouveau compte'], 
    ], 
    2 => [ 
        ['id' => 'S3', 'nom' => 'Consultation générale', 'description' => 
'Médecine générale'], 
        ['id' => 'S4', 'nom' => 'Urgences',              'description' => 
'Prise en charge d\'urgence'], 
    ], 
    3 => [ 
        ['id' => 'S5', 'nom' => 'État civil',     'description' => 'Actes de 
naissance, mariage'], 
        ['id' => 'S6', 'nom' => 'Urbanisme',      'description' => 'Permis de 
construire, déclarations'], 
    ], 
]; 
 
