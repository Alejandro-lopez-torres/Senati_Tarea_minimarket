<?php
class Product {
    private PDO $db;
    public function __construct(){ $this->db = Database::getInstance(); }
    public function all(){
        return $this->db->query('SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id=p.category_id ORDER BY p.id DESC')->fetchAll();
    }
    public function find($id){
        $st = $this->db->prepare('SELECT * FROM products WHERE id=?'); $st->execute([$id]); return $st->fetch();
    }
    public function create($data){
        $st = $this->db->prepare('INSERT INTO products (name, description, price, stock, category_id) VALUES (?,?,?,?,?)');
        $st->execute([$data['name'],$data['description'],$data['price'],$data['stock'],$data['category_id']]);
        return $this->db->lastInsertId();
    }
    public function update($id,$data){
        $st = $this->db->prepare('UPDATE products SET name=?, description=?, price=?, stock=?, category_id=? WHERE id=?');
        return $st->execute([$data['name'],$data['description'],$data['price'],$data['stock'],$data['category_id'],$id]);
    }
    public function delete($id){
        $st = $this->db->prepare('DELETE FROM products WHERE id=?');
        return $st->execute([$id]);
    }
    public function byCategory($categoryId){
        $st = $this->db->prepare('SELECT * FROM products WHERE category_id=?'); $st->execute([$categoryId]); return $st->fetchAll();
    }
}
