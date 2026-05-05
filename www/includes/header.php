<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGFACT - CITFORMATION</title>

    <style>

    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:Arial, sans-serif;
    }

    body{
        background:#f5f6fa;
    }

    /* HEADER */
    .header-top{
        background:#2c3e50;
        color:white;
        padding:15px 20px;
        border-bottom:4px solid #27ae60;
    }

    .header-flex{
        display:flex;
        justify-content:space-between;
        align-items:center;
    }

    .header-center{
        text-align:center;
        flex:1;
    }

    .title-main{
        font-size:26px;
        font-weight:bold;
        color:#f1c40f;
    }

    .subtitle{
        font-size:16px;
        margin-top:5px;
    }

    .datetime{
        text-align:right;
        font-size:14px;
        line-height:1.6;
        min-width:180px;
    }

    /* TEXTE DÉFILANT */
    .marquee-box{
        background:#27ae60;
        color:white;
        padding:8px;
        font-weight:bold;
        font-size:14px;
    }

    </style>
</head>

<body>

<div class="header-top">

    <div class="header-flex">

        <div class="header-center">
            <div class="title-main">
                CITFORMATION
            </div>

            <div class="subtitle">
                Centre Informatique et Techniques
            </div>
        </div>

        <div class="datetime">
              <?= date("d/m/Y") ?><br>
              <?= date("H:i:s") ?>
        </div>

    </div>

</div>

<div class="marquee-box">

<marquee behavior="scroll" direction="left">

  Bienvenue dans SGFACT — Système de Gestion de Facturation Professionnel |
  Gestion Clients | Produits | Stock | Factures |
  CITFORMATION TV

</marquee>

</div>
