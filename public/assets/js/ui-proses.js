/*
 * ui-proses.js
 * Menampilkan "Memproses..." pada tombol submit ketika form dikirim,
 * supaya tombol tidak terklik berkali-kali.
 *
 * File ini hanya MENAMBAH perilaku. Kode di view tidak diubah.
 * Form yang sudah punya penanganan sendiri (login, profil, pendaftaran, dll.) dilewati.
 * Pengecualian manual: beri atribut data-no-proses pada form atau tombolnya.
 * Hapus tag <script>-nya di layout kalau mau kembali ke perilaku sebelumnya.
 */
(function () {
    'use strict';

    var SUDAH_DIPROSES = 'data-proses-aktif';

    function cariTombol(form, event) {
        if (event.submitter) {
            return event.submitter;
        }
        return form.querySelector('button[type="submit"], input[type="submit"], button:not([type])');
    }

    function sudahPunyaPenanganan(tombol) {
        return tombol.disabled
            || tombol.hasAttribute(SUDAH_DIPROSES)
            || tombol.querySelector('.bi-hourglass-split, .spinner-border');
    }

    function aktifkan(tombol) {
        var lebar = tombol.offsetWidth;
        tombol.setAttribute(SUDAH_DIPROSES, '1');
        tombol.setAttribute('aria-busy', 'true');
        tombol.classList.add('is-memproses');

        if (tombol.tagName === 'INPUT') {
            tombol.dataset.teksAsal = tombol.value;
            tombol.value = 'Memproses...';
        } else {
            tombol.dataset.htmlAsal = tombol.innerHTML;
            // lebar dijaga supaya tombol tidak berubah ukuran saat teksnya berganti
            if (lebar) {
                tombol.style.minWidth = lebar + 'px';
            }
            // ikon dan tulisan sama persis dengan tombol di halaman login
            tombol.innerHTML = '<i class="bi bi-hourglass-split"></i> Memproses...';
        }
        tombol.disabled = true;
    }

    function pulihkan(tombol) {
        if (!tombol.hasAttribute(SUDAH_DIPROSES)) {
            return;
        }
        if (tombol.tagName === 'INPUT') {
            tombol.value = tombol.dataset.teksAsal || tombol.value;
        } else if (tombol.dataset.htmlAsal !== undefined) {
            tombol.innerHTML = tombol.dataset.htmlAsal;
        }
        tombol.style.minWidth = '';
        tombol.removeAttribute(SUDAH_DIPROSES);
        tombol.removeAttribute('aria-busy');
        tombol.classList.remove('is-memproses');
        tombol.disabled = false;
    }

    document.addEventListener('submit', function (event) {
        var form = event.target;

        if (!(form instanceof HTMLFormElement) || form.hasAttribute('data-no-proses')) {
            return;
        }
        // form yang membuka tab baru tidak meninggalkan halaman, jadi tombol tidak perlu dikunci
        if (form.target === '_blank') {
            return;
        }

        var tombol = cariTombol(form, event);
        if (!tombol || tombol.hasAttribute('data-no-proses') || sudahPunyaPenanganan(tombol)) {
            return;
        }

        // Dikunci setelah event selesai: kalau ada validasi atau konfirmasi "Yakin hapus?"
        // yang membatalkan pengiriman, tombol dibiarkan normal. Nama dan nilai tombol
        // juga tetap ikut terkirim karena penguncian dilakukan setelah data form dibentuk.
        setTimeout(function () {
            if (event.defaultPrevented || sudahPunyaPenanganan(tombol)) {
                return;
            }
            aktifkan(tombol);
        }, 0);
    });

    // tombol "Kembali" di browser memulihkan halaman dari cache: tombol jangan tertinggal terkunci
    window.addEventListener('pageshow', function (event) {
        if (!event.persisted) {
            return;
        }
        document.querySelectorAll('[' + SUDAH_DIPROSES + ']').forEach(pulihkan);
    });
})();
