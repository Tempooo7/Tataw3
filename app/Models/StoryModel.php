<?php

namespace App\Models;

use CodeIgniter\Model;

class StoryModel extends Model
{
    protected $table            = 'stories';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'title', 'slug', 'excerpt', 'content', 'image', 
        'category', 'published_at'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules = [
        'title'    => 'required|min_length[3]|max_length[255]',
        'content'  => 'required|min_length[10]',
        'category' => 'required|max_length[100]',
    ];

    protected $validationMessages = [
        'title' => [
            'required' => 'العنوان مطلوب',
            'min_length' => 'العنوان يجب أن يكون 3 أحرف على الأقل',
            'max_length' => 'العنوان يجب ألا يتجاوز 255 حرف'
        ],
        'content' => [
            'required' => 'المحتوى مطلوب',
            'min_length' => 'المحتوى يجب أن يكون 10 أحرف على الأقل'
        ],
        'category' => [
            'required' => 'التصنيف مطلوب',
            'max_length' => 'التصنيف يجب ألا يتجاوز 100 حرف'
        ]
    ];

    /**
     * Get only published stories
     */
    public function getPublished()
    {
        return $this->where('published_at IS NOT NULL')
                    ->where('published_at <=', date('Y-m-d H:i:s'))
                    ->orderBy('published_at', 'DESC')
                    ->findAll();
    }

    /**
     * Generate unique slug from title
     */
    public function generateSlug($title, $id = null)
    {
        helper('text');
        $slug = url_title($title, '-', true);
        
        // Check if slug exists
        $builder = $this->builder();
        $builder->where('slug', $slug);
        if ($id) {
            $builder->where('id !=', $id);
        }
        
        $count = $builder->countAllResults();
        
        if ($count > 0) {
            $slug .= '-' . time();
        }
        
        return $slug;
    }
}
