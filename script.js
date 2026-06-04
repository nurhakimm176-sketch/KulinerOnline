function tambahKeKeranjang(event, formElement) {
    event.preventDefault();
    
    let formData = new FormData(formElement);
    formData.append('ajax', '1'); // Tambahkan flag untuk PHP
    
    fetch('cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (response.ok) {
            alert('Menu berhasil ditambahkan ke keranjang!');
        } else {
            alert('Terjadi kesalahan.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

function bukaModal(base64Deskripsi, base64Nama) {
    // 1. Decode dari Base64 menjadi teks normal
    const deskripsi = atob(base64Deskripsi); 
    const namaMenu = atob(base64Nama);
    
    // 2. Ambil elemen modal
    const modal = document.getElementById('modalDeskripsi');
    const modalTitle = document.getElementById('modalTitle');
    const modalContent = document.getElementById('modalContent');
    
    // 3. Masukkan data
    modalTitle.textContent = namaMenu;
    modalContent.textContent = deskripsi;
    
    // 4. Tampilkan modal
    modal.style.display = 'flex';
}
function tutupModal() {
    document.getElementById('modalDeskripsi').style.display = 'none';
}

// Menutup modal jika klik di luar box
window.onclick = function(event) {
    const modal = document.getElementById('modalDeskripsi');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}