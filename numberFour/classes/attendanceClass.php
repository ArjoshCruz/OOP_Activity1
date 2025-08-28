<?php
class Attendance extends Database {
    
    protected $table = "attendance";

    public function addAttendance($data) {
        return $this->create($this->table, $data);
    }

    public function getAttendance($id = null) {
        return $this->read($this->table, $id);
    }

    public function updateAttendance($data, $id) {
        return $this->update($this->table, $data, $id);
    }

    public function deleteAttendance($id) {
        return $this->delete($this->table, $id);
    }

}
?>