// =============================================================
// BIRDTRAINER T5 - JAVASCRIPT + PROSES FORM PHP
// =============================================================

// -------------------- WEB STORAGE --------------------
const kunciJumlahBooking = "birdtrainer_jumlah_booking";
const formulirBooking = document.getElementById("booking-form");
const pesanStatus = document.getElementById("status-booking");
const tampilanJumlahBooking = document.getElementById("jumlah-booking");

function bacaJumlahBooking() {
    if (typeof Storage === "undefined") {
        return 0;
    }

    let jumlah = localStorage.getItem(kunciJumlahBooking);
    if (jumlah === null) {
        localStorage.setItem(kunciJumlahBooking, 0);
        jumlah = 0;
    }
    return Number(jumlah);
}

function perbaruiJumlahBooking() {
    tampilanJumlahBooking.innerText = bacaJumlahBooking();
}

perbaruiJumlahBooking();

// -------------------- EVENT: LOAD --------------------
window.addEventListener("load", function () {
    pesanStatus.innerText = "Halaman booking berhasil ditampilkan.";
});

// -------------------- FUNGSI MODAL --------------------
function bukaModal(idModal) {
    let modal = document.getElementById(idModal);
    modal.classList.add("is-open");
    modal.setAttribute("aria-hidden", "false");
}

function tutupModal(idModal) {
    let modal = document.getElementById(idModal);
    modal.classList.remove("is-open");
    modal.setAttribute("aria-hidden", "true");
}

document.querySelectorAll("[data-tutup-modal]").forEach(function (tombol) {
    tombol.addEventListener("click", function () {
        tutupModal(this.getAttribute("data-tutup-modal"));
    });
});

// -------------------- POPUP BOX: PROMPT + EVENT CLICK --------------------
document.getElementById("isi-nama").addEventListener("click", function () {
    let namaPengguna = prompt("Silakan masukkan nama Anda", "Pelanggan BirdTrainer");
    if (namaPengguna !== null && namaPengguna.trim() !== "") {
        document.getElementById("nama").value = namaPengguna.trim();
    }
});

// -------------------- EVENT: CHANGE --------------------
// Saat layanan berubah, perbarui harga sesuai daftar pada layanan BirdTrainer.
document.getElementById("layanan").addEventListener("change", function () {
    let opsiDipilih = this.options[this.selectedIndex];
    document.getElementById("price").value = opsiDipilih.dataset.price;
    document.getElementById("info-layanan").innerHTML = `Layanan yang dipilih: ${this.value}`;
});

// -------------------- EVENT: SUBMIT + MODAL RINGKASAN --------------------
formulirBooking.addEventListener("submit", function (event) {
    event.preventDefault();

    let nama = document.getElementById("nama").value;
    let whatsapp = document.getElementById("whatsapp").value;
    let layanan = document.getElementById("layanan").value;
    let harga = document.getElementById("price").value;
    let catatan = document.getElementById("catatan").value;
    let fileFoto = document.getElementById("photo").files[0];

    document.getElementById("ringkasan-nama").innerText = nama;
    document.getElementById("ringkasan-whatsapp").innerText = whatsapp;
    document.getElementById("ringkasan-layanan").innerText = layanan;
    document.getElementById("ringkasan-harga").innerText = `Rp ${Number(harga).toLocaleString("id-ID")}`;
    document.getElementById("ringkasan-catatan").innerText = catatan || "Tidak ada catatan";
    document.getElementById("ringkasan-foto").innerText = fileFoto ? fileFoto.name : "Tidak ada foto";

    bukaModal("booking-modal");
});

// -------------------- POPUP BOX: CONFIRM + EVENT CLICK --------------------
document.getElementById("konfirmasi-booking").addEventListener("click", function () {
    let pilihan = confirm("Apakah data booking sudah benar?");

    if (pilihan === true) {
        prosesBooking().then(function () {
            let nama = document.getElementById("nama").value;
            document.getElementById("pesan-hasil").innerText = `Data booking ${nama} siap dikirim ke PHP.`;
            pesanStatus.innerText = "Data siap dikirim ke booking-proses.php.";
            tutupModal("booking-modal");
            bukaModal("hasil-modal");
        });
    } else {
        pesanStatus.innerText = "Silakan periksa kembali data booking Anda.";
    }
});

// -------------------- POPUP BOX: ALERT + KIRIM POST KE PHP --------------------
document.getElementById("kirim-ke-php").addEventListener("click", function () {
    alert("Data booking akan dikirim ke server PHP.");

    if (typeof Storage !== "undefined") {
        let jumlahBooking = bacaJumlahBooking() + 1;
        localStorage.setItem(kunciJumlahBooking, jumlahBooking);
        perbaruiJumlahBooking();
    }

    // Form memiliki enctype multipart/form-data agar $_FILES dapat membaca foto.
    formulirBooking.submit();
});

// -------------------- ASYNCHRONOUS + PROMISE --------------------
function prosesBooking() {
    pesanStatus.innerText = "Memeriksa data booking...";

    return new Promise(function (resolve) {
        setTimeout(function () {
            resolve("Selesai");
        }, 500);
    });
}
