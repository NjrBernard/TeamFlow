<?php

namespace Repository;
use PDO;

readonly final class ClientRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

public function findAllClients(): array {
        $sql = $this->pdo->query('SELECT * FROM Clients');
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createNewClient(array $data): int {
        $sql = $this->pdo->prepare("INSERT INTO Clients (Nom, SIREN, Projet) VALUES (:Nom, :SIREN, :Projet)");
        $sql->execute([
            'Nom' => $data['Nom'],
            'SIREN' => $data['SIREN'],
            'Projet' => $data['Projet'],
        ]);

       return (int) $this->pdo->lastInsertId();
    }

    public function deleteClient(int $id): void {
        $sql = $this->pdo->prepare("DELETE FROM Clients WHERE id = :id");
        $sql->execute(['id' => $id]);
    }

    public function updateClient(int $id, array $data): void {
        $sql = $this->pdo->prepare("UPDATE Clients SET nom = :Nom, SIREN = :SIREN, Projet = :Projet WHERE id = :id");
        $sql->execute([
            'id' => $id,
            'Nom' => $data['Nom'],
            'SIREN' => $data['SIREN'],
            'Projet' => $data['Projet'],
            'TJM' => $data['TJM'],
        ]);
    }
}