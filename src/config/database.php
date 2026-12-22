<?php
$host = getenv('DB_HOST');
$database = getenv('DB_NAME');
$username = getenv('DB_USER');     
$password = getenv('DB_PASS');     
try{
$pdo = new PDO    ('mysql:host=' . $host . ';dbname=' . $database . ';charset=utf8mb4',
$username
,$password
,
    [     
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
    ]
);
}
 catch (PDOException $e) {

    echo "Erreur de connexion : " . $e->getMessage();

}









































<?php
$host   = getenv('DB_HOST');
$dbname = getenv('DB_NAME');
$user   = getenv('DB_USER');
$pass   = getenv('DB_PASS');

try {
    $pdo = new PDO(
        'mysql:host=' . $host . ';dbname=' . $dbname . ';charset=utf8mb4',
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die('Erreur de connexion à la base de données.');
}


