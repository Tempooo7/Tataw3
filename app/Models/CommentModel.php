<?php

namespace App\Models;

use CodeIgniter\Model;

class CommentModel extends Model
{
    protected $table            = 'comments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['user_id', 'related_id', 'type', 'content', 'rating', 'status'];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'user_id'    => 'required|integer',
        'related_id' => 'required|integer',
        'type'       => 'required|in_list[campaign,volunteer]',
        'content'    => 'required|min_length[3]',
        'rating'     => 'permit_empty|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    /**
     * Get comments for a specific entity with user details
     */
    public function getComments($relatedId, $type)
    {
        return $this->select('comments.*, users.username, users.avatar')
                    ->join('users', 'users.id = comments.user_id')
                    ->where('related_id', $relatedId)
                    ->where('type', $type)
                    ->where('status', 'approved')
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }
}
