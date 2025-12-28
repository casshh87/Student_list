<?php
//Здесь сосредоточена вся логика работы с таблицей users

require_once 'database/connect.php';

class UserRepository
{

    public $db;

    public function __construct()
    {
        $this->db = Database::Connect(); // Вызывается метод, возвращается объект PDO
    }

    public function add($name, $email, $password, $surname = '', $gender = '', $group_number = '', $score = 0, $birth_year = 0, $local = '')
    {
        try {
            $stmt = $this->db->prepare("INSERT INTO users (name, surname, email, password, gender, group_number, score, birth_year, local) 
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");


            return $stmt->execute([
                $name,
                $surname,
                $email,
                $password,
                $gender,
                $group_number,
                $score,
                $birth_year,
                $local
            ]);
        } catch (PDOException $e) {
            // 23000 — нарушение ограничений (UNIQUE, FK и т.п.)
            if ($e->getCode() === '23000') {
                return false;
            }

            // Любая другая ошибка — пусть всплывает
            throw $e;
        }
    }

    public function update($password, $name, $email)
    {
        $stmt = $this->db->prepare("UPDATE users SET name = ?, email = ? WHERE password = ?");

        return $stmt->execute([$name, $email, $password]);
    }


    public function getAll($page = 1, $perPage = 50, $sortBy = 'score', $sortOrder = 'DESC')
    {
        $offset = ($page - 1) * $perPage;

        // Безопасный список полей для сортировки
        $allowedSortFields = ['id', 'name', 'surname', 'email', 'gender', 'group_number', 'score', 'birth_year', 'local'];
        $sortBy = in_array($sortBy, $allowedSortFields) ? $sortBy : 'score';
        $sortOrder = strtoupper($sortOrder) === 'ASC' ? 'ASC' : 'DESC';

        $query = "SELECT id, name, surname, email, gender, group_number, score, birth_year, local 
              FROM users 
              ORDER BY $sortBy $sortOrder 
              LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':limit', (int)$perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTotalCount()
    {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM users");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    public function emailExists(string $email): bool
    {
        $stmt = $this->db->prepare(
            "SELECT 1 FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->execute([$email]);
        return (bool) $stmt->fetchColumn();
    }


    public function search($query, $page = 1, $perPage = 50, $sortBy = 'score', $sortOrder = 'DESC')
    {
        $offset = ($page - 1) * $perPage;

        // Безопасный список полей для сортировки
        $allowedSortFields = ['id', 'name', 'surname', 'email', 'gender', 'group_number', 'score', 'birth_year', 'local'];
        $sortBy = in_array($sortBy, $allowedSortFields) ? $sortBy : 'score';
        $sortOrder = strtoupper($sortOrder) === 'ASC' ? 'ASC' : 'DESC';

        // Подготовка поискового запроса
        $searchQuery = '%' . $query . '%';

        $sql = "SELECT id, name, surname, email, gender, group_number, score, birth_year, local 
            FROM users 
            WHERE name LIKE :query 
               OR surname LIKE :query 
               OR email LIKE :query 
               OR group_number LIKE :query 
               OR CAST(score AS CHAR) LIKE :query 
               OR CAST(birth_year AS CHAR) LIKE :query 
               OR local LIKE :query 
            ORDER BY $sortBy $sortOrder 
            LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':query', $searchQuery);
        $stmt->bindValue(':limit', (int)$perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSearchCount($query)
    {
        $searchQuery = '%' . $query . '%';

        $sql = "SELECT COUNT(*) as total FROM users 
            WHERE name LIKE :query 
               OR surname LIKE :query 
               OR email LIKE :query 
               OR group_number LIKE :query 
               OR CAST(score AS CHAR) LIKE :query 
               OR CAST(birth_year AS CHAR) LIKE :query 
               OR local LIKE :query";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':query', $searchQuery);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
}
