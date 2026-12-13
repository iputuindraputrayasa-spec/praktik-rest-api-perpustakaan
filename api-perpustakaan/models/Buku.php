<?php

class Buku {

    public function __construct(private PDO $db) {}

    // Menampilkan semua buku
    public function semua(): array {
        return $this->db
                    ->query("SELECT * FROM buku")
                    ->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mencari buku berdasarkan ID
    public function cari(int $id) {
        $st = $this->db->prepare(
            "SELECT * FROM buku WHERE id = ?"
        );

        $st->execute([$id]);

        return $st->fetch(PDO::FETCH_ASSOC);
    }

    // Menambahkan buku
    public function tambah(array $d): int {
        $st = $this->db->prepare(
            "INSERT INTO buku (judul, penulis, tahun)
             VALUES (?, ?, ?)"
        );

        $st->execute([
            $d['judul'],
            $d['penulis'],
            $d['tahun']
        ]);

        return (int) $this->db->lastInsertId();
    }

    // Mengubah data buku
    public function ubah(int $id, array $d): bool {
        $st = $this->db->prepare(
            "UPDATE buku
             SET judul = ?, penulis = ?, tahun = ?
             WHERE id = ?"
        );

        return $st->execute([
            $d['judul'],
            $d['penulis'],
            $d['tahun'],
            $id
        ]);
    }

    // Menghapus buku
    public function hapus(int $id): bool {
        $st = $this->db->prepare(
            "DELETE FROM buku WHERE id = ?"
        );

        return $st->execute([$id]);
    }

}
?>
