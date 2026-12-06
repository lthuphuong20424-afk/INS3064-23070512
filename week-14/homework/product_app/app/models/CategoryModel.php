<?php
// Le Thu Phuong | 23070512 | Homework 14 | 2026-12-06
namespace App\Models;
final class CategoryModel extends Model {
    public function all(): array { $s=$this->db->prepare('SELECT c.id,c.name,c.description,c.created_at,COUNT(p.id) AS product_count FROM categories c LEFT JOIN products p ON p.category_id=c.id GROUP BY c.id,c.name,c.description,c.created_at ORDER BY c.name,c.id'); $s->execute(); return $s->fetchAll(); }
    public function find(int $id): ?array { $s=$this->db->prepare('SELECT id,name,description,created_at FROM categories WHERE id=:id'); $s->execute(['id'=>$id]); return $s->fetch() ?: null; }
    public function create(array $d): void { $s=$this->db->prepare('INSERT INTO categories(name,description) VALUES(:name,:description)'); $s->execute($d); }
    public function update(int $id,array $d): void { $s=$this->db->prepare('UPDATE categories SET name=:name,description=:description WHERE id=:id'); $s->execute($d+['id'=>$id]); }
    public function delete(int $id): bool { $s=$this->db->prepare('DELETE FROM categories WHERE id=:id'); $s->execute(['id'=>$id]); return $s->rowCount()>0; }
}
