<?php
    // Functie: classdefinitie Genre
    // Auteur: Mohamed El Majaiti

    require_once __DIR__ . '/Database.php';

    class Genre {

        // Eigenschappen
        private int $id = 0;
        private string $genrenaam = "";

        public function setId(int $id) {
            $this->id = $id;
        }
        public function setGenrenaam(string $genrenaam) {
            $this->genrenaam = $genrenaam;
        }

        // Haalt alle genres op (voor de dropdown)
        public function getGenres(): array {
            $conn = (new Database())->connect();
            $stmt = $conn->prepare("SELECT id, genrenaam FROM genre ORDER BY genrenaam");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
?>