<?php
// src/Controllers/PostController.php
require_once __DIR__ . '/../Models/PostModel.php';
require_once __DIR__ . '/../Database/ActionLogger.php';

class PostController {
    private PostModel $posts;
    public function __construct() { $this->posts = new PostModel(); }

    private function json($data, int $status = 200): void {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public function publicIndex(): void {
        $items = $this->posts->findAllPublic();
        $this->json(['status'=>'success','data'=>$items]);
    }

    public function store(array $data, array $user): void {
        $data['author_id'] = $user['sub'];
        $id = $this->posts->create($data);
        ActionLogger::log($user['sub'],'post.create',$id,json_encode(['title'=>$data['title']]));
        $created = $this->posts->findById($id);
        $this->json(['status'=>'success','message'=>'Post created','data'=>$created],201);
    }

    public function update(int $id, array $data, array $user): void {
        $post = $this->posts->findById($id);
        if (!$post) { $this->json(['status'=>'error','message'=>'Post not found'],404); return; }

        if ($user['role'] !== 'admin' && $post['author_id'] != $user['sub']) {
            $this->json(['status'=>'error','message'=>'Forbidden'],403); return;
        }

        $this->posts->update($id,$data);
        ActionLogger::log($user['sub'],'post.update',$id,json_encode(['title'=>$data['title']]));
        $updated = $this->posts->findById($id);
        $this->json(['status'=>'success','message'=>'Post updated','data'=>$updated]);
    }

    public function destroy(int $id, array $user): void {
        $post = $this->posts->findById($id);
        if (!$post) { $this->json(['status'=>'error','message'=>'Post not found'],404); return; }

        if ($user['role'] !== 'admin' && $post['author_id'] != $user['sub']) {
            $this->json(['status'=>'error','message'=>'Forbidden'],403); return;
        }

        $this->posts->softDelete($id);
        ActionLogger::log($user['sub'],'post.delete',$id,null);
        $this->json(['status'=>'success','message'=>'Post deleted (soft)']);
    }
}
