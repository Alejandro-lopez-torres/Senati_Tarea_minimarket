<?php
class Sale {
    private PDO $db;
    public function __construct(){ $this->db = Database::getInstance(); }
    public function all(){
        return $this->db->query('SELECT s.*, c.name AS customer_name
                                 FROM sales s
                                 JOIN customers c ON c.id=s.customer_id
                                 ORDER BY s.sale_date DESC')->fetchAll();
    }
    public function find($id){
        $st = $this->db->prepare('SELECT * FROM sales WHERE id=?'); $st->execute([$id]); return $st->fetch();
    }
    public function create($data){
        $st = $this->db->prepare('INSERT INTO sales (customer_id, sale_date, total_amount) VALUES (?,?,?)');
        $st->execute([$data['customer_id'],$data['sale_date'],$data['total_amount']]);
        return $this->db->lastInsertId();
    }
    public function update($id,$data){
        $st = $this->db->prepare('UPDATE sales SET customer_id=?, sale_date=?, total_amount=? WHERE id=?');
        return $st->execute([$data['customer_id'],$data['sale_date'],$data['total_amount'],$id]);
    }
    public function delete($id){
        $st = $this->db->prepare('DELETE FROM sales WHERE id=?');
        return $st->execute([$id]);
    }
}
