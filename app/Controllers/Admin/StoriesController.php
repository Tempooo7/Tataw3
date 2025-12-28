<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\StoryModel;

class StoriesController extends BaseController
{
    protected $storyModel;

    public function __construct()
    {
        $this->storyModel = new StoryModel();
    }

    /**
     * List all stories
     */
    public function index()
    {
        $stories = $this->storyModel->orderBy('created_at', 'DESC')
                                   ->paginate(10);

        return view('admin/stories/index', [
            'stories' => $stories,
            'pager' => $this->storyModel->pager
        ]);
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('admin/stories/form', [
            'story' => null,
            'action' => 'create'
        ]);
    }

    /**
     * Store new story
     */
    public function store()
    {
        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'content' => 'required|min_length[10]',
            'category' => 'required|max_length[100]',
            'image' => 'if_exist|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png]|max_size[image,10240]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Generate slug
        $slug = $this->storyModel->generateSlug($this->request->getPost('title'));
        
        // Handle image upload
        $imagePath = null;
        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/stories', $newName);
            $imagePath = 'uploads/stories/' . $newName;
        }

        // Handle publish status
        $publishedAt = null;
        if ($this->request->getPost('publish') === 'now') {
            $publishedAt = date('Y-m-d H:i:s');
        } elseif ($this->request->getPost('published_at')) {
            $publishedAt = $this->request->getPost('published_at');
        }

        $data = [
            'title' => $this->request->getPost('title'),
            'slug' => $slug,
            'excerpt' => $this->request->getPost('excerpt'),
            'content' => $this->request->getPost('content'),
            'category' => $this->request->getPost('category'),
            'image' => $imagePath,
            'published_at' => $publishedAt
        ];

        if ($this->storyModel->save($data)) {
            return redirect()->to('/admin/stories')->with('success', 'تم إنشاء القصة بنجاح!');
        }

        return redirect()->back()->withInput()->with('error', 'حدث خطأ أثناء إنشاء القصة');
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $story = $this->storyModel->find($id);

        if (!$story) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('admin/stories/form', [
            'story' => $story,
            'action' => 'edit'
        ]);
    }

    /**
     * Update story
     */
    public function update($id)
    {
        $story = $this->storyModel->find($id);

        if (!$story) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'content' => 'required|min_length[10]',
            'category' => 'required|max_length[100]',
            'image' => 'if_exist|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png]|max_size[image,10240]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Update slug if title changed
        $slug = $story['slug'];
        if ($this->request->getPost('title') !== $story['title']) {
            $slug = $this->storyModel->generateSlug($this->request->getPost('title'), $id);
        }

        // Handle image upload
        $imagePath = $story['image'];
        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Delete old image if exists
            if ($story['image'] && file_exists(FCPATH . $story['image'])) {
                unlink(FCPATH . $story['image']);
            }
            
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/stories', $newName);
            $imagePath = 'uploads/stories/' . $newName;
        }

        // Handle publish status
        $publishedAt = $story['published_at'];
        if ($this->request->getPost('publish') === 'now' && !$publishedAt) {
            $publishedAt = date('Y-m-d H:i:s');
        } elseif ($this->request->getPost('publish') === 'unpublish') {
            $publishedAt = null;
        } elseif ($this->request->getPost('published_at')) {
            $publishedAt = $this->request->getPost('published_at');
        }

        $data = [
            'title' => $this->request->getPost('title'),
            'slug' => $slug,
            'excerpt' => $this->request->getPost('excerpt'),
            'content' => $this->request->getPost('content'),
            'category' => $this->request->getPost('category'),
            'image' => $imagePath,
            'published_at' => $publishedAt
        ];

        if ($this->storyModel->update($id, $data)) {
            return redirect()->to('/admin/stories')->with('success', 'تم تحديث القصة بنجاح!');
        }

        return redirect()->back()->withInput()->with('error', 'حدث خطأ أثناء تحديث القصة');
    }

    /**
     * Delete story (soft delete)
     */
    public function delete($id)
    {
        $story = $this->storyModel->find($id);

        if (!$story) {
            return redirect()->to('/admin/stories')->with('error', 'القصة غير موجودة');
        }

        if ($this->storyModel->delete($id)) {
            return redirect()->to('/admin/stories')->with('success', 'تم حذف القصة بنجاح!');
        }

        return redirect()->to('/admin/stories')->with('error', 'حدث خطأ أثناء حذف القصة');
    }

    /**
     * Publish/unpublish story
     */
    public function togglePublish($id)
    {
        $story = $this->storyModel->find($id);

        if (!$story) {
            return redirect()->to('/admin/stories')->with('error', 'القصة غير موجودة');
        }

        $publishedAt = $story['published_at'] ? null : date('Y-m-d H:i:s');

        if ($this->storyModel->update($id, ['published_at' => $publishedAt])) {
            $message = $publishedAt ? 'تم نشر القصة بنجاح!' : 'تم إلغاء نشر القصة بنجاح!';
            return redirect()->to('/admin/stories')->with('success', $message);
        }

        return redirect()->to('/admin/stories')->with('error', 'حدث خطأ');
    }
}
