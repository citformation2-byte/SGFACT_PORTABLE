<?php
include("config/db.php");
include("includes/header.php");
include("includes/menu.php");

/* =========================
   STATISTIQUES GLOBALES
========================= */

/* CLIENTS */
$clients = $pdo->query("
SELECT COUNT(*) FROM clients
")->fetchColumn();

/* PRODUITS */
$produits = $pdo->query("
SELECT COUNT(*) FROM produits
")->fetchColumn();

/* FACTURES */
$factures = $pdo->query("
SELECT COUNT(*) FROM factures
")->fetchColumn();

/* TOTAL VENTES */
$ventes = $pdo->query("
SELECT COALESCE(SUM(total_ligne),0)
FROM details_facture
")->fetchColumn();

/* STOCK FAIBLE */
$stock_faible = $pdo->query("
SELECT COUNT(*)
FROM produits
WHERE stock <= 5
")->fetchColumn();

?>

<style>

.content{
    margin-left:220px;
    padding:20px;
    background:#f5f6fa;
    min-height:100vh;
    padding-bottom:80px;
}

h2{
    color:#2c3e50;
    margin-bottom:20px;
}

/* GRID CARDS */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
}

.card{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
    text-align:center;
    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.card h3{
    color:#2c3e50;
    margin-bottom:10px;
}

.card p{
    font-size:26px;
    font-weight:bold;
    color:#27ae60;
}

/* ALERT */
.alert{
    margin-top:30px;
    background:#fff3cd;
    border-left:5px solid #f39c12;
    padding:15px;
    border-radius:8px;
}

.alert h3{
    margin-bottom:10px;
}

</style>

<div class="content">

<h2>  Dashboard SGFACT</h2>

<div class="grid">

    <div class="card">
        <h3>  Clients</h3>
        <p><?= $clients ?></p>
    </div>

    <div class="card">
        <h3>  Produits</h3>
        <p><?= $produits ?></p>
    </div>

    <div class="card">
        <h3>  Factures</h3>
        <p><?= $factures ?></p>
    </div>

    <div class="card">
        <h3>  Ventes</h3>
        <p><?= number_format($ventes,2) ?></p>
    </div>

    <div class="card">
        <h3>  Stock Faible</h3>
        <p><?= $stock_faible ?></p>
    </div>

</div>

<!-- ALERT STOCK -->
<div class="alert">

<h3>  Alerte Stock</h3>

<p>
Produits avec stock inférieur ou égal à 5 :
<b><?= $stock_faible ?></b>
</p>

</div>

</div>

<?php include("includes/footer.php"); ?>

