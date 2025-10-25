<?php
class Customer {
    private PDO $db;
    public function __construct(){ $this->db = Database::getInstance(); }
    public function all(){ return $this->db->query('SELECT * FROM customers ORDER BY id DESC')->fetchAll(); }
    public function find($id){
        $st = $this->db->prepare('SELECT * FROM customers WHERE id=?'); $st->execute([$id]); return $st->fetch();
    }
    public function create($data){
        $st = $this->db->prepare('INSERT INTO customers (name, phone, email, address) VALUES (?,?,?,?)');
        $st->execute([$data['name'],$data['phone'],$data['email'],$data['address']]); return $this->db->lastInsertId();
    }
    public function update($id,$data){
        $st = $this->db->prepare('UPDATE customers SET name=?, phone=?, email=?, address=? WHERE id=?');
        return $st->execute([$data['name'],$data['phone'],$data['email'],$data['address'],$id]);
    }
    public function delete($id){
        $st = $this->db->prepare('DELETE FROM customers WHERE id=?');
        return $st->execute([$id]);
    }
}
