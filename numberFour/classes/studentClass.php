<?php
class Student extends Database {

    protected $table = "students";

    public function addStudent($data) {
        return $this->create($this->table, $data);
    }

    public function getStudents($id = null) {
        return $this->read($this->table, $id);
    }

    public function updateStudent($data, $id) {
        return $this->update($this->table, $data, $id);
    }

    public function deleteStudent($id) {
        return $this->delete($this->table, $id);
    }

}
?>