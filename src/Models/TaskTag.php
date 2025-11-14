<?php
namespace App\Models;

use App\Controllers\Database;

class TaskTag {
    private $db;

    public function __construct(Database $db) {
        $this->db = $db;
    }

    public function addTagToTask($taskId, $tagId) {
        $sql = "INSERT INTO task_tags (task_id, tag_id) VALUES (?, ?) 
                ON DUPLICATE KEY UPDATE task_id = task_id";
        return $this->db->execute($sql, [$taskId, $tagId]);
    }

    public function removeTagFromTask($taskId, $tagId) {
        $sql = "DELETE FROM task_tags WHERE task_id = ? AND tag_id = ?";
        return $this->db->execute($sql, [$taskId, $tagId]);
    }

    public function removeAllTagsFromTask($taskId) {
        $sql = "DELETE FROM task_tags WHERE task_id = ?";
        return $this->db->execute($sql, [$taskId]);
    }

    public function setTaskTags($taskId, $tagIds) {
        // Удаляем все существующие теги
        $this->removeAllTagsFromTask($taskId);
        
        // Добавляем новые теги
        if (!empty($tagIds)) {
            foreach ($tagIds as $tagId) {
                $this->addTagToTask($taskId, $tagId);
            }
        }
        return true;
    }
}

