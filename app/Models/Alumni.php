<?php

namespace App\Models;

use PDO;

class Alumni extends Model {
    protected $table = 'alumni';
    
    public function getByProgram($program, $limit = null) {
        return $this->where(['program' => $program], $limit);
    }
    
    public function getByTahun($tahun, $limit = null) {
        return $this->where(['tahun_lulus' => $tahun], $limit);
    }
    
    public function getActive($limit = null) {
        return $this->where(['status' => 'aktif'], $limit);
    }
    
    public function getWithTestimonials($alumniId) {
        $sql = "SELECT a.*, t.testimoni, t.rating, t.created_at as testimoni_date
                FROM alumni a
                LEFT JOIN testimonials t ON a.id = t.alumni_id
                WHERE a.id = :id AND t.is_approved = 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $alumniId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function search($keyword, $limit = 20) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE nama LIKE :keyword 
                OR tempat_kerja LIKE :keyword 
                OR kota LIKE :keyword 
                LIMIT :limit";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':keyword', "%$keyword%");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getStatsByProgram() {
        $sql = "SELECT program, COUNT(*) as total, 
                AVG(nilai_akhir) as avg_nilai,
                tahun_lulus
                FROM {$this->table}
                GROUP BY program, tahun_lulus
                ORDER BY tahun_lulus DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
