
// --- LATIHAN SPA: INVENTORY GAME ---
// Tantangan: Nama class CSS dan Atribut HTML sudah berubah!
// Jangan pakai 'active' atau 'data-target' lagi. Cek index.html & style.css!

// 1. Ambil semua tombol (class .tombol-tas)
const daftarTombol = document.querySelectorAll('.tombol-tas');

// 2. Ambil semua halaman konten (class .isi-tas)
const daftarIsi = document.querySelectorAll('.isi-tas');

// 3. Looping tombol
daftarTombol.forEach(tombol => {

    tombol.addEventListener('click', () => {
        
        // TUGAS A: Reset (Matikan status lama)
        // Hapus class 'terpilih' dari semua tombol
        daftarTombol.forEach(btn => {  
           btn.classList.remove('terpilih')
        });

        // Hapus class 'muncul' dari semua halaman isi
        daftarIsi.forEach(isi => {
            isi.classList.remove('muncul')
        });


        // TUGAS B: Aktifkan status baru
        
        // 1. Tambahkan class 'terpilih' ke tombol yang diklik
            tombol.classList.add('terpilih')

        // 2. Ambil nilai kategori dari atribut 'data-kategori'
         const kategoriDipilih = tombol.getAttribute('data-kategori')

        // 3. Cari elemen yang ID-nya sama dengan kategoriDipilih
         const elemenTujuan = document.getElementById(kategoriDipilih)

        // 4. Tambahkan class 'muncul' ke elemenTujuan
            elemenTujuan.classList.add('muncul')
        
       

    });
});