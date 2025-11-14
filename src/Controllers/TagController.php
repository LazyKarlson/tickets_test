<?php
namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\Response;
use App\Models\Tag;

class TagController {
    private $tagModel;

    public function __construct(Database $db) {
        $this->tagModel = new Tag($db);
    }

    public function index() {
        Auth::requireAuth();
        
        $tags = $this->tagModel->getAll();
        
        Response::success(['tags' => $tags]);
    }

    public function show($id) {
        Auth::requireAuth();
        
        $tag = $this->tagModel->getById($id);
        
        if (!$tag) {
            Response::notFound('Tag not found');
        }
        
        Response::success(['tag' => $tag]);
    }

    public function create() {
        Auth::requireAdmin();
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data['name'])) {
            Response::error('Tag name is required');
        }

        $tagId = $this->tagModel->create($data['name']);
        
        if ($tagId) {
            Response::success(['tag_id' => $tagId], 'Tag created successfully');
        } else {
            Response::error('Failed to create tag');
        }
    }

    public function update($id) {
        Auth::requireAdmin();
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data['name'])) {
            Response::error('Tag name is required');
        }

        $result = $this->tagModel->update($id, $data['name']);
        
        if ($result) {
            Response::success([], 'Tag updated successfully');
        } else {
            Response::error('Failed to update tag');
        }
    }

    public function delete($id) {
        Auth::requireAdmin();
        
        $result = $this->tagModel->delete($id);
        
        if ($result) {
            Response::success([], 'Tag deleted successfully');
        } else {
            Response::error('Failed to delete tag');
        }
    }
}

