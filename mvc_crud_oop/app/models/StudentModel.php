<?php
class StudentModel {
    private $db;
    private $table = 'students';
    public function __construct(DbHelper $dbHelper) { $this->db = $dbHelper; }
    public function all() { return $this->db->fetchAll("SELECT * FROM {$this->table} ORDER BY id DESC"); }
    public function find($id) { return $this->db->fetch("SELECT * FROM {$this->table} WHERE id=?", [$id]); }
    public function create($data) { return $this->db->insert($this->table, $data); }
    public function update($id,$data){ return $this->db->update($this->table,$data,['id'=>$id]); }
    public function delete($id){ return $this->db->delete($this->table,['id'=>$id]); }
    public function paginate($search='',$page=1,$perPage=10,$sort=null,$dir='ASC'){
        return $this->db->paginate($this->table,['student_id','fullname','course_code'],$search,$page,$perPage,$sort,$dir);
    }
}
?>
