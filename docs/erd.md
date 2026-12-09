# ERD — SIPANDA

Entity Relationship Diagram for the SIPANDA database.

```mermaid
erDiagram
    PERANGKAT_DAERAH {
        bigint id PK
        string kode UK
        string nama
        enum jenis "dinas, badan, kecamatan"
        timestamp created_at
        timestamp updated_at
    }

    USERS {
        bigint id PK
        bigint perangkat_daerah_id FK "nullable"
        string nama
        string username UK
        string email UK "nullable"
        string password
        enum peran "admin, developer, operator"
        timestamp created_at
        timestamp updated_at
    }

    PERMINTAAN {
        bigint id PK
        string nomor UK
        bigint perangkat_daerah_id FK
        bigint pemohon_id FK
        bigint developer_id FK "nullable"
        string judul
        enum jenis "aplikasi_baru, pengembangan_fitur, perbaikan_bug"
        text deskripsi
        date target_tanggal
        enum prioritas "rendah, sedang, tinggi - nullable"
        enum status "diajukan, diverifikasi, ditolak, disetujui, dikerjakan, selesai"
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at "soft delete"
    }

    RIWAYAT_STATUS {
        bigint id PK
        bigint permintaan_id FK
        bigint user_id FK
        string status_dari "nullable"
        string status_ke
        text catatan "nullable"
        timestamp waktu
    }

    LAMPIRAN {
        bigint id PK
        bigint permintaan_id FK
        string nama_file
        string path
        bigint ukuran
        string tipe
        timestamp created_at
        timestamp updated_at
    }

    PERANGKAT_DAERAH ||--o{ USERS : "memiliki"
    PERANGKAT_DAERAH ||--o{ PERMINTAAN : "mengajukan"
    USERS ||--o{ PERMINTAAN : "pemohon"
    USERS ||--o{ PERMINTAAN : "developer"
    PERMINTAAN ||--o{ RIWAYAT_STATUS : "memiliki"
    PERMINTAAN ||--o{ LAMPIRAN : "memiliki"
    USERS ||--o{ RIWAYAT_STATUS : "mencatat"
```

## Relationship notes

- `users.perangkat_daerah_id` — nullable; set to `NULL` when the department is deleted (`nullOnDelete`).
- `permintaan.perangkat_daerah_id` — required; department deletion is blocked while requests exist (`restrictOnDelete`).
- `permintaan.pemohon_id` — the operator who submitted the request (`restrictOnDelete`).
- `permintaan.developer_id` — assigned developer, nullable until approval (`nullOnDelete`).
- `riwayat_status.permintaan_id` / `lampiran.permintaan_id` — cascade deleted with the request.
- `riwayat_status.user_id` — the actor who performed the status change.

## How to render `erd.png`

With Mermaid CLI installed (`npm i -g @mermaid-js/mermaid-cli`):

```bash
mmdc -i docs/erd.md -o docs/erd.png
```

If a PNG cannot be generated locally, the Mermaid block above is the source of truth.
