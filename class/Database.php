<?php
require_once __DIR__ . "/../config.php";

class Database
{
    protected $conn;

    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $this->conn->set_charset("utf8mb4");
    }

    // ================= CRUD umum (Praktikum 10) =================
    // $table selalu berasal dari whitelist di kode, bukan dari input pengguna.

    public function columns($table)
    {
        $r = $this->conn->query("SHOW COLUMNS FROM `$table`");
        return $r->fetch_all(MYSQLI_ASSOC);
    }

    public function getAll($table, $order = "1")
    {
        $r = $this->conn->query("SELECT * FROM `$table` ORDER BY $order");
        return $r ? $r->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function findRow($table, $pk, $id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM `$table` WHERE `$pk` = ? LIMIT 1");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function insertRow($table, array $data)
    {
        if (!$data) {
            return $this->conn->query("INSERT INTO `$table` () VALUES ()");
        }
        $cols = implode(",", array_map(fn($c) => "`$c`", array_keys($data)));
        $marks = implode(",", array_fill(0, count($data), "?"));
        $stmt = $this->conn->prepare("INSERT INTO `$table` ($cols) VALUES ($marks)");
        $values = array_values($data);
        $stmt->bind_param(str_repeat("s", count($values)), ...$values);
        return $stmt->execute();
    }

    public function updateRow($table, $pk, $id, array $data)
    {
        if (!$data) {
            return true;
        }
        $set = implode(",", array_map(fn($c) => "`$c` = ?", array_keys($data)));
        $stmt = $this->conn->prepare("UPDATE `$table` SET $set WHERE `$pk` = ?");
        $values = array_values($data);
        $values[] = $id;
        $stmt->bind_param(str_repeat("s", count($values)), ...$values);
        return $stmt->execute();
    }

    public function deleteRow($table, $pk, $id)
    {
        $stmt = $this->conn->prepare("DELETE FROM `$table` WHERE `$pk` = ?");
        $stmt->bind_param("s", $id);
        return $stmt->execute();
    }

    // ================= Autentikasi (Praktikum 11) =================

    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }
}
