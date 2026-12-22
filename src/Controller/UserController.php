<?php
namespace App\Controller;

use App\Entity\User;
use Firebase\JWT\JWT;

class UserController extends BaseController
{
    public function register(): void
    {
        $b = $this->body();
        $repo = $this->em->getRepository(User::class);
        if ($repo->findOneBy(['email' => $b['email']])) $this->fail('Email sudah ada', 409);

        $u = new User();
        $u->setNama($b['nama']);
        $u->setEmail($b['email']);
        $u->setPassword(password_hash($b['password'], PASSWORD_BCRYPT));
        $u->setRole('staff'); // role hanya boleh diubah admin lewat PUT /api/users/{id}

        $this->em->persist($u);
        $this->em->flush();
        $this->ok($u->toArray(), 'Register berhasil', 201);
    }

    public function login(): void
    {
        $b = $this->body();
        $u = $this->em->getRepository(User::class)->findOneBy(['email' => $b['email']]);
        if (!$u || !password_verify($b['password'], $u->getPassword())) $this->fail('Email/password salah', 401);

        $token = JWT::encode([
            'id'    => $u->getId(),
            'email' => $u->getEmail(),
            'role'  => $u->getRole(),
            'exp'   => time() + JWT_EXPIRE,
        ], JWT_SECRET, 'HS256');

        $this->ok(['token' => $token, 'user' => $u->toArray()], 'Login berhasil');
    }

    public function index(): void
    {
        $this->adminOnly();
        $users = array_map(fn($u) => $u->toArray(), $this->em->getRepository(User::class)->findAll());
        $this->ok($users);
    }

    public function show(int $id): void
    {
        $this->adminOnly();
        $u = $this->em->find(User::class, $id) ?? $this->fail('Tidak ditemukan', 404);
        $this->ok($u->toArray());
    }

    public function update(int $id): void
    {
        $this->adminOnly();
        $u = $this->em->find(User::class, $id) ?? $this->fail('Tidak ditemukan', 404);
        $b = $this->body();

        if (isset($b['email'])) {
            $lain = $this->em->getRepository(User::class)->findOneBy(['email' => $b['email']]);
            if ($lain && $lain !== $u) $this->fail('Email sudah ada', 409);
            $u->setEmail($b['email']);
        }
        if (isset($b['nama']))       $u->setNama($b['nama']);
        if (isset($b['role']))       $u->setRole($b['role']);
        if (!empty($b['password']))  $u->setPassword(password_hash($b['password'], PASSWORD_BCRYPT));

        $this->em->flush();
        $this->ok($u->toArray(), 'User diupdate');
    }

    public function delete(int $id): void
    {
        $this->adminOnly();
        $u = $this->em->find(User::class, $id) ?? $this->fail('Tidak ditemukan', 404);
        $this->em->remove($u);
        $this->em->flush();
        $this->ok(null, 'User dihapus');
    }
}
