<?php

namespace App\Models;

use PDO;

class Testimonial extends Model {
    protected $table = 'testimonials';
    
    public function getApproved($limit = null) {
        return $this->where(['is_approved' => 1], $limit);
    }
    
    public function getFeatured($limit = null) {
        return $this->where(['is_featured' => 1, 'is_approved' => 1], $limit);
    }
    
    public function getWithAlumni($limit = null, $offset = 0) {
        $sql = "SELECT t.*, a.nama, a.foto_profil, a.program, a.tahun_lulus, a.tempat_kerja
                FROM {$this->table} t
                INNER JOIN alumni a ON t.alumni_id = a.id
                WHERE t.is_approved = 1
                ORDER BY t.created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT :limit OFFSET :offset";
        }
        
        $stmt = $this->db->prepare($sql);
        if ($limit) {
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getByRating($rating, $limit = null) {
        return $this->where(['rating' => $rating, 'is_approved' => 1], $limit);
    }
    
    public function getAverageRating() {
        $sql = "SELECT AVG(rating) as avg_rating FROM {$this->table} WHERE is_approved = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch();
        return round($result['avg_rating'], 2);
    }
}
