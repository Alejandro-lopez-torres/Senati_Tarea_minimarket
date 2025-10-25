<?php
class AdminController extends Controller {
    public function dashboard(){
        $this->requireRole(['admin','cashier']);
        $db = Database::getInstance();
        $stats = [
            'products'=>$db->query('SELECT COUNT(*) c FROM products')->fetch()['c'],
            'categories'=>$db->query('SELECT COUNT(*) c FROM categories')->fetch()['c'],
            'customers'=>$db->query('SELECT COUNT(*) c FROM customers')->fetch()['c'],
            'sales'=>$db->query('SELECT COUNT(*) c FROM sales')->fetch()['c'],
        ];
        $this->view('admin/dashboard',['stats'=>$stats]);
    }
}
