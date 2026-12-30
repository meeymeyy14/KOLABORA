# Kebutuhan Form — KOLABORA

Dokumen ringkas kebutuhan form pada aplikasi **KOLABORA** (Laravel & MySQL) dengan peran yang sudah disatukan menjadi **Pengelola** (menggabungkan fungsi Admin dan Penyedia) serta **Penyewa**.

## Aturan Peran (Role)
- **Pengelola**: Mengelola akun/pengguna, katalog & stok barang, serta persetujuan/monitoring penyewaan (transisi dari peran `admin` dan `penyedia`).
- **Penyewa**: Registrasi, login, memperbarui profil, melihat katalog, dan mengajukan penyewaan.

## 1. Form Registrasi (`Penyewa`)
| Field | Tipe Input | Wajib | Validasi / Catatan |
| :--- | :--- | :---: | :--- |
| Nama | Text | Ya | Maks. 100 karakter |
| Email | Email | Ya | Format email, maks. 100 karakter, unik di `users` |
| No. HP | Tel / Text | Ya | Maks. 20 karakter |
| Alamat | Textarea | Ya | Alamat domisili/pengiriman |
| Password | Password | Ya | Min. 8 karakter, harus dikonfirmasi |

## 2. Form Login (`Pengelola` & `Penyewa`)
| Field | Tipe Input | Wajib | Validasi / Catatan |
| :--- | :--- | :---: | :--- |
| Email | Email | Ya | Terdaftar di `users` |
| Password | Password | Ya | Cocok dengan hash password |

> Alur redirect setelah login: peran `pengelola` diarahkan ke `/pengelola/dashboard` (masa transisi masih menerima `admin`/`penyedia`), sedangkan `penyewa` ke `/penyewa/dashboard`.

## 3. Form Profil (`Pengelola` & `Penyewa`)
| Field | Tipe Input | Wajib | Validasi / Catatan |
| :--- | :--- | :---: | :--- |
| Nama | Text | Ya | Sesuai identitas pengguna |
| Email | Email | Ya | Unik (kecuali milik user aktif) |
| No. HP | Tel / Text | Ya | Format nomor aktif |
| Alamat | Textarea | Ya | Alamat pengguna |
| Password Baru | Password | Opsional | Diisi hanya jika ingin ganti password |

## 4. Form Kelola Barang (`Pengelola`)
| Field | Tipe Input | Wajib | Validasi / Catatan |
| :--- | :--- | :---: | :--- |
| Nama Barang | Text | Ya | Nama peralatan produktif |
| Kategori | Select | Ya | Kategori barang |
| Harga Sewa | Number | Ya | Tarif per periode sewa |
| Stok / Jumlah | Number | Ya | Minimal 0 |
| Status | Select | Ya | Mis. `tersedia` / `tidak tersedia` |
| Deskripsi & Foto | Textarea / File | Opsional | Detail kondisi & gambar barang |

## 5. Form Pengajuan Penyewaan (`Penyewa`) & Verifikasi (`Pengelola`)
- **Pengajuan (`Penyewa`)**: pilih barang, tanggal mulai, tanggal selesai, catatan/keperluan (total harga dihitung dari tarif & durasi).
- **Verifikasi (`Pengelola`)**: ubah status pengajuan (`menunggu` → `disetujui` / `ditolak` / `berlangsung` / `selesai`).