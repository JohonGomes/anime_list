<?php
session_start();

// 1. Segurança
if(!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// 2. Carregar as classes
require_once 'Filme.php';
require_once 'Anime.php';

// 3. Buscar Filmes
$objFilme = new Filme();
$dadosFilmes = $objFilme->getPopulares();
$lista_filmes = $dadosFilmes['results'] ?? []; // TMDB usa 'results'

// 4. Buscar Animes
$objAnime = new Anime();
$dadosAnimes = $objAnime->getTopAnimes();
$lista_animes = $dadosAnimes['data'] ?? []; // Jikan usa 'data'
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Mídia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-img-top { height: 350px; object-fit: cover; }
        .nota {
            position: absolute; top: 10px; right: 10px;
            background: rgba(0,0,0,0.8); color: #FFD700;
            padding: 5px 10px; border-radius: 5px; font-weight: bold;
        }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">👾 GeekBoard</a>
            <div class="d-flex text-white align-items-center">
                <span class="me-3">Olá, <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></span>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">Sair</a>
            </div>
        </div>
    </nav>

    <div class="container">
        
        <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="filmes-tab" data-bs-toggle="tab" data-bs-target="#filmes" type="button">🎬 Filmes</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="animes-tab" data-bs-toggle="tab" data-bs-target="#animes" type="button">🎌 Animes</button>
            </li>
        </ul>

        <div class="tab-content" id="myTabContent">
            
            <div class="tab-pane fade show active" id="filmes" role="tabpanel">
                <div class="row row-cols-1 row-cols-md-4 g-4">
                    <?php foreach($lista_filmes as $filme): ?>
                        <div class="col">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="nota">★ <?php echo $filme['vote_average']; ?></div>
                                <img src="https://image.tmdb.org/t/p/w500<?php echo $filme['poster_path']; ?>" class="card-img-top">
                                <div class="card-body">
                                    <h6 class="card-title text-truncate"><?php echo $filme['title']; ?></h6>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="tab-pane fade" id="animes" role="tabpanel">
                <div class="row row-cols-1 row-cols-md-4 g-4">
                    <?php foreach($lista_animes as $anime): ?>
                        <div class="col">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="nota">★ <?php echo $anime['score']; ?></div>
                                <img src="<?php echo $anime['images']['jpg']['image_url']; ?>" class="card-img-top">
                                <div class="card-body">
                                    <h6 class="card-title text-truncate"><?php echo $anime['title']; ?></h6>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>