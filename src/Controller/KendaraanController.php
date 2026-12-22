<?php
namespace App\Controller;

use App\Entity\Kendaraan;

class KendaraanController extends BaseController
{
    public function index(): void
    {
        $this->auth();
        $data = array_map(fn($k) => $k->toArray(), $this->em->getRepository(Kendaraan::class)->findAll());
        $this->ok($data);
    }

    public function show(int $id): void
    {
        $this->auth();
        $k = $this->em->find(Kendaraan::class, $id) ?? $this->fail('Tidak ditemukan', 404);
        $this->ok($k->toArray());
    }

    public function store(): void
    {
        $this->adminOnly();
        $b = $this->body();

        // Support single object atau array
        $items = isset($b[0]) ? $b : [$b];

        $result = [];
        foreach ($items as $item) {
            $k = new Kendaraan();
            $k->setNama($item['nama_kendaraan']);
            $k->setMerk($item['merk']);
            $k->setJenis($item['jenis']);
            $k->setHargaSewa((string) $item['harga_sewa']);
            $k->setStatus('tersedia');
            $this->em->persist($k);
            $result[] = $k;
        }

        $this->em->flush();
        // toArray setelah flush, supaya id sudah terisi
        $this->ok(array_map(fn($k) => $k->toArray(), $result), count($result) . ' kendaraan ditambahkan', 201);
    }

    public function update(int $id): void
    {
        $this->adminOnly();
        $k = $this->em->find(Kendaraan::class, $id) ?? $this->fail('Tidak ditemukan', 404);
        $b = $this->body();

        if (isset($b['nama_kendaraan'])) $k->setNama($b['nama_kendaraan']);
        if (isset($b['merk']))           $k->setMerk($b['merk']);
        if (isset($b['jenis']))          $k->setJenis($b['jenis']);
        if (isset($b['harga_sewa']))     $k->setHargaSewa((string) $b['harga_sewa']);
        if (isset($b['status']))         $k->setStatus($b['status']);

        $this->em->flush();
        $this->ok($k->toArray(), 'Kendaraan diupdate');
    }

    public function delete(int $id): void
    {
        $this->adminOnly();
        $k = $this->em->find(Kendaraan::class, $id) ?? $this->fail('Tidak ditemukan', 404);
        if ($k->getStatus() === 'disewa') $this->fail('Kendaraan sedang disewa', 409);

        $this->em->remove($k);
        $this->em->flush();
        $this->ok(null, 'Kendaraan dihapus');
    }
}
