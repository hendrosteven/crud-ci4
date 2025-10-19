<?php
namespace App\Modules\Post\Controllers;

use App\Controllers\BaseController;
use App\Modules\Post\Factories\PostFactory;
use App\Modules\Post\Models\PostModel;
use CodeIgniter\Events\Events;

class Post extends BaseController
{
    public function index()
    {
        $postModel     = new PostModel();
        $data['posts'] = $postModel->findAll();
        return view('App\Modules\Post\Views\index', $data);
    }

    public function create()
    {
        if (! session()->get('user')) {
            return redirect()->to('/login');
        }

        return view('App\Modules\Post\Views\create');
    }

    public function store()
    {
        if (! session()->get('user')) {
            return redirect()->to('/login');
        }

        // $postModel = new PostModel();
        // $postModel->save([
        //     'title'   => $this->request->getPost('title'),
        //     'content' => $this->request->getPost('content'),
        //     'user_id' => session()->get('user')['id'],
        // ]);

        PostFactory::create(
            $this->request->getPost(),
            session()->get('user')['id']
        );

        // Trigger the postCreated event
        Events::trigger('postCreated', [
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

        $postModel = new PostModel();
        $post      = $postModel->find($id);

        // echo $post->title;
        // echo $post->getSummary();
        // echo $post->created_at->format('Y-m-d H:i:s');

        $data['post'] = $post;
        return view('App\Modules\Post\Views\edit', $data);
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
