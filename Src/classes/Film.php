<?php
    // Functie: classdefinitie Film
    // Auteur: Mohamed El Majaiti

    require_once __DIR__ . '/Database.php';

    class Film {

        // Eigenschappen
        private int $id = 0;
        private string $filmnaam = "";
        private int $genreId = 0;

        public function setId(int $id) {
            $this->id = $id;
        }
        public function setFilmnaam(string $filmnaam) {
            $this->filmnaam = $filmnaam;
        }
        public function setGenreId(int $genreId) {
            $this->genreId = $genreId;
        }

        // Slaat een nieuwe film op, true als het gelukt is
        public function addFilm(): bool {
            try {
                $conn = (new Database())->connect();
                $stmt = $conn->prepare("INSERT INTO film (filmnaam, genre_id) VALUES (:filmnaam, :genre_id)");
                $stmt->execute([
                    'filmnaam' => $this->filmnaam,
                    'genre_id' => $this->genreId
                ]);
                return true;
            } catch (PDOException $e) {
                return false;
            }
        }

        // Haalt alle films op met hun genre en acteurs (voor het overzicht en de dropdown)
        public function getFilms(): array {
            $conn = (new Database())->connect();
            $stmt = $conn->prepare("
                SELECT film.id, film.filmnaam, genre.genrenaam,
                       GROUP_CONCAT(acteur.acteurnaam ORDER BY acteur.acteurnaam SEPARATOR ', ') AS acteurs
                FROM film
                JOIN genre ON film.genre_id = genre.id
                LEFT JOIN film_acteur ON film.id = film_acteur.film_id
                LEFT JOIN acteur ON film_acteur.acteur_id = acteur.id
                GROUP BY film.id, film.filmnaam, genre.genrenaam
                ORDER BY film.filmnaam
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        // Koppelt een acteur aan deze film, false als het al gekoppeld is of mislukt
        public function koppelActeur(int $acteurId): bool {
            try {
                $conn = (new Database())->connect();
                $stmt = $conn->prepare("INSERT INTO film_acteur (film_id, acteur_id) VALUES (:film_id, :acteur_id)");
                $stmt->execute([
                    'film_id' => $this->id,
                    'acteur_id' => $acteurId
                ]);
                return true;
            } catch (PDOException $e) {
                return false;
            }
        }
    }
?>