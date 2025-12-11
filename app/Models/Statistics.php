<?php

namespace App\Models;

use PDO;

class Statistics extends Model {
    protected $table = 'statistics';
    
    public function getByProgram($program) {
        return $this->where(['program' => $program]);
    }
    
    public function getByTahun($tahun) {
        return $this->where(['tahun' => $tahun]);
    }
    
    public function getLatest($limit = 5) {
        $sql = "SELECT * FROM {$this->table} 
                ORDER BY tahun DESC, created_at DESC 
                LIMIT :limit";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getOverallStats() {
        $sql = "SELECT 
                    program,
                    SUM(total_peserta) as total_peserta,
                    SUM(total_lulus) as total_lulus,
                    ROUND(AVG(persentase_lulus), 2) as avg_persentase_lulus,
                    ROUND(AVG(rata_rata_nilai), 2) as avg_nilai
                FROM {$this->table}
                GROUP BY program";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function updateStats($program, $tahun) {
        // Auto-calculate statistics from alumni data
        $sql = "SELECT 
                    COUNT(*) as total_lulus,
                    AVG(nilai_akhir) as rata_rata_nilai
                FROM alumni
                WHERE program = :program AND tahun_lulus = :tahun";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['program' => $program, 'tahun' => $tahun]);
        $data = $stmt->fetch();
        
        // Update or insert statistics
        $existing = $this->where(['program' => $program, 'tahun' => $tahun], 1);
        
        if ($existing) {
            return $this->update($existing['id'], [
                'total_lulus' => $data['total_lulus'],
                'rata_rata_nilai' => $data['rata_rata_nilai']
            ]);
        }
        
        return $this->create([
            'program' => $program,
            'tahun' => $tahun,
            'total_lulus' => $data['total_lulus'],
            'rata_rata_nilai' => $data['rata_rata_nilai'],
            'total_peserta' => $data['total_lulus'],
            'persentase_lulus' => 100
        ]);
    }
}
