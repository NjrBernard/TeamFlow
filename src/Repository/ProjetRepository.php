<?php

namespace Repository;
use PDO;

readonly final class ProjetRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

public function findAllProjets(): array {
        $sql = $this->pdo->query('SELECT * FROM Projets');
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createNewProjet(array $data): int {
        $sql = $this->pdo->prepare("INSERT INTO Projets (Nom, Date_debut, Date_fin) VALUES (:Nom, :Date_debut, :Date_fin)");
        $sql->execute([
            'Nom' => $data['Nom'],
            'Date_debut' => $data['Date_debut'],
            'Date_fin' => $data['Date_fin'],
        ]);

       return (int) $this->pdo->lastInsertId();
    }

    public function deleteProjet(int $id): void {
        $sql = $this->pdo->prepare("DELETE FROM Projets WHERE id = :id");
        $sql->execute(['id' => $id]);
    }

    public function updateProjet(int $id, array $data): void {
        $sql = $this->pdo->prepare("UPDATE Projets SET Nom = :Nom, Date_debut = :Date_debut, Date_fin = :Date_fin WHERE id = :id");
        $sql->execute([
            'id' => $id,
            'Nom' => $data['Nom'],
            'Date_debut' => $data['Date_debut'],
            'Date_fin' => $data['Date_fin'],
        ]);
    }
}