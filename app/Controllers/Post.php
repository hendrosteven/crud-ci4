<?php
namespace App\Controllers;

use App\Models\PostModel;

class Post extends BaseController
{
    public function index()
    {
        $postModel     = new PostModel();
        $data['posts'] = $postModel->findAll();
        return view('posts/index', $data);
    }

    public function create()
    {
        if (! session()->get('user')) {
            return redirect()->to('/login');
        }

        return view('posts/create');
    }

    public function store()
    {
        if (! session()->get('user')) {
            return redirect()->to('/login');
        }

        $postModel = new PostModel();
        $postModel->save([
            'title'   => $this->request->getPost('title'),
            'content' => $this->request->getPost('content'),
            'user_id' => session()->get('user')['id'],
        ]);

        return redirect()->to('/posts');
    }

    public function edit($id)
    {
        if (! session()->get('user')) {
            return redirect()->to('/login');
        }

        $postModel    = new PostModel();
        $data['post'] = $postModel->find($id);
        return view('posts/edit', $data);
    }

    public function update($id)
    {
        if (! session()->get('user')) {
            return redirect()->to('/login');
        }

        $postModel = new PostModel();
        $postModel->update($id, [
            'title'   => $this->request->getPost('title'),
            'content' => $this->request->getPost('content'),
        ]);
        return redirect()->to('/posts');
    }

    public function delete($id)
    {
        if (! session()->get('user')) {
            return redirect()->to('/login');
        }

        $postModel = new PostModel();
        $postModel->delete($id);
        return redirect()->to('/posts');
    }
}
