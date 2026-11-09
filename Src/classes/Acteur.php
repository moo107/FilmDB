<?php
    // Functie: classdefinitie Acteur
    // Auteur: Mohamed El Majaiti

    require_once __DIR__ . '/Database.php';

    class Acteur {

        // Eigenschappen
        private int $id = 0;
        private string $acteurnaam = "";

        public function setId(int $id) {
            $this->id = $id;
        }
        public function setActeurnaam(string $acteurnaam) {
            $this->acteurnaam = $acteurnaam;
        }

        // Slaat een nieuwe acteur op, true als het gelukt is
        public function addActeur(): bool {
            try {
                $conn = (new Database())->connect();
                $stmt = $conn->prepare("INSERT INTO acteur (acteurnaam) VALUES (:acteurnaam)");
                $stmt->execute(['acteurnaam' => $this->acteurnaam]);
                return true;
            } catch (PDOException $e) {
                return false;
            }
        }

        // Haalt alle acteurs op (voor de dropdown)
        public function getActeurs(): array {
            $conn = (new Database())->connect();
            $stmt = $conn->prepare("SELECT id, acteurnaam FROM acteur ORDER BY acteurnaam");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
?>