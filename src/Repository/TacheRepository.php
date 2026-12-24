<?php

namespace Repository;
use PDO;

readonly final class TacheRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function findAllTasks(): array
    {
        $sql = $this->pdo->query('SELECT * FROM Taches');
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findAllTaskPersonnel(): array
    {
        $sql = $this->pdo->query('SELECT * FROM Taches_Personnel');
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findTaskById(int $id): ?array
    {
        $sql = $this->pdo->prepare('SELECT * FROM Taches WHERE id = :id');
        $sql->execute(['id' => $id]);
        $tache = $sql->fetch(PDO::FETCH_ASSOC);
        return $tache === false ? null : $tache;
    }

    public function findTasksByProjectId(int $projectId): array
    {
        $sql = $this->pdo->prepare('SELECT * FROM Taches WHERE id_projet = :project_id ORDER BY Nom ASC');
        $sql->execute(['project_id' => $projectId]);
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findPersonnelByTaskId(int $taskId): array
    {
        $sql = $this->pdo->prepare('
        SELECT p.* 
        FROM Personnel p
        INNER JOIN Taches_Personnel tp ON p.id = tp.id_personnel
        WHERE tp.id_taches = :task_id
    ');
        $sql->execute(['task_id' => $taskId]);
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findCollaborateursByTaskId(int $taskId): array
    {
        $sql = $this->pdo->prepare('
            SELECT DISTINCT p.id, p.Prenom, p.Nom
            FROM Personnel p
            INNER JOIN Taches_Personnel tp ON p.id = tp.id_personnel
            WHERE tp.id_taches = :task_id
            ORDER BY p.Prenom, p.Nom
        ');
        $sql->execute(['task_id' => $taskId]);
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addTachePersonnel(int $idTache, int $idPersonnel): void
    {
        $sql = $this->pdo->prepare("
        INSERT INTO Taches_Personnel (id_taches, id_personnel) 
        VALUES (:id_tache, :id_personnel)
    ");
        $sql->execute([
            'id_tache' => $idTache,
            'id_personnel' => $idPersonnel
        ]);
    }

    public function createNewTask(array $data): int
    {
        $sql = $this->pdo->prepare("INSERT INTO Taches (Nom, Date_debut, Date_fin, Effort, Statut, id_projet) VALUES (:Nom, :Date_debut, :Date_fin, :Effort, :Statut, :id_projet)");
        $sql->execute([
            'Nom' => $data['Nom'],
            'Date_debut' => $data['Date_debut'] ?: null,
            'Date_fin' => $data['Date_fin'] ?: null,
            'Effort' => $data['Effort'] ?? 0,
            'Statut' => $data['Statut'] ?? 'non débuté',
            'id_projet' => $data['id_projet'],
        ]);

        return (int) $this->pdo->lastInsertId();
    }


    public function deleteTask(int $id): void
    {
        $sql = $this->pdo->prepare("DELETE FROM Taches WHERE id = :id");
        $sql->execute(['id' => $id]);
    }

    public function updateTask(int $id, array $data): void
    {
        $sql = $this->pdo->prepare("UPDATE Taches SET Nom = :Nom, Date_debut = :Date_debut, Date_fin = :Date_fin, Effort = :Effort, Statut = :Statut, id_projet = :id_projet WHERE id = :id");
        $sql->execute([
            'id' => $id,
            'Nom' => $data['Nom'],
            'Date_debut' => $data['Date_debut'] ?: null,
            'Date_fin' => $data['Date_fin'] ?: null,
            'Effort' => $data['Effort'] ?? 0,
            'Statut' => $data['Statut'] ?? 'non débuté',
            'id_projet' => $data['id_projet'],
        ]);
    }

    public function incrementEffort(int $taskId, float $increment): void
    {
        $sql = $this->pdo->prepare("
        UPDATE Taches
        SET Effort = Effort + :increment
        WHERE id = :id
    ");

        $sql->execute([
            'increment' => $increment,
            'id' => $taskId
        ]);
    }

    public function calculateRealEffortByProjectId(int $projectId): float
    {
        $sql = $this->pdo->prepare('SELECT SUM(Effort) as total FROM Taches WHERE id_projet =:project_id');
        $sql->execute(['project_id' => $projectId]);
        $result = $sql->fetch(PDO::FETCH_ASSOC);
        return (float) ($result['total'] ?? 0);
    }

    public function getDoneTasksByPersonnel(?int $idPersonnel = null): array
    {
        $sql = "
        SELECT 
            t.id,
            t.Nom,
            t.Date_debut,
            t.Date_fin,
            t.Effort,
            t.Statut,
            t.id_projet,
            p.Nom AS Nom_Projet,
            tp.id_personnel,
            pers.Prenom,
            pers.Nom AS Nom_Personnel
        FROM Taches t
        INNER JOIN Taches_Personnel tp ON tp.id_taches = t.id
        INNER JOIN Personnel pers ON pers.id = tp.id_personnel
        LEFT JOIN Projet p ON p.id = t.id_projet
    ";

        $params = [];
        if ($idPersonnel) {
            $sql .= " WHERE tp.id_personnel = :id_personnel";
            $params['id_personnel'] = $idPersonnel;
        }

        $sql .= " ORDER BY t.Date_fin DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus(int $taskId, string $status): void
{
    $sql = $this->pdo->prepare("
        UPDATE Taches 
        SET Statut = :status
        WHERE id = :task_id
    ");
    $sql->execute([
        'status' => $status,
        'task_id' => $taskId
    ]);
}

public function getFilteredTasks(int $personnelId = 0, string $status = 'all'): array
{
    $sql = "
        SELECT 
            t.id,
            t.Nom,
            t.Date_debut,
            t.Date_fin,
            t.Effort,
            t.Statut,
            p.Nom AS Nom_Projet,
            pe.id AS id_personnel,
            pe.Prenom,
            pe.Nom AS Nom_Personnel
        FROM Taches t
        INNER JOIN Taches_Personnel tp ON tp.id_taches = t.id
        INNER JOIN Personnel pe ON pe.id = tp.id_personnel
        LEFT JOIN Projet p ON p.id = t.id_projet
        WHERE 1 = 1
    ";

    $params = [];

    if ($personnelId > 0) {
        $sql .= " AND pe.id = :personnel";
        $params['personnel'] = $personnelId;
    }

    if ($status !== 'all') {
        $sql .= " AND t.Statut = :status";
        $params['status'] = $status;
    }

    $sql .= " ORDER BY t.Date_fin DESC";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);

}

    public function findTasksByStatus(string $status): array
{
    $sql = "SELECT * FROM Taches WHERE Statut = :status";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute(['status' => $status]);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function findTaskPersonnelByTaskIds(array $taskIds): array
{
    if (empty($taskIds)) {
        return [];
    }

    $placeholders = implode(',', array_fill(0, count($taskIds), '?'));
    
    $sql = "
        SELECT id_personnel, id_taches 
        FROM Taches_Personnel 
        WHERE id_taches IN ($placeholders)
    ";
    
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute($taskIds);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}