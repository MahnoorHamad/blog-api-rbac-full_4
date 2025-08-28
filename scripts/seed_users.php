<?php
// scripts/seed_users.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/Database/DB.php';
require_once __DIR__ . '/../src/Models/UserModel.php';

$u = new UserModel();

$password = 'password123'; // demo password
$hash = password_hash($password, PASSWORD_DEFAULT);

$users = [
    ['Admin User','admin@example.com',$hash,'admin'],
    ['Editor One','editor1@example.com',$hash,'editor'],
    ['Viewer One','viewer1@example.com',$hash,'viewer']
];

foreach ($users as $usr) {
    list($name,$email,$phash,$role) = $usr;
    // check exists
    $exists = $u->findByEmail($email);
    if ($exists) {
        echo "User {$email} already exists\n";
        continue;
    }
    $id = $u->create($name,$email,$phash,$role);
    echo "Created user {$email} with id {$id}\n";
}
echo "Done. Demo password for all users: 'password123'\n";
