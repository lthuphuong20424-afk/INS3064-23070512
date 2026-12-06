<?php
// Le Thu Phuong | 23070512 | Homework 15 | 2026-12-06
namespace App\Models;
use PDO;
final class ProductModel extends Model {
    private function filters(string $search, ?int $category): array {
        return ['search_empty'=>$search===''?1:0, 'search'=>'%'.$search.'%', 'all_categories'=>$category===null?1:0, 'category'=>$category];
    }
    public function count(string $search='',?int $category=null): int {
        $s=$this->db->prepare('SELECT COUNT(*) FROM products p WHERE (:search_empty = 1 OR p.name LIKE :search) AND (:all_categories = 1 OR p.category_id = :category)');
        $s->execute($this->filters($search,$category)); return (int)$s->fetchColumn();
    }
    public function page(string $search,?int $category,int $limit,int $offset): array {
        $s=$this->db->prepare('SELECT p.id,p.name,p.description,p.price,p.category_id,p.image,p.created_at,p.updated_at,c.name AS category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE (:search_empty = 1 OR p.name LIKE :search) AND (:all_categories = 1 OR p.category_id = :category) ORDER BY p.id DESC LIMIT :lim OFFSET :off');
        foreach($this->filters($search,$category) as $key=>$value) $s->bindValue(':'.$key,$value,$value===null?PDO::PARAM_NULL:(is_int($value)?PDO::PARAM_INT:PDO::PARAM_STR));
        $s->bindValue(':lim',$limit,PDO::PARAM_INT); $s->bindValue(':off',$offset,PDO::PARAM_INT); $s->execute(); return $s->fetchAll();
    }
    public function find(int $id): ?array { $s=$this->db->prepare('SELECT p.id,p.name,p.description,p.price,p.category_id,p.image,p.created_at,p.updated_at,c.name AS category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.id=:id'); $s->execute(['id'=>$id]); return $s->fetch() ?: null; }
    public function create(array $d): int { $s=$this->db->prepare('INSERT INTO products(name,description,price,category_id,image) VALUES(:name,:description,:price,:category_id,:image)'); $s->execute($d); return (int)$this->db->lastInsertId(); }
    public function update(int $id,array $d): void { $s=$this->db->prepare('UPDATE products SET name=:name,description=:description,price=:price,category_id=:category_id,image=:image WHERE id=:id'); $s->execute($d+['id'=>$id]); }
    public function delete(int $id): bool { $s=$this->db->prepare('DELETE FROM products WHERE id=:id'); $s->execute(['id'=>$id]); return $s->rowCount()>0; }
}
