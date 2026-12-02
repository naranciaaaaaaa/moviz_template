<?php
function getMovies()
{
    $movies = [
        [
            "title" => "Inception",
            "summary" => "Dom Cobb est un voleur expérimenté qui s'introduit dans les rêves des gens pour leur dérober leurs secrets. On lui propose une dernière mission : implanter une idée dans l'esprit d'un héritier.",
            "release_date" => "2010-07-21",
        ],
        [
            "title" => "Interstellar",
            "summary" => "Alors que la Terre devient inhabitable, un ancien pilote part avec une équipe d'explorateurs à travers un trou de ver pour trouver une nouvelle planète où vivre.",
            "release_date" => "2014-11-05",
        ],
        [
            "title" => "Le Roi Lion",
            "summary" => "Le jeune lion Simba doit fuir son royaume après la mort de son père Mufasa, avant de revenir affronter son oncle Scar pour reprendre sa place.",
            "release_date" => "1994-11-09",
        ],
    ];

    return $movies;
}

function getMovieByIndex($index)
{
    $movies = getMovies();

    if (isset($movies[$index])) {
        return $movies[$index];
    }

    return null;
}