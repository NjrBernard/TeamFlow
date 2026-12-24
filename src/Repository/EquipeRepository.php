<?php

namespace Repository;

use PDO;

class EquipeRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    /**
     * Récupérer toutes les équipes
     */
    public function findAllEquipes(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM Equipes ORDER BY Nom ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer une équipe par son ID
     */
    public function findEquipeById(int $id): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM Equipes WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Créer une nouvelle équipe
     */
    public function createNewEquipe(array $data): bool
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO Equipes (Nom, Description) VALUES (:nom, :description)"
        );

        return $stmt->execute([
            'nom' => $data['Nom'],
            'description' => $data['Description'] ?? null
        ]);
    }

    /**
     * Mettre à jour une équipe
     */
    public function updateEquipe(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE Equipes SET Nom = :nom, Description = :description WHERE id = :id"
        );

        return $stmt->execute([
            'id' => $id,
            'nom' => $data['Nom'],
            'description' => $data['Description'] ?? null
        ]);
    }

    /**
     * Supprimer une équipe
     */
    public function deleteEquipe(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM Equipes WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Récupérer tous les membres d'une équipe
     */
    public function getMembres(int $id_equipe): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT p.* FROM Personnel p
             INNER JOIN Equipes_Personnel ep ON p.id = ep.id_personnel
             WHERE ep.id_equipe = :id_equipe
             ORDER BY p.Nom, p.Prenom"
        );
        $stmt->execute(['id_equipe' => $id_equipe]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ajouter un membre à une équipe
     */
    public function addMembre(int $id_equipe, int $id_personnel): bool
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO Equipes_Personnel (id_equipe, id_personnel) VALUES (:id_equipe, :id_personnel)"
        );

        return $stmt->execute([
            'id_equipe' => $id_equipe,
            'id_personnel' => $id_personnel
        ]);
    }

    /**
     * Retirer un membre d'une équipe
     */
    public function removeMembre(int $id_equipe, int $id_personnel): bool
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM Equipes_Personnel WHERE id_equipe = :id_equipe AND id_personnel = :id_personnel"
        );

        return $stmt->execute([
            'id_equipe' => $id_equipe,
            'id_personnel' => $id_personnel
        ]);
    }

    /**
     * Vérifier si un personnel est déjà dans une équipe
     */
    public function isMembreInEquipe(int $id_equipe, int $id_personnel): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM Equipes_Personnel WHERE id_equipe = :id_equipe AND id_personnel = :id_personnel"
        );
        $stmt->execute([
            'id_equipe' => $id_equipe,
            'id_personnel' => $id_personnel
        ]);
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Récupérer le dernier ID inséré
     */
    public function getLastInsertId(): int
    {
        return (int) $this->pdo->lastInsertId();
    }

    public function getProjetsByEquipe(int $id_equipe): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT pr.* FROM Projet pr
         WHERE pr. id_equipe = :id_equipe
         ORDER BY pr.Date_debut DESC"
        );
        $stmt->execute(['id_equipe' => $id_equipe]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findTeamsByRecruiterId(int $recruiterId): array
    {
        $sql = $this->pdo->prepare("
        SELECT e.*
        FROM Equipes e
        INNER JOIN Equipes_Personnel ep ON e.id = ep.id_equipe
        WHERE ep.id_personnel = :recruiter_id
        ORDER BY e.Nom
    ");
    $sql->execute(['recruiter_id' => $recruiterId]);
    return $sql->fetchAll(PDO::FETCH_ASSOC);
}

public function findAllEquipesMembers(): array
{
    $sql = $this->pdo->query('SELECT id_equipe, id_personnel FROM Equipes_Personnel');
    return $sql->fetchAll(PDO::FETCH_ASSOC);
}
}
