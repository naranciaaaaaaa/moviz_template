<?php
require_once "libs/movie.php";
require_once "templates/header.php";

$movie = null;
if (isset($_GET["id"])) {
    $movie = getMovieByIndex($_GET["id"]);
}
?>

<div class="container px-4 py-5">
    <?php if ($movie) : ?>
        <h1><?= htmlspecialchars($movie["title"]) ?></h1>
        <p><strong>Date de sortie :</strong> <?= htmlspecialchars($movie["release_date"]) ?></p>
        <p><?= htmlspecialchars($movie["summary"]) ?></p>
    <?php else : ?>
        <h1>Film introuvable</h1>
    <?php endif; ?>
    <a href="index.php" class="btn btn-secondary">Retour à la liste</a>
</div>

<?php require_once "templates/footer.php" ?>