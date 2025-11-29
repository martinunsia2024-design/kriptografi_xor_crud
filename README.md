# CRUD Kriptografi XOR (Stream Cipher) dengan PHP & MySQL

Proyek ini adalah implementasi tugas mata kuliah **KriptografiKriptografi dan Steganografi**, yaitu membuat aplikasi sederhana yang melakukan proses **CRUD (Create, Read, Update, Delete)** menggunakan database **MySQL**, dan seluruh data **dienkripsi menggunakan algoritma Stream Cipher XOR** sebelum disimpan ke database.

Aplikasi dibuat menggunakan:
- **PHP** (Native, tanpa framework)
- **MySQL**
- **XAMPP**
- **HTML + CSS sederhana**
- **Enkripsi Simetris XOR + Base64**

---

## 🚀 1. Fitur Aplikasi
Aplikasi ini memiliki fitur lengkap:

### ✔ Create  
- User memasukkan plaintext dan kunci.
- Sistem mengenkripsi plaintext menggunakan XOR.
- Ciphertext (versi terenkripsi) disimpan ke MySQL.

### ✔ Read  
- Menampilkan seluruh data dari database.
- Sistem otomatis mendekripsi ciphertext menggunakan kunci.

### ✔ Update  
- Data lama diambil.
- ciphertext didekripsi → ditampilkan sebagai plaintext.
- Setelah diedit, plaintext dienkripsi ulang dan disimpan kembali.

### ✔ Delete  
- Menghapus data berdasarkan ID.

---

## 🔐 2. Algoritma Enkripsi: Stream XOR

Enkripsi dilakukan menggunakan XOR per karakter:

cipher[i] = plaintext[i] XOR key[i % panjang_key]

Hasil binary XOR kemudian diubah ke **Base64** agar aman disimpan di database.

Dekripsi dilakukan dengan XOR kembali:


plaintext[i] = cipher[i] XOR key[i % panjang_key]
Karena XOR bersifat simetris:


A XOR B XOR B = A

---

## 🗂 3. Struktur Folder Project

kriptografi_xor_crud/
│
├─ config.php → koneksi database
├─ functions.php → fungsi enkripsi XOR
├─ index.php → halaman utama (READ)
├─ create.php → halaman tambah data (CREATE)
├─ edit.php → halaman edit (UPDATE)
├─ delete.php → proses hapus data (DELETE)
└─ db_kriptografi.sql → dump database MySQL



---

## 🛠 4. Cara Install & Menjalankan Aplikasi

### 4.1. Install XAMPP
Download di https://www.apachefriends.org  
Gunakan PHP 8.1 (yang paling stabil).

### 4.2. Pindahkan Folder Project ke:

C:\xampp\htdocs\

Jadi path-nya menjadi:

C:\xampp\htdocs\kriptografi_xor_crud\

### 4.3. Import Database
1. Buka `http://localhost/phpmyadmin`
2. Buat database baru bernama:

db_kriptografi

3. Masuk ke database tersebut
4. Klik tab **Import**
5. Pilih file:

db_kriptografi.sql

6. Klik **Go**

Database siap digunakan.

---

## ▶ 5. Menjalankan Aplikasi

1. Jalankan Apache dan MySQL dari XAMPP
2. Buka browser dan akses:

http://localhost/kriptografi_xor_crud/index.php

Aplikasi siap digunakan.

---

## 📄 6. Penjelasan File Penting

### **config.php**
Berisi koneksi ke MySQL (host, user, password, dbname).

### **functions.php**
Berisi fungsi:
- xorEncrypt
- xorEncryptToBase64
- xorDecryptFromBase64

### **index.php**
Menampilkan daftar data → mendekripsi ciphertext saat ditampilkan.

### **create.php**
Form tambah data + proses enkripsi XOR sebelum insert DB.

### **edit.php**
Menampilkan data lama (sudah didekripsi) + update data.

### **delete.php**
Menghapus data berdasarkan ID.

---

## 🧪 7. Contoh Hasil Enkripsi

Plaintext:
Ini pesan rahasia pertama saya


Kunci:
kunci123

Ciphertext (Base64):
IhsHQxlUQVIFVRwCAVBBWgpVHgYbRVNeClUdAhBQEg==


Ciphertext berubah setiap plaintext/kunci berubah.

---

## 📢 8. Lisensi
Aplikasi ini dibuat untuk keperluan tugas kuliah mata kuliah **Kriptografi**, bebas digunakan untuk pembelajaran.

---

## 🙋‍♂️ 9. Pembuat
Nama: [Martin Siregar]  
NIM : [240401020111]  
Mata Kuliah: Kriptografi dan Steganografi  
Dosen: [Alun Sujjada, S.Kom., M.T]  







