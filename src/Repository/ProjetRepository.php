<?php

namespace Repository;
use PDO;

readonly final class ProjetRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function findAllProjects(): array
    {
        $sql = $this->pdo->query('SELECT * FROM Projet');
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findProjectById(int $id): ?array
    {
        $sql = $this->pdo->prepare('SELECT * FROM Projet WHERE id = :id');
        $sql->execute(['id' => $id]);
        $projet = $sql->fetch(PDO::FETCH_ASSOC);
        return $projet === false ? null : $projet;
    }

    public function createNewProject(array $data): int
    {
        $sql = $this->pdo->prepare("INSERT INTO Projet (Nom, Date_debut, Date_fin, Statut, Effort_estime, id_personnel, id_client, id_equipe) VALUES (:Nom, :Date_debut, :Date_fin, :Statut, :Effort_estime, :id_personnel, :id_client, :id_equipe)");
        $sql->execute([
            'Nom' => $data['Nom'],
            'Date_debut' => $data['Date_debut'],
            'Date_fin' => $data['Date_fin'],
            'Statut' => $data['Statut'],
            'Effort_estime' => $data['Effort_estime'],
            'id_personnel' => $data['id_personnel'],
            'id_client' => $data['id_client'],
            'id_equipe' => $data['id_equipe'],
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function deleteProject(int $id): void
    {
        $sql = $this->pdo->prepare("DELETE FROM Projet WHERE id = :id");
        $sql->execute(['id' => $id]);
    }

    public function updateProject(int $id, array $data): void
    {
        $sql = $this->pdo->prepare("UPDATE Projet SET Nom = :Nom, Date_debut = :Date_debut, Date_fin = :Date_fin, Statut = :Statut, Effort_estime = :Effort_estime, id_personnel = :id_personnel, id_client = :id_client, id_equipe = :id_equipe WHERE id = :id");
        $sql->execute([
            'id' => $id,
            'Nom' => $data['Nom'],
            'Date_debut' => $data['Date_debut'],
            'Date_fin' => $data['Date_fin'],
            'Statut' => $data['Statut'],
            'Effort_estime' => $data['Effort_estime'] ?? null,
            'id_personnel' => $data['id_personnel'],
            'id_client' => $data['id_client'],
            'id_equipe' => $data['id_equipe'],
        ]);
    }

    public function findAllProjectsWithRealEffort(): array
{
    $requete = $this->pdo->query("SELECT projet.*, COALESCE(SUM(tache.Effort), 0) AS Effort_reel FROM Projet AS projet LEFT JOIN Taches AS tache ON tache.id_projet = projet.id GROUP BY projet.id");

    return $requete->fetchAll(PDO::FETCH_ASSOC);
}

    public function findAllProjectsWithTasks(): array
    {
        $requete = $this->pdo->query("SELECT projet.*, tache.* FROM Projet AS projet LEFT JOIN Taches AS tache ON tache.id_projet = projet.id ORDER BY projet.id");

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }
}