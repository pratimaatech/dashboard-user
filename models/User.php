<?php
/**
 * User Model
 * ----------
 * Handles all database operations for the `users` table.
 * All queries use PDO prepared statements (SQL-injection safe).
 * PDO - PHP Data Objects
 */

require_once __DIR__ . '/../config/database.php';

class User
{
    private PDO $db; //PDO object store 

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    // ──────────────────────────────────────────────────────────
    // CREATE
    // ──────────────────────────────────────────────────────────

 
//   Insert a new user record.
     
    public function create(array $data): int
    {
        $sql = "INSERT INTO users (first_name, last_name, email, phone)
                VALUES (:first_name, :last_name, :email, :phone)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':first_name' => $this->sanitize($data['first_name']),
            ':last_name'  => $this->sanitize($data['last_name']),
            ':email'      => $this->sanitize($data['email']),
            ':phone'      => $this->sanitize($data['phone']),
        ]); //Values bind

        return (int) $this->db->lastInsertId(); //Last ID return
    }

    // ──────────────────────────────────────────────────────────
    // READ
    // ──────────────────────────────────────────────────────────

  
    //  Fetch all users with optional search and pagination.
  
    public function getAll(string $search = '', int $limit = 10, int $offset = 0): array
    {
        $params = [];

        if ($search !== '') {
            $like = '%' . $search . '%';
            $sql  = "SELECT * FROM users
                     WHERE name_to_use LIKE :search1
                        OR email       LIKE :search2
                        OR phone       LIKE :search3
                     ORDER BY id DESC
                     LIMIT :limit OFFSET :offset";

            $params[':search1'] = $like;
            $params[':search2'] = $like;
            $params[':search3'] = $like;
        } else {
            $sql = "SELECT * FROM users ORDER BY id DESC LIMIT :limit OFFSET :offset";
        }

        $params[':limit']  = $limit;
        $params[':offset'] = $offset;

        $stmt = $this->db->prepare($sql);

        // Bind integers with the correct PDO type so LIMIT/OFFSET work correctly
        foreach ($params as $key => $value) {
            if (in_array($key, [':limit', ':offset'], true)) {
                $stmt->bindValue($key, $value, PDO::PARAM_INT);
            } else {
                $stmt->bindValue($key, $value, PDO::PARAM_STR);
            }
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Count total users (with optional search filter).
     */
    public function countAll(string $search = ''): int
    {
        if ($search !== '') {
            $like = '%' . $search . '%';
            $sql  = "SELECT COUNT(*) FROM users
                     WHERE name_to_use LIKE :search1
                        OR email       LIKE :search2
                        OR phone       LIKE :search3";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':search1' => $like,
                ':search2' => $like,
                ':search3' => $like,
            ]);
        } else {
            $stmt = $this->db->query("SELECT COUNT(*) FROM users");
        }

        return (int) $stmt->fetchColumn();
    }

    /**
     * Fetch a single user by primary key.
     */
    public function getById(int $id): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Check whether an email already exists (optionally excluding a user ID).
     */
    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare(
                "SELECT COUNT(*) FROM users WHERE email = :email AND id != :id"
            );
            $stmt->execute([':email' => $email, ':id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare(
                "SELECT COUNT(*) FROM users WHERE email = :email"
            );
            $stmt->execute([':email' => $email]);
        }

        return (int) $stmt->fetchColumn() > 0;
    }

    // ──────────────────────────────────────────────────────────
    // UPDATE
    // ──────────────────────────────────────────────────────────

    /**
     * Update an existing user. updated_at is handled by the DB trigger.
     */
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE users
                SET first_name = :first_name,
                    last_name  = :last_name,
                    email      = :email,
                    phone      = :phone
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':first_name' => $this->sanitize($data['first_name']),
            ':last_name'  => $this->sanitize($data['last_name']),
            ':email'      => $this->sanitize($data['email']),
            ':phone'      => $this->sanitize($data['phone']),
            ':id'         => $id,
        ]);
    }

    // ──────────────────────────────────────────────────────────
    // DELETE
    // ──────────────────────────────────────────────────────────

    /**
     * Delete a user by primary key.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // ──────────────────────────────────────────────────────────
    // HELPERS
    // ──────────────────────────────────────────────────────────

    /**
     * Sanitize a string value (trim + strip tags).
     * Full XSS escaping happens in the view layer via htmlspecialchars().
     */
    private function sanitize(string $value): string
    {
        return trim(strip_tags($value));
    }
}
