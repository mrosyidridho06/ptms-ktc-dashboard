# Mengelola Disposal

---

- [Menambahkan Disposal](#section-1)
- [Melihat Disposal](#section-2)
- [Megubah Disposal](#section-3)
- [Menghapus Disposal](#section-4)

<a name="section-1"></a>
## Menambahkan Disposal
Berikut langkah - langkah untuk menambahkan disposal 
1. Klik menu `Master` -> `Disposal` -> `Tambah Disposal`  
atau klik link berikut <a href="{{route('disposal.create')}}">{{route('disposal.create')}}</a>
2. Anda akan dialihkan kehalaman berikut  
![Tambah Disposal](/images/docs/disposal-tambah.png)
3. Masukkan nama disposal
4. Masukkan IP address scanner dan port nya (default nya adalah 5000)
5. Klik `Tambah Disposal`



<a name="section-2"></a>
## Melihat Disposal
Berikut langkah - langkah untuk melihat data disposal
1. Klik menu `Master` -> `Disposal`  
atau klik link berikut <a href="{{route('disposal.index')}}">{{route('disposal.index')}}</a>
2.  Anda akan dialihkan ke halaman berikut
![Lihat Disposal](/images/docs/disposal-lihat.png)

Berikut penjelasan status disposal 
1. **Gagal Terhubung** : Tidak dapat terhubung ke ip dan port yang telah ditentukan
Pastikan koneksi stabil dan program pada disposal berjalan
2. **Gagal Terhubung ke RFID** : Tidak dapat terhubung ke perangkat RFID Scanner
Pastikan port rfid dan microcontroller tersambung


<a name="section-3"></a>
## Mengubah Disposal
Berikut langkah - langkah untuk mengubah disposal  
1. Klik `Pilih Aksi` -> `Edit`  
![Pilih Aksi Disposal](/images/docs/disposal-action.png)
2. Anda akan dialihkan kehalaman Edit Disposal
![Pilih Aksi Disposal](/images/docs/disposal-edit.png)
3. Silahkan perbarui Nama atau Konfigurasi disposal
4. Terakhir, Klik tombol `Perbarui Disposal` 

<a name="section-4"></a>
## Menghapus Disposal

Berikut langkah - langkah untuk menghapus disposal
1. Klik `Pilih Aksi` -> `Hapus`
2. Lalu akan muncul modal
![Hapus Disposal](/images/docs/disposal-hapus.png)
3. jika sudah yakin tombol `Hapus` berwarna merah  


