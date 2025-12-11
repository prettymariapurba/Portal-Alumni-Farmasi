<?php

namespace App\Controllers;

use App\Models\Testimonial;
use Exception;

class TestimonialController {
    private $model;
    
    public function __construct() {
        $this->model = new Testimonial();
    }
    
    public function index() {
        $limit = $_GET['limit'] ?? 20;
        $offset = $_GET['offset'] ?? 0;
        $featured = $_GET['featured'] ?? null;
        
        if ($featured) {
            $data = $this->model->getFeatured($limit);
        } else {
            $data = $this->model->getWithAlumni($limit, $offset);
        }
        
        $total = $this->model->count(['is_approved' => 1]);
        $avgRating = $this->model->getAverageRating();
        
        echo json_encode([
            'success' => true,
            'data' => $data,
            'total' => $total,
            'average_rating' => $avgRating,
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
                'message' => 'Testimonial not found'
            ]);
        }
    }
    
    public function store() {
        $input = json_decode(file_get_contents('php://input'), true);
        
        // Validate required fields
        $required = ['alumni_id', 'testimoni', 'rating'];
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
        
        // Validate rating
        if ($input['rating'] < 1 || $input['rating'] > 5) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Rating must be between 1 and 5'
            ]);
            return;
        }
        
        try {
            $id = $this->model->create($input);
            
            echo json_encode([
                'success' => true,
                'message' => 'Testimonial created successfully',
                'id' => $id
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Failed to create testimonial',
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
                    'message' => 'Testimonial updated successfully'
                ]);
            } else {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Testimonial not found'
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Failed to update testimonial',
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
                    'message' => 'Testimonial deleted successfully'
                ]);
            } else {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Testimonial not found'
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Failed to delete testimonial',
                'error' => $e->getMessage()
            ]);
        }
    }
}
