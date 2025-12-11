<?php

namespace App\Controllers;

use App\Models\Statistics;
use Exception;

class StatisticsController {
    private $model;
    
    public function __construct() {
        $this->model = new Statistics();
    }
    
    public function index() {
        $program = $_GET['program'] ?? null;
        $tahun = $_GET['tahun'] ?? null;
        
        if ($program) {
            $data = $this->model->getByProgram($program);
        } elseif ($tahun) {
            $data = $this->model->getByTahun($tahun);
        } else {
            $data = $this->model->all();
        }
        
        $overall = $this->model->getOverallStats();
        
        echo json_encode([
            'success' => true,
            'data' => $data,
            'overall' => $overall
        ]);
    }
    
    public function show($id) {
        $data = $this->model->find($id);
        
        if ($data) {
            echo json_encode([
                'success' => true,
                'data' => $data
            ]);
        } else {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Statistics not found'
            ]);
        }
    }
    
    public function store() {
        $input = json_decode(file_get_contents('php://input'), true);
        
        // Validate required fields
        $required = ['program', 'tahun', 'total_peserta', 'total_lulus'];
        foreach ($required as $field) {
            if (!isset($input[$field])) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => "Field $field is required"
                ]);
                return;
            }
        }
        
        // Calculate percentage
        if (!isset($input['persentase_lulus'])) {
            $input['persentase_lulus'] = ($input['total_lulus'] / $input['total_peserta']) * 100;
        }
        
        try {
            $id = $this->model->create($input);
            
            echo json_encode([
                'success' => true,
                'message' => 'Statistics created successfully',
                'id' => $id
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Failed to create statistics',
                'error' => $e->getMessage()
            ]);
        }
    }
    
    public function update($id) {
        $input = json_decode(file_get_contents('php://input'), true);
        
        try {
            $result = $this->model->update($id, $input);
            
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Statistics updated successfully'
                ]);
            } else {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Statistics not found'
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Failed to update statistics',
                'error' => $e->getMessage()
            ]);
        }
    }
    
    public function destroy($id) {
        try {
            $result = $this->model->delete($id);
            
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Statistics deleted successfully'
                ]);
            } else {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Statistics not found'
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Failed to delete statistics',
                'error' => $e->getMessage()
            ]);
        }
    }
}
