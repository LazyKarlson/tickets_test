<?php
namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\Response;
use App\Models\Status;

class StatusController {
    private $statusModel;

    public function __construct(Database $db) {
        $this->statusModel = new Status($db);
    }

    public function index() {
        Auth::requireAuth();
        
        $statuses = $this->statusModel->getAll();
        
        Response::success(['statuses' => $statuses]);
    }

    public function show($id) {
        Auth::requireAuth();
        
        $status = $this->statusModel->getById($id);
        
        if (!$status) {
            Response::notFound('Status not found');
        }
        
        Response::success(['status' => $status]);
    }

    public function create() {
        Auth::requireAdmin();
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data['name'])) {
            Response::error('Status name is required');
        }

        $statusId = $this->statusModel->create($data['name']);
        
        if ($statusId) {
            Response::success(['status_id' => $statusId], 'Status created successfully');
        } else {
            Response::error('Failed to create status');
        }
    }

    public function update($id) {
        Auth::requireAdmin();
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data['name'])) {
            Response::error('Status name is required');
        }

        $result = $this->statusModel->update($id, $data['name']);
        
        if ($result) {
            Response::success([], 'Status updated successfully');
        } else {
            Response::error('Failed to update status');
        }
    }

    public function delete($id) {
        Auth::requireAdmin();
        
        $result = $this->statusModel->delete($id);
        
        if ($result) {
            Response::success([], 'Status deleted successfully');
        } else {
            Response::error('Failed to delete status');
        }
    }
}

