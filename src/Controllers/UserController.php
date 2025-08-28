<?php
// src/Controllers/UserController.php
require_once __DIR__ . '/../Models/UserModel.php';
require_once __DIR__ . '/../Database/JWT.php';
require_once __DIR__ . '/../Database/ActionLogger.php';
require_once __DIR__ . '/../../config/config.php';

class UserController {
    private UserModel $users;
    public function __construct() { $this->users = new UserModel(); }

    private function json($data, int $status = 200): void {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public function register(array $data): void {
        if (!isset($data['name'],$data['email'],$data['password'])) {
            $this->json(['status'=>'error','message'=>'name, email, password required'], 400); return;
        }
        if ($this->users->findByEmail($data['email'])) {
            $this->json(['status'=>'error','message'=>'Email already exists'], 400); return;
        }
        $hash = password_hash($data['password'], PASSWORD_DEFAULT);
        $role = $data['role'] ?? 'viewer';
        $id = $this->users->create($data['name'],$data['email'],$hash,$role);
        ActionLogger::log($id, 'user.register', $id, json_encode(['email'=>$data['email'],'role'=>$role]));
        $user = $this->users->findById($id);
        $this->json(['status'=>'success','data'=>$user],201);
    }

    public function login(array $data): void {
        if (!isset($data['email'],$data['password'])) {
            $this->json(['status'=>'error','message'=>'email,password required'],400); return;
        }
        $user = $this->users->findByEmail($data['email']);
        if (!$user || !password_verify($data['password'], $user['password'])) {
            $this->json(['status'=>'error','message'=>'Invalid credentials'],401); return;
        }
        $payload = [
            'sub' => (int)$user['id'],
            'role' => $user['role'],
            'iat' => time(),
            'exp' => time() + JWT_EXP_SECONDS
        ];
        $token = JWT::encode($payload);
        ActionLogger::log($user['id'], 'user.login', null, json_encode(['ip'=>$_SERVER['REMOTE_ADDR'] ?? 'cli']));
        $this->json(['status'=>'success','token'=>$token]);
    }

    public function all(array $user): void {
        $list = $this->users->allWithCounts();
        $this->json(['status'=>'success','data'=>$list]);
    }

    public function deleteUser(int $id, array $user): void {
        // prevent self-delete by admin accidentally
        if ($user['sub'] === $id) { $this->json(['status'=>'error','message'=>'Cannot delete yourself'],400); return; }
        $ok = $this->users->delete($id);
        if (!$ok) { $this->json(['status'=>'error','message'=>'User not found'],404); return; }
        ActionLogger::log($user['sub'],'user.delete',$id,null);
        $this->json(['status'=>'success','message'=>'User deleted']);
    }

    public function adminDashboard(array $user): void {
        // Return action logs and user counts (admin only)
        $db = (new UserModel())->db ?? null;
        $conn = DB::conn();
        $res1 = $conn->query('SELECT u.id,u.name,u.email,u.role, COUNT(p.id) as posts_count FROM users u LEFT JOIN posts p ON p.author_id = u.id AND p.deleted_at IS NULL GROUP BY u.id');
        $users = $res1->fetch_all(MYSQLI_ASSOC);
        $res2 = $conn->query('SELECT id,user_id,action,target_id,details,created_at FROM action_logs ORDER BY created_at DESC LIMIT 100');
        $logs = $res2->fetch_all(MYSQLI_ASSOC);
        $this->json(['status'=>'success','data'=>['users'=>$users,'logs'=>$logs]]);
    }
}
