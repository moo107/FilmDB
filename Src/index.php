<?php
    // Functie: registratie van films en acteurs 
    // Auteur: Mohamed El Majaiti

    // Initialisatie
    require_once 'classes/Database.php';
    require_once 'classes/Genre.php';
    require_once 'classes/Film.php';
    require_once 'classes/Acteur.php';


    $toegestanePaginas = ['home', 'film', 'acteur', 'koppelen'];
    $pagina = $_GET['pagina'] ?? 'home';
    if (!in_array($pagina, $toegestanePaginas)) {
        $pagina = 'home';
    }

    $melding = "";
    $fout = "";

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // Film toevoegen
        if (isset($_POST['film-btn'])) {
            $filmnaam = trim($_POST['filmnaam'] ?? '');
            $genreId = (int)($_POST['genre_id'] ?? 0);

            if ($filmnaam === '' || $genreId === 0) {
                $fout = "Vul een filmnaam in en kies een genre.";
            } else if (strlen($filmnaam) > 100) {
                $fout = "De filmnaam mag maximaal 100 tekens zijn.";
            } else {
                $film = new Film();
                $film->setFilmnaam($filmnaam);
                $film->setGenreId($genreId);
                if ($film->addFilm()) {
                    $melding = "Film toegevoegd.";
                } else {
                    $fout = "Film toevoegen is mislukt.";
                }
            }
        }

        // Acteur toevoegen
        if (isset($_POST['acteur-btn'])) {
            $acteurnaam = trim($_POST['acteurnaam'] ?? '');

            if ($acteurnaam === '') {
                $fout = "Vul een acteurnaam in.";
            } else if (strlen($acteurnaam) > 100) {
                $fout = "De acteurnaam mag maximaal 100 tekens zijn.";
            } else {
                $acteur = new Acteur();
                $acteur->setActeurnaam($acteurnaam);
                if ($acteur->addActeur()) {
                    $melding = "Acteur toegevoegd.";
                } else {
                    $fout = "Acteur toevoegen is mislukt.";
                }
            }
        }

        // Acteur koppelen aan film
        if (isset($_POST['koppel-btn'])) {
            $filmId = (int)($_POST['film_id'] ?? 0);
            $acteurId = (int)($_POST['acteur_id'] ?? 0);

            if ($filmId === 0 || $acteurId === 0) {
                $fout = "Kies een film en een acteur.";
            } else {
                $film = new Film();
                $film->setId($filmId);
                if ($film->koppelActeur($acteurId)) {
                    $melding = "Acteur gekoppeld aan de film.";
                } else {
                    $fout = "Koppelen is mislukt, deze acteur is waarschijnlijk al aan deze film gekoppeld.";
                }
            }
        }
    }

    // Gegevens ophalen uit de database voor de gekozen pagina
    $films = [];
    $genres = [];
    $acteurs = [];

    if ($pagina === 'home') {
        $films = (new Film())->getFilms();
    }
    if ($pagina === 'film') {
        $genres = (new Genre())->getGenres();
    }
    if ($pagina === 'koppelen') {
        $films = (new Film())->getFilms();
        $acteurs = (new Acteur())->getActeurs();
    }
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FilmDB</title>
    <style>
        body { margin: 0; font-family: Arial, Helvetica, sans-serif; color: #1f2933; background: #ffffff; }
        nav { background: #1F3A5F; display: flex; justify-content: space-between; align-items: center; padding: 14px 40px; }
        nav .logo { color: #ffffff; font-weight: bold; font-size: 20px; }
        nav a { color: #ffffff; text-decoration: none; margin-left: 24px; font-size: 14px; }
        nav a.actief { text-decoration: underline; }
        main { padding: 30px 40px; max-width: 900px; }
        h1 { font-size: 24px; margin: 0 0 16px 0; padding-bottom: 12px; border-bottom: 1px solid #e4e7eb; }
        table { width: 100%; border-collapse: collapse; border: 1px solid #e4e7eb; }
        th { background: #eef0f4; text-align: left; font-size: 13px; padding: 10px; }
        td { padding: 12px 10px; border-top: 1px solid #e4e7eb; font-size: 14px; }
        label { display: block; font-size: 13px; margin: 14px 0 6px 0; }
        input[type=text], select { width: 100%; max-width: 360px; padding: 10px; background: #f0f1f3; border: 1px solid #d5d9df; border-radius: 4px; font-size: 14px; box-sizing: border-box; }
        button { margin-top: 18px; background: #1F3A5F; color: #ffffff; border: 0; padding: 10px 18px; border-radius: 4px; font-size: 14px; cursor: pointer; }
        .melding { background: #e3f6e8; border: 1px solid #9bd6aa; padding: 10px; margin-bottom: 16px; border-radius: 4px; }
        .fout { background: #fdeaea; border: 1px solid #e5a3a3; padding: 10px; margin-bottom: 16px; border-radius: 4px; }
    </style>
</head>
<body>

    <nav>
        <span class="logo">FilmDB</span>
        <div>
            <a href="?pagina=home" class="<?= $pagina === 'home' ? 'actief' : '' ?>">Home</a>
            <a href="?pagina=film" class="<?= $pagina === 'film' ? 'actief' : '' ?>">Film toevoegen</a>
            <a href="?pagina=acteur" class="<?= $pagina === 'acteur' ? 'actief' : '' ?>">Acteur toevoegen</a>
            <a href="?pagina=koppelen" class="<?= $pagina === 'koppelen' ? 'actief' : '' ?>">Acteur koppelen</a>
        </div>
    </nav>

    <main>

        <?php if ($melding !== ''): ?>
            <div class="melding"><?= htmlspecialchars($melding) ?></div>
        <?php endif; ?>
        <?php if ($fout !== ''): ?>
            <div class="fout"><?= htmlspecialchars($fout) ?></div>
        <?php endif; ?>

        <?php if ($pagina === 'home'): ?>

            <h1>Overzicht films en acteurs</h1>
            <table>
                <tr>
                    <th>Filmnaam</th>
                    <th>Genre</th>
                    <th>Acteurs</th>
                </tr>
                <?php if (count($films) === 0): ?>
                    <tr><td colspan="3">Er zijn nog geen films toegevoegd.</td></tr>
                <?php endif; ?>
                <?php foreach ($films as $film): ?>
                    <tr>
                        <td><?= htmlspecialchars($film['filmnaam']) ?></td>
                        <td><?= htmlspecialchars($film['genrenaam']) ?></td>
                        <td><?= htmlspecialchars($film['acteurs'] ?? '') ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>

        <?php elseif ($pagina === 'film'): ?>

            <h1>Film toevoegen</h1>
            <form action="?pagina=film" method="POST">
                <label for="filmnaam">Filmnaam</label>
                <input type="text" id="filmnaam" name="filmnaam" maxlength="100">

                <label for="genre_id">Genre</label>
                <select id="genre_id" name="genre_id">
                    <option value="">Selecteer een genre</option>
                    <?php foreach ($genres as $genre): ?>
                        <option value="<?= (int)$genre['id'] ?>"><?= htmlspecialchars($genre['genrenaam']) ?></option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" name="film-btn">Opslaan</button>
            </form>

        <?php elseif ($pagina === 'acteur'): ?>

            <h1>Acteur toevoegen</h1>
            <form action="?pagina=acteur" method="POST">
                <label for="acteurnaam">Acteurnaam</label>
                <input type="text" id="acteurnaam" name="acteurnaam" maxlength="100">

                <button type="submit" name="acteur-btn">Opslaan</button>
            </form>

        <?php elseif ($pagina === 'koppelen'): ?>

            <h1>Acteur koppelen aan film</h1>
            <form action="?pagina=koppelen" method="POST">
                <label for="film_id">Kies een film</label>
                <select id="film_id" name="film_id">
                    <option value="">Selecteer een film</option>
                    <?php foreach ($films as $film): ?>
                        <option value="<?= (int)$film['id'] ?>"><?= htmlspecialchars($film['filmnaam']) ?></option>
                    <?php endforeach; ?>
                </select>

                <label for="acteur_id">Kies een acteur</label>
                <select id="acteur_id" name="acteur_id">
                    <option value="">Selecteer een acteur</option>
                    <?php foreach ($acteurs as $acteur): ?>
                        <option value="<?= (int)$acteur['id'] ?>"><?= htmlspecialchars($acteur['acteurnaam']) ?></option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" name="koppel-btn">Koppelen</button>
            </form>

        <?php endif; ?>

    </main>

</body>
</html>