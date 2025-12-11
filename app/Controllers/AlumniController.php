<?php

namespace App\Controllers;

use App\Models\Alumni;
use Exception;

class AlumniController {
    private $model;
    
    public function __construct() {
        $this->model = new Alumni();
    }
    
    public function index() {
        $limit = $_GET['limit'] ?? 50;
        $offset = $_GET['offset'] ?? 0;
        $program = $_GET['program'] ?? null;
        $tahun = $_GET['tahun'] ?? null;
        $search = $_GET['search'] ?? null;
        
        if ($search) {
            $data = $this->model->search($search, $limit);
        } elseif ($program) {
            $data = $this->model->getByProgram($program, $limit);
        } elseif ($tahun) {
            $data = $this->model->getByTahun($tahun, $limit);
        } else {
            $data = $this->model->all($limit, $offset);
        }
        
        $total = $this->model->count();
        
        echo json_encode([
            'success' => true,
            'data' => $data,
            'total' => $total,
            'limit' => (int)$limit,
            'offset' => (int)$offset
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
                'message' => 'Alumni not found'
            ]);
        }
    }
    
    public function store() {
        $input = json_decode(file_get_contents('php://input'), true);
        
        // Validate required fields
        $required = ['nama', 'email', 'program', 'tahun_lulus'];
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
        
        try {
            $id = $this->model->create($input);
            
            echo json_encode([
                'success' => true,
                'message' => 'Alumni created successfully',
                'id' => $id
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Failed to create alumni',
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
                    'message' => 'Alumni updated successfully'
                ]);
            } else {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Alumni not found'
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Failed to update alumni',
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
                    'message' => 'Alumni deleted successfully'
                ]);
            } else {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Alumni not found'
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Failed to delete alumni',
                'error' => $e->getMessage()
            ]);
        }
    }
}
