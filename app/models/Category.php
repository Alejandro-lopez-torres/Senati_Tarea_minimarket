<?php
class Category {
    private PDO $db;
    public function __construct(){ $this->db = Database::getInstance(); }
    public function all(){ return $this->db->query('SELECT * FROM categories ORDER BY id DESC')->fetchAll(); }
    public function find($id){
        $st = $this->db->prepare('SELECT * FROM categories WHERE id=?'); $st->execute([$id]); return $st->fetch();
    }
    public function create($data){
        $st = $this->db->prepare('INSERT INTO categories (name, description) VALUES (?,?)');
        $st->execute([$data['name'],$data['description']]); return $this->db->lastInsertId();
    }
    public function update($id,$data){
        $st = $this->db->prepare('UPDATE categories SET name=?, description=? WHERE id=?');
        return $st->execute([$data['name'],$data['description'],$id]);
    }
    public function delete($id){
        $st = $this->db->prepare('DELETE FROM categories WHERE id=?');
        return $st->execute([$id]);
    }
}
