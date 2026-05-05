

try {

    $pdo = new PDO("sqlite:../database/facture.db");

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch(PDOException $e){

    die("Erreur connexion : " . $e->getMessage());
}


$pdo->exec("
CREATE TABLE IF NOT EXISTS clients (
    id_client INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    telephone TEXT,
    adresse TEXT,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);
");


$pdo->exec("
CREATE TABLE IF NOT EXISTS produits (
    id_produit INTEGER PRIMARY KEY AUTOINCREMENT,
    code_produit TEXT UNIQUE,
    nom TEXT NOT NULL,
    prix REAL NOT NULL DEFAULT 0,
    monnaie TEXT NOT NULL DEFAULT 'USD',
    stock INTEGER NOT NULL DEFAULT 0,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);
");


$pdo->exec("
CREATE TABLE IF NOT EXISTS stock (
    id_stock INTEGER PRIMARY KEY AUTOINCREMENT,
    id_produit INTEGER NOT NULL,
    quantite INTEGER NOT NULL,
    type_mouvement TEXT DEFAULT 'ENTREE',
    observation TEXT,
    date_mouvement DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_produit)
    REFERENCES produits(id_produit)
);
");


$pdo->exec("
CREATE TABLE IF NOT EXISTS factures (
    id_facture INTEGER PRIMARY KEY AUTOINCREMENT,
    numero_facture TEXT UNIQUE,
    id_client INTEGER NOT NULL,
    date_facture DATETIME DEFAULT CURRENT_TIMESTAMP,
    tva REAL NOT NULL DEFAULT 16,
    monnaie TEXT NOT NULL DEFAULT 'USD',
    total_ht REAL DEFAULT 0,
    total_tva REAL DEFAULT 0,
    total_ttc REAL DEFAULT 0,
    statut TEXT DEFAULT 'EN ATTENTE',
    FOREIGN KEY (id_client)
    REFERENCES clients(id_client)
);
");


$pdo->exec("
CREATE TABLE IF NOT EXISTS details_facture (
    id_detail INTEGER PRIMARY KEY AUTOINCREMENT,
    id_facture INTEGER NOT NULL,
    id_produit INTEGER NOT NULL,
    quantite INTEGER NOT NULL,
    prix REAL NOT NULL,
    monnaie TEXT NOT NULL,
    total_ligne REAL NOT NULL,
    date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_facture)
    REFERENCES factures(id_facture),
    FOREIGN KEY (id_produit)
    REFERENCES produits(id_produit)
);
");


echo "
<h2 style='color:green'>
✅ Base facture.db créée avec succès
</h2>

<h3>
✅ Tables créées :
</h3>

<ul>
<li>clients</li>
<li>produits</li>
<li>stock</li>
<li>factures</li>
<li>details_facture</li>
</ul>

<h3>
🚀 SGFACT prêt à démarrer
</h3>
";
?>
