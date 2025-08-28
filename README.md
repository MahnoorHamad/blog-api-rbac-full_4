# PHP Blog API – Role-Based Access Control (RBAC) — Full Package

This package includes a ready-to-run PHP + MySQL Blog API with:
- JWT authentication (custom implementation)
- Role-based access: admin, editor, viewer
- Soft-delete for posts (deleted_at)
- Action logging table and helper
- Admin dashboard endpoint (GET /admin/dashboard)
- Seed script to create demo users with hashed passwords
- Postman collection for quick testing

## Quick Start (Windows / XAMPP)

1. Place project in web root: e.g. `C:\xampp\htdocs\blog-api-rbac-full`

2. Create the database:
   - Import `sql/schema.sql` (via phpMyAdmin or mysql CLI)
   - Optionally import `sql/seed.sql`

3. Create demo users (recommended):
   - Run the PHP seeder from your project folder:
     ```
     php scripts/seed_users.php
     ```
   This creates three users with email/password:
     - admin@example.com / password123  (role: admin)
     - editor1@example.com / password123 (role: editor)
     - viewer1@example.com / password123 (role: viewer)

4. Configure:
   - Edit `config/config.php` and set DB credentials and `JWT_SECRET`

5. Run:
   - Ensure Apache `mod_rewrite` enabled and `AllowOverride All` for your htdocs
   - Visit `http://localhost/blog-api-rbac-full/public`

## Important Endpoints

Public:
- `POST /users/register` — register
- `POST /users/login` — get JWT token
- `GET /posts` — list public posts

Protected (send `Authorization: Bearer <token>`):
- `POST /posts` — create (admin, editor)
- `PUT /posts/{id}` — update (admin any; editor own)
- `DELETE /posts/{id}` — soft-delete (admin any; editor own)
- `GET /users` — list users w/ post counts (admin only)
- `DELETE /users/{id}` — delete user (admin only)
- `GET /admin/dashboard` — admin dashboard with logs & users (admin only)

## Postman
Import `postman/Blog API RBAC Full.postman_collection.json` and set `{{baseUrl}}` to `http://localhost/blog-api-rbac-full/public`

## Notes
- For production, change `JWT_SECRET` in `config/config.php` and set `APP_DEBUG` to false.
- Seeder uses `password_hash()`; do not use plaintext passwords in SQL.
