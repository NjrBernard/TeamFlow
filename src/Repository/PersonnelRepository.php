<?php

namespace Repository;
use PDO;

readonly final class PersonnelRepository
{
    public function __construct(private readonly PDO $pdo)
    {
}

    public function findAllPersonnes(): array {
        $sql = $this->pdo->query('SELECT * FROM Personnel');
        return $sql->fetchAll(PDO::FETCH_ASSOC);

    }

    public function findAllTaches(): array {
        $sql = $this->pdo->query('SELECT * FROM Taches');
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }


    public function findAllProjets(): array {
        $sql = $this->pdo->query('SELECT * FROM Projets');
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }


    public function createNewPersonne(array $data): int {
        $sql = $this->pdo->prepare("INSERT INTO Personnel (Prenom, Nom, Role, TJM) VALUES (:Prenom, :Nom, :Role, :TJM)");
        $sql->execute([
            'Prenom' => $data['Prenom'],
            'Nom' => $data['Nom'],
            'Role' => $data['Role'],
            'TJM' => $data['TJM'],
        ]);

       return (int) $this->pdo->lastInsertId();
    }

    public function deletePersonne(int $id): void {
        $sql = $this->pdo->prepare("DELETE FROM Personnel WHERE id = :id");
        $sql->execute(['id' => $id]);
    }

    public function updatePersonne(int $id, array $data): void {
        $sql = $this->pdo->prepare("UPDATE Personnel SET Prenom = :Prenom, Nom = :Nom, Role = :Role, TJM = :TJM WHERE id = :id");
        $sql->execute([
            'id' => $id,
            'Prenom' => $data['Prenom'],
            'Nom' => $data['Nom'],
            'Role' => $data['Role'],
            'TJM' => $data['TJM'],
        ]);
    }

}