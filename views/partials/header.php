<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/header.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>
    <header>
        <div class="header-left">
            <h1>
                <a href="#" id="burger-toggle"
                    style="cursor:pointer; user-select:none; color:inherit; text-decoration:none;">
                    <i class="fa-solid fa-bars"></i>
                </a>
            </h1>
        </div>
        <div class="header-center">
            <h1><a href="/">TeamFlow</a></h1>

        </div>
        <div class="header-right">
            <button class="button-header-right">
                <a class="" href="/">Home</a>
            </button>
            <button class="button-header-right">
                <?php if (isset($_COOKIE['user_connected']) && !empty($_COOKIE['user_connected'])) { ?>
                    <a href="/deconnexion">Déconnexion</a>
                <?php } else { ?>
                    <a href="/connexion">Connexion</a>
                <?php } ?>
            </button>
            <button class="button-header-right">
                <a class="" href="/calendrier">Calendrier</a>
            </button>
        </div>
    </header>
    <main class="container">