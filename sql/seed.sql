-- Insert demo users with hashed passwords (bcrypt)
-- Password for all users = "password123"

INSERT INTO users (name, email, password, role, created_at, updated_at) VALUES
('Admin User', 'admin@example.com', '$2y$10$EIXu7ZzDvh7a9l8f4LxG2uTge1xi0J9F7fqGLtH/eOS1v7X/u2BVa', 'admin', NOW(), NOW()),
('Editor User', 'editor1@example.com', '$2y$10$EIXu7ZzDvh7a9l8f4LxG2uTge1xi0J9F7fqGLtH/eOS1v7X/u2BVa', 'editor', NOW(), NOW()),
('Viewer User', 'viewer1@example.com', '$2y$10$EIXu7ZzDvh7a9l8f4LxG2uTge1xi0J9F7fqGLtH/eOS1v7X/u2BVa', 'viewer', NOW(), NOW());

-- Insert demo posts
INSERT INTO posts (title, content, author_id, created_at, updated_at) VALUES
('Welcome Post', 'This is the first post by Admin.', 1, NOW(), NOW()),
('Editor Tips', 'Editor writes about creating posts.', 2, NOW(), NOW());
