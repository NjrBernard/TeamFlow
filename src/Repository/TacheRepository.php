<?php

namespace Repository;
use PDO;

readonly final class TachesRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

public function findAllTaches(): array {
        $sql = $this->pdo->query('SELECT * FROM Taches');
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createNewTache(array $data): int {
        $sql = $this->pdo->prepare("INSERT INTO Taches (Nom, Date_debut, Date_fin, effort) VALUES (:Nom, :Date_debut, :Date_fin, :effort)");
        $sql->execute([
            'Nom' => $data['Nom'],
            'Date_debut' => $data['Date_debut'],
            'Date_fin' => $data['Date_fin'],
            'effort' => $data['effort'],
        ]);

       return (int) $this->pdo->lastInsertId();
    }

    public function deleteTache(int $id): void {
        $sql = $this->pdo->prepare("DELETE FROM Taches WHERE id = :id");
        $sql->execute(['id' => $id]);
    }

    public function updateTache(int $id, array $data): void {
        $sql = $this->pdo->prepare("UPDATE Taches SET Nom = :Nom, Date_debut = :Date_debut, Date_fin = :Date_fin, effort = :effort WHERE id = :id");
        $sql->execute([
            'id' => $id,
            'prenom' => $data['prenom'],
            'nom' => $data['nom'],
            'date_debut' => $data['date_debut'],
            'date_fin' => $data['date_fin'],
            'effort' => $data['effort'],
        ]);
    }
}