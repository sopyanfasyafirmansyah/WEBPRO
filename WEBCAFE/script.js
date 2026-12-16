let keranjang = [];

function pilihMenu(namaMenu) {
    const selectPesanan = document.getElementById('namaPesanan');
    const formSection = document.getElementById('form-pesanan');

    if (selectPesanan) {
        selectPesanan.value = namaMenu;
        selectPesanan.setCustomValidity('');
    }
    if (formSection) {
        formSection.scrollIntoView({ behavior: 'smooth' });
    }
}

function tambahItem() {
    const menu = document.getElementById('namaPesanan').value;
    const qtyInput = document.getElementById('jumlahPesanan');
    const jumlah = qtyInput ? (parseInt(qtyInput.value, 10) || 1) : 1;

    if (!menu) {
        alert('Pilih menu terlebih dahulu!');
        return;
    }

    const itemAda = keranjang.find(item => item.menu === menu);
    if (itemAda) {
        itemAda.jumlah += jumlah;
    } else {
        keranjang.push({ menu, jumlah });
    }

    // Hapus atribut required di dropdown kalau keranjang sudah ada isi
    document.getElementById('namaPesanan').removeAttribute('required');
    document.getElementById('namaPesanan').value = '';
    if (qtyInput) qtyInput.value = 1;

    renderKeranjang();
}

function hapusItem(index) {
    keranjang.splice(index, 1);

    // Kembalikan required jika keranjang kembali kosong
    if (keranjang.length === 0) {
        document.getElementById('namaPesanan').setAttribute('required', '');
    }

    renderKeranjang();
}

function renderKeranjang() {
    const list = document.getElementById('daftarPesanan');
    if (!list) return;

    if (keranjang.length === 0) {
        list.innerHTML = '';
        return;
    }

    list.innerHTML = keranjang.map((item, idx) => `
        <li style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; padding: 6px 10px; background: #f3f4f6; border-radius: 6px;">
            <span><strong>${item.jumlah}x</strong> ${item.menu}</span>
            <button type="button" onclick="hapusItem(${idx})" style="background: #ef4444; color: #fff; border: none; padding: 2px 8px; border-radius: 4px; font-size: 12px; cursor: pointer;">Hapus</button>
        </li>
    `).join('');
}

function prosesPesanan(event) {
    event.preventDefault();

    const nama = document.getElementById('namaPembeli').value.trim();
    const meja = document.getElementById('nomorMeja').value.trim();
    const pesanan = document.getElementById('namaPesanan').value;
    const qtyInput = document.getElementById('jumlahPesanan');
    const jumlah = qtyInput ? (parseInt(qtyInput.value, 10) || 1) : 1;
    const notif = document.getElementById('notifPesan');

    notif.style.display = 'block';

    // Gabungkan isi keranjang + menu yang sedang terpilih di dropdown (jika ada)
    const daftarFinal = [...keranjang];
    if (pesanan) {
        const sudahAda = daftarFinal.find(item => item.menu === pesanan);
        if (sudahAda) {
            sudahAda.jumlah += jumlah;
        } else {
            daftarFinal.push({ menu: pesanan, jumlah });
        }
    }

    if (!nama || !meja || daftarFinal.length === 0) {
        notif.className = 'alert-box alert-error';
        notif.innerHTML = '<strong>Gagal mengirim pesanan.</strong> Pastikan nama, nomor meja, dan minimal 1 menu sudah terisi.';
        notif.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return;
    }

    const ringkasanPesanan = daftarFinal.map(item => `${item.jumlah}x ${item.menu}`).join(', ');

    notif.className = 'alert-box alert-success';
    notif.innerHTML = `
        <strong>Pesanan berhasil dikirim!</strong><br>
        Terima kasih, <strong>${nama}</strong>. Pesanan <strong>${ringkasanPesanan}</strong> untuk <strong>Meja ${meja}</strong> sedang diproses.
    `;

    // Reset form & keranjang
    keranjang = [];
    renderKeranjang();
    document.getElementById('orderForm').reset();
    document.getElementById('namaPesanan').setAttribute('required', '');
    if (qtyInput) qtyInput.value = 1;

    notif.scrollIntoView({ behavior: 'smooth', block: 'center' });
}