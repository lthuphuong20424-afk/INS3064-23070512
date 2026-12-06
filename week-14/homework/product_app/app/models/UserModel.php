<?php
// Le Thu Phuong | 23070512 | Homework 14 | 2026-12-06
namespace App\Models;
final class UserModel extends Model
{
    private function one(string $sql, array $params): ?array
    {
        $stmt = $this->db->prepare($sql); $stmt->execute($params);
        return $stmt->fetch() ?: null;
    }
    public function find(int $id): ?array { return $this->one('SELECT id, username, email, created_at FROM users WHERE id = ?', [$id]); }
    public function findByUsername(string $username): ?array { return $this->one('SELECT id, username, email, password, created_at FROM users WHERE username = ?', [$username]); }
    public function findByEmail(string $email): ?array { return $this->one('SELECT id, username, email, password, created_at FROM users WHERE email = ?', [$email]); }
    public function credentials(int $id): ?array { return $this->one('SELECT id, username, email, password, created_at FROM users WHERE id = ?', [$id]); }
    public function create(string $username, string $email, string $hash): void
    {
        $this->db->prepare('INSERT INTO users (username,email,password) VALUES (?,?,?)')->execute([$username,$email,$hash]);
    }
    public function updateEmail(int $id, string $email): void { $this->db->prepare('UPDATE users SET email = ? WHERE id = ?')->execute([$email,$id]); }
    public function updatePassword(int $id, string $hash): void
    {
        $this->db->prepare('UPDATE users SET password = ?, remember_token = NULL, remember_expires_at = NULL WHERE id = ?')->execute([$hash,$id]);
    }
    public function setRememberToken(int $id, ?string $hash, ?string $expires): void
    {
        $this->db->prepare('UPDATE users SET remember_token = ?, remember_expires_at = ? WHERE id = ?')->execute([$hash,$expires,$id]);
    }
    public function findByRememberToken(string $hash): ?array
    {
        return $this->one('SELECT id, username, email, created_at, remember_token, remember_expires_at FROM users WHERE remember_token = ? AND remember_expires_at > UTC_TIMESTAMP()', [$hash]);
    }
    public function rotateRememberToken(int $id, string $old, string $new, string $expires): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET remember_token = ?, remember_expires_at = ? WHERE id = ? AND remember_token = ? AND remember_expires_at > UTC_TIMESTAMP()');
        $stmt->execute([$new,$expires,$id,$old]); return $stmt->rowCount() === 1;
    }
}
