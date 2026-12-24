<?php

namespace Repository;

use PDO;

readonly final class PersonnelRepository
{
    public function __construct(private readonly PDO $pdo) {}

    public function findAllPersons(string $sortBy = 'role'): array
{
    $orderClause = match($sortBy) {
        'name' => 'Nom ASC, Prenom ASC',
        'role' => "
            CASE Role
                WHEN 'Dirigeant' THEN 1
                WHEN 'Recruteur-Placeur' THEN 2
                ELSE 3
            END,
            Nom ASC,
            Prenom ASC
        ",
        default => 'id ASC'
    };

    $sql = "SELECT * FROM Personnel ORDER BY {$orderClause}";
    
    $stmt = $this->pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    public function findPersonById(int $id): ?array
    {
        $sql = $this->pdo->prepare('SELECT * FROM Personnel WHERE id = :id');
        $sql->execute(['id' => $id]);
        $person = $sql->fetch(PDO::FETCH_ASSOC);
        return $person === false ? null : $person;
    }

    public function findPersonByEmail(string $email): ?array
    {
        $sql = $this->pdo->prepare('SELECT * FROM Personnel WHERE Email = :email');
        $sql->execute(['email' => $email]);
        $person = $sql->fetch(PDO::FETCH_ASSOC);
        return $person === false ? null : $person;
    }

    public function findCollaboratorsByTeamId(int $id_equipe): array
    {
        $sql = $this->pdo->prepare("
        SELECT p.* 
        FROM Personnel p
        INNER JOIN Equipes_Personnel ep ON p.id = ep.id_personnel
        WHERE p.Role = 'Collaborateur' AND ep.id_equipe = :id_equipe
        ORDER BY p.Nom ASC
    ");
        $sql->execute(['id_equipe' => $id_equipe]);
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findCollaboratorsByRecruiterId(int $recruiterId): array
    {
        $sql = $this->pdo->prepare("
        SELECT DISTINCT p.*
        FROM Personnel p
        INNER JOIN Equipes_Personnel ep1 ON p.id = ep1.id_personnel
        WHERE ep1.id_equipe IN (
            SELECT ep2.id_equipe 
            FROM Equipes_Personnel ep2 
            WHERE ep2.id_personnel = :recruiter_id
        )
        AND p.Role = 'Collaborateur'
        ORDER BY p.Nom, p.Prenom
    ");
        $sql->execute(['recruiter_id' => $recruiterId]);
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

public function findPersonsByTeamOfUser(int $userId): array
{
    $sql = "
        SELECT DISTINCT p.*
        FROM Personnel p
        INNER JOIN Equipes_Personnel ep1 ON p.id = ep1.id_personnel
        INNER JOIN Equipes_Personnel ep2 ON ep1.id_equipe = ep2.id_equipe
        WHERE ep2.id_personnel = :userId
          AND p.Role = 'Collaborateur'
        ORDER BY 
            CASE p.Role
                WHEN 'Dirigeant' THEN 1
                WHEN 'Recruteur-Placeur' THEN 2
                WHEN 'Collaborateur' THEN 3
                ELSE 4
            END,
            p.Nom ASC,
            p.Prenom ASC
    ";
    
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute(['userId' => $userId]);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    public function searchPersons(string $query): array
    {
        $sql = $this->pdo->prepare('
        SELECT * FROM Personnel 
        WHERE Nom LIKE :query1 
           OR Prenom LIKE :query2
           OR Role LIKE :query3
        ORDER BY Nom, Prenom, Role
    ');

        $likeQuery = '%' . $query . '%';
        $sql->execute([
            'query1' => $likeQuery,
            'query2' => $likeQuery,
            'query3' => $likeQuery,
        ]);

        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createNewPerson(array $data): int
    {
        $sql = $this->pdo->prepare("INSERT INTO Personnel (Prenom, Nom, Email, Password, Role, TJM) VALUES (:Prenom, :Nom, :Email, :Password, :Role, :TJM)");
        $sql->execute([
            'Prenom' => $data['Prenom'],
            'Nom' => $data['Nom'],
            'Email' => $data['Email'],
            'Password' => $data['Password'],
            'Role' => $data['Role'],
            'TJM' => $data['TJM'],
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function deletePerson(int $id): void
    {
        $sql = $this->pdo->prepare("DELETE FROM Personnel WHERE id = :id");
        $sql->execute(['id' => $id]);
    }

    public function updatePerson(int $id, array $data): void
    {
        $fields = [];
        foreach ($data as $key => $value) {
            $fields[] = "$key = :$key";
        }
        $fieldsString = implode(', ', $fields);

        $sql = $this->pdo->prepare("UPDATE Personnel SET $fieldsString WHERE id = :id");
        $data['id'] = $id;
        $sql->execute($data);
    }

    /**
     * Récupère toutes les personnes non affectées à un projet
     *
     * @return array
     */
    public function findNonAffectes(): array
    {
        $sql = "

            SELECT id, Prenom, Nom, Email, Password, TJM
            FROM Personnel
            WHERE id NOT IN (
                SELECT DISTINCT id_personnel
                FROM Projet
            )
            ORDER BY Nom, Prenom
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function findPersonsWithoutEquipe(): array
    {
        $sql = "
            SELECT id, Prenom, Nom, Email, Role
            FROM Personnel
            WHERE id NOT IN (
                SELECT DISTINCT id_personnel
                FROM Equipes_Personnel
            )
            ORDER BY Nom, Prenom
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }


public function findCollaboratorsWithoutEquipe(): array
{
    $sql = $this->pdo->query("
        SELECT p.*
        FROM Personnel p
        LEFT JOIN Equipes_Personnel ep ON p.id = ep.id_personnel
        WHERE ep.id_equipe IS NULL
        AND p.Role = 'Collaborateur'
        ORDER BY p.Nom, p.Prenom
    ");
    return $sql->fetchAll(PDO::FETCH_ASSOC);
}
    public function findAll(): array
    {
        $sql = "SELECT * FROM Personnel ORDER BY Nom, Prenom";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }

    /**
     * Trouve une personne par son ID
     *
     * @param int $id
     * @return array|null
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM Personnel WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id' => $id
        ]);

        $result = $stmt->fetch();

        return $result ?: null;
    }

    public function updatePassword(int $id, string $newPassword): void
    {
        $sql = $this->pdo->prepare("UPDATE Personnel 
        SET Password = :password,
        reset_token = NULL,
        reset_expires = NULL,
        reset_used = 1
        WHERE id = :id");
        $sql->execute([
            'id' => $id,
            'password' => password_hash($newPassword, PASSWORD_BCRYPT)
        ]);
    }

    public function markResetUsed(int $id): void
    {
        $stmt = $this->pdo->prepare("UPDATE Personnel SET reset_used = 1, reset_token = NULL, reset_expires = NULL WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    public function verifyPassword(string $email, string $password): ?array
    {
        $person = $this->findPersonByEmail($email);

        if ($person === null) {
            return null;
        }

        if (password_verify($password, $person['Password'])) {
            return $person;
        }

        return null;
    }

    public function findPersonsByRole(string $role): array
    {
        $sql = $this->pdo->prepare('SELECT * FROM Personnel WHERE Role = :role');
        $sql->execute(['role' => $role]);
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findTeamsByPersonId(int $personId): array
    {
        $sql = $this->pdo->prepare('
        SELECT e.* 
        FROM Equipe e
        INNER JOIN Personnel_Equipe pe ON e.id = pe.id_equipe
        WHERE pe.id_personnel = :personId
    ');
        $sql->execute(['personId' => $personId]);
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }


    public function updateResetToken(int $id, string $token, string $expires): void
    {
        $sql = $this->pdo->prepare(
            "UPDATE Personnel 
        SET reset_token = :token, 
        reset_expires = :expires,
        reset_used = 0
        WHERE id = :id
        "
        );
        $sql->execute([
            'id' => $id,
            'token' => $token,
            'expires' => $expires
        ]);
    }

    public function findByToken(string $token)
    {
        $sql = $this->pdo->prepare(
            "SELECT * FrOM Personnel
        WHERE reset_token = :token
        AND reset_expires > NOW()
        AND reset_used = 0
        LIMIT 1
        "
        );
        $sql->execute(['token' => $token]);
        return $sql->fetch(PDO::FETCH_ASSOC);
    }
}
