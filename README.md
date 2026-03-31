# MINI PROJECT 2 PBW

##  Muhammad Farros Anand  
**NIM:** 2409116085  

---

##  Deskripsi Project

Website ini merupakan **portfolio pribadi berbasis PHP & MySQL (dinamis)** yang menampilkan informasi tentang diri saya, kemampuan (skills), serta project yang pernah dibuat.

Berbeda dengan versi sebelumnya (statis HTML & CSS), pada versi ini seluruh data diambil langsung dari **database**, sehingga lebih fleksibel dan mudah untuk dikembangkan.

Website ini juga menggunakan **Bootstrap 5** untuk tampilan yang modern, responsif, dan user-friendly.

---



##  1. Navbar

<img width="1909" height="66" alt="image" src="https://github.com/user-attachments/assets/ec8bcc03-2099-49c9-a38f-1ceb8df9ef39" />


Menampilkan menu navigasi:
- Home
- About
- Projects
- Contact

**Fitur:**
- Fixed di atas (fixed-top)
- Glass effect (blur + transparan)
- Responsive (Bootstrap)

---

##  2. Home 

<img width="1919" height="908" alt="image" src="https://github.com/user-attachments/assets/d7a73e3a-52a9-4068-8534-a2ce4909f729" />


Menampilkan:
- Foto profil (dari database)
- Nama
- Role
- Deskripsi

**Fitur:**
- Background gradient (biru)
- Animasi fade up
- Efek typing text
- Tombol ke section project

---

##  3. About Me

<img width="1919" height="833" alt="image" src="https://github.com/user-attachments/assets/fcfc3e1b-ad6f-4468-801b-207664cd717f" />


Menampilkan:
- Deskripsi diri
- Pengalaman
- Skills (progress bar)

**Fitur:**
- Layout 2 kolom
- Card design modern
- Progress bar dengan gradient

---

##  4. Projects

<img width="1919" height="750" alt="image" src="https://github.com/user-attachments/assets/1225cc34-99dc-4f29-9510-8e31d3e3331f" />

Menampilkan daftar project dari database.

**Fitur:**
- Grid 3 kolom
- Card modern dengan hover effect
- Gambar + judul + deskripsi
- Ukuran card konsisten (rapi)
- Tanpa tombol detail (clean UI)

---

##  5. Contact

<img width="1919" height="297" alt="image" src="https://github.com/user-attachments/assets/ee812970-ca17-4cd3-8104-ab42c70aef33" />


Menampilkan:
- Email (dari database)
- Tombol WhatsApp

**Fitur:**
- Background sama seperti hero (gradient)
- Tombol interaktif
- Posisi center

---

##  Struktur Database

<img width="269" height="155" alt="image" src="https://github.com/user-attachments/assets/31ecfeb4-b0a8-4cad-866c-96f5e9391f4b" />


### 1. Tabel `users`

<img width="1234" height="138" alt="image" src="https://github.com/user-attachments/assets/f8902b4a-b3f9-4aee-9c89-0f3ca2092aa4" />

Menyimpan data profil:
- nama
- role
- deskripsi
- email
- wa
- foto

### 2. Tabel `skills`

<img width="856" height="256" alt="image" src="https://github.com/user-attachments/assets/76038c0e-73b8-4659-bda0-818dfd209e98" />

Menyimpan data skill (opsional pengembangan)

### 3. Tabel `projects`

<img width="1007" height="180" alt="image" src="https://github.com/user-attachments/assets/556fc856-cf69-45fc-970b-9831b7b2b297" />


Menyimpan data project:
- judul
- deskripsi
- gambar
