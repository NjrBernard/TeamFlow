<?php

namespace Repository;
use PDO;

readonly final class ClientRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function findAllClients(): array
    {
        $sql = $this->pdo->query('SELECT * FROM Clients');
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findClientById(int $id): ?array
{
    $sql = "SELECT * FROM Clients WHERE id = :id";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ?: null;
}

public function createNewClient(array $data): int
{
    $sql = $this->pdo->prepare("INSERT INTO Clients (Nom, SIREN, Adresse, Nom_ref, Prenom_ref, Tel_ref, Email_ref) VALUES (:Nom, :SIREN, :Adresse, :Nom_ref, :Prenom_ref, :Tel_ref, :Email_ref)");
    $sql->execute([
        'Nom' => $data['Nom'],
        'SIREN' => $data['SIREN'],
        'Adresse' => $data['Adresse'] ?? '', // Valeur par défaut
        'Nom_ref' => $data['Nom_ref'] ?? '', // Valeur par défaut
        'Prenom_ref' => $data['Prenom_ref'] ?? '', // Valeur par défaut
        'Tel_ref' => $data['Tel_ref'] ?? 0, // Valeur par défaut
        'Email_ref' => $data['Email_ref'] ?? '', // Valeur par défaut
    ]);

    return (int) $this->pdo->lastInsertId();
}

    public function deleteClient(int $id): void
    {
        $sql = $this->pdo->prepare("DELETE FROM Clients WHERE id = :id");
        $sql->execute(['id' => $id]);
    }

    public function updateClient(int $id, array $data): void
    {
        $sql = $this->pdo->prepare("UPDATE Clients SET Nom = :Nom, SIREN = :SIREN, Email_ref = :Email_ref WHERE id = :id");
        $sql->execute([
            'id' => $id,
            'Nom' => $data['Nom'],
            'SIREN' => $data['SIREN'],
            'Email_ref' => $data['Email_ref'] ?? '', // Valeur par défaut
        ]);
    }

    public function findProjectsByClientId(int $clientId): array
{
    $sql = "SELECT * FROM Projet WHERE id_client = :clientId ORDER BY Date_debut DESC";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute(['clientId' => $clientId]);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}