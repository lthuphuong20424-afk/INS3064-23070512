<?php
// Le Thu Phuong | 23070512 | Homework 12 | 2026-12-06
namespace App\Models;
use PDO;
final class ProductModel extends Model {
    private function filters(string $search,?int $category): array {
        $where=[]; $params=[];
        if ($search!=='') { $where[]='p.name LIKE :search'; $params['search']='%'.$search.'%'; }
        if ($category!==null) { $where[]='p.category_id=:category'; $params['category']=$category; }
        return [$where?' WHERE '.implode(' AND ',$where):'', $params];
    }
    public function count(string $search='',?int $category=null): int { [$where,$params]=$this->filters($search,$category); $s=$this->db->prepare('SELECT COUNT(*) FROM products p'.$where); $s->execute($params); return (int)$s->fetchColumn(); }
    public function page(string $search,?int $category,int $limit,int $offset): array {
        [$where,$params]=$this->filters($search,$category);
        $s=$this->db->prepare('SELECT p.id,p.name,p.description,p.price,p.category_id,p.image,p.created_at,p.updated_at,c.name AS category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id'.$where.' ORDER BY p.id DESC LIMIT :lim OFFSET :off');
        foreach($params as $key=>$value) $s->bindValue(':'.$key,$value,is_int($value)?PDO::PARAM_INT:PDO::PARAM_STR);
        $s->bindValue(':lim',$limit,PDO::PARAM_INT); $s->bindValue(':off',$offset,PDO::PARAM_INT); $s->execute(); return $s->fetchAll();
    }
    public function find(int $id): ?array { $s=$this->db->prepare('SELECT p.id,p.name,p.description,p.price,p.category_id,p.image,p.created_at,p.updated_at,c.name AS category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.id=:id'); $s->execute(['id'=>$id]); return $s->fetch() ?: null; }
    public function create(array $d): void { $s=$this->db->prepare('INSERT INTO products(name,description,price,category_id,image) VALUES(:name,:description,:price,:category_id,:image)'); $s->execute($d); }
    public function update(int $id,array $d): void { $s=$this->db->prepare('UPDATE products SET name=:name,description=:description,price=:price,category_id=:category_id,image=:image WHERE id=:id'); $s->execute($d+['id'=>$id]); }
    public function delete(int $id): bool { $s=$this->db->prepare('DELETE FROM products WHERE id=:id'); $s->execute(['id'=>$id]); return $s->rowCount()>0; }
}
