<?php

namespace App\Controllers;

use App\Models\StoryModel;

class Stories extends BaseController
{
    protected $storyModel;

    public function __construct()
    {
        $this->storyModel = new StoryModel();
    }

    public function index()
    {
        // Get only published stories
        $stories = $this->storyModel->where('published_at IS NOT NULL')
                                   ->where('published_at <=', date('Y-m-d H:i:s'))
                                   ->orderBy('published_at', 'DESC')
                                   ->findAll();

        return view('stories', ['stories' => $stories]);
    }

    public function show($id = null)
    {
        $story = $this->storyModel->find($id);

        if (!$story) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Check if story is published
        if (empty($story['published_at']) || strtotime($story['published_at']) > time()) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('story_details', ['story' => $story]);
    }
}

