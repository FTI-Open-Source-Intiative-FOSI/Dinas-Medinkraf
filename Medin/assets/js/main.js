let deleteTargetId = null;

const dinasMap = {
    'inti': 'Inti',
    'medin': 'Medin',
    'internal': 'Internal',
    'eksternal': 'Eksternal',
    'psdm': 'PSDM',
    'kastrat': 'Kastrat',
    'audkes': 'Audkes',
    'sosmasling': 'Sosmasling',
    'kso': 'KSO',
    'adkesma': 'Adkesma'
};

let currentVisibleCards = [];
let currentLightboxIndex = -1;

document.addEventListener('DOMContentLoaded', function () {
    const uploadForm = document.getElementById('upload-form');
    const fileInput = document.getElementById('file_dokumen');
    const previewContainer = document.getElementById('preview-container');
    const imagePreview = document.getElementById('image-preview');
    const galleryContainer = document.getElementById('gallery-container');
    const submitBtn = document.getElementById('submit-btn');
    const confirmDeleteBtn = document.getElementById('confirm-delete-btn');

    // 1. Live Preview Upload Form (Diperbaiki & Dipastikan Berjalan)
    if (fileInput && previewContainer && imagePreview) {
        fileInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    imagePreview.src = event.target.result;
                    previewContainer.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                imagePreview.src = '#';
                previewContainer.classList.add('hidden');
            }
        });
    }

    // 2. Upload via AJAX (Tema Gelap)
    if (uploadForm) {
        uploadForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(uploadForm);
            const originalBtnText = submitBtn.innerHTML;
            
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<svg class="animate-spin -ml-1 mr-2 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Mengunggah...';

            fetch('process_upload.php?action=upload', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                showAlert(data.message, data.success ? 'success' : 'error');

                if (data.success) {
                    uploadForm.reset();
                    previewContainer.classList.add('hidden');
                    imagePreview.src = '#';

                    const currentEmptyState = document.getElementById('empty-state');
                    if (currentEmptyState) {
                        currentEmptyState.remove();
                    }

                    const item = data.data;
                    const dinasLabel = dinasMap[item.dinas] || item.dinas.toUpperCase();

                    const cardHTML = `
                        <div id="card-${item.id}" data-dinas="${item.dinas}" class="gallery-card bg-gray-900/80 backdrop-blur-md border border-gray-800 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl hover:border-gray-700 transition duration-300 flex flex-col group relative animate-fade-in">
                            <div class="h-52 overflow-hidden bg-gray-950 cursor-pointer relative" onclick="openLightboxById(${item.id})">
                                <img src="uploads/${item.nama_file}" alt="${item.judul}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500 opacity-90 group-hover:opacity-100">
                                <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-transparent opacity-80"></div>
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white">
                                    <svg class="w-10 h-10 drop-shadow-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </div>
                                <span class="absolute top-3 left-3 bg-blue-900/80 border border-blue-500/30 backdrop-blur-md text-blue-100 text-[10px] font-bold px-2.5 py-1 rounded-lg uppercase tracking-wider shadow-md">
                                    ${dinasLabel}
                                </span>
                            </div>
                            <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                                <div>
                                    <h3 class="font-bold text-white text-lg leading-snug line-clamp-2">${item.judul}</h3>
                                    <p class="text-sm text-gray-400 mt-2 line-clamp-2 leading-relaxed">${item.deskripsi}</p>
                                </div>
                                <div class="pt-4 border-t border-gray-800 flex items-center justify-between">
                                    <span class="text-[11px] text-gray-500 font-medium flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        ${item.created_at}
                                    </span>
                                    <button onclick="confirmDelete(${item.id})" class="text-[11px] text-red-400 hover:text-red-300 font-bold px-2.5 py-1.5 rounded-lg bg-red-500/10 border border-red-500/20 hover:bg-red-500/20 transition flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;

                    galleryContainer.insertAdjacentHTML('afterbegin', cardHTML);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('Terjadi kesalahan saat mengunggah.', 'error');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
            });
        });
    }

    // 3. Eksekusi Hapus via AJAX
    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', function () {
            if (!deleteTargetId) return;

            const targetId = deleteTargetId;
            const formData = new FormData();
            formData.append('id', targetId);

            confirmDeleteBtn.disabled = true;
            confirmDeleteBtn.innerText = 'Menghapus...';

            fetch('process_upload.php?action=delete', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                closeDeleteModal();
                showAlert(data.message, data.success ? 'success' : 'error');

                if (data.success) {
                    const targetCard = document.getElementById(`card-${targetId}`);
                    
                    if (targetCard) {
                        targetCard.style.transition = 'all 0.3s ease';
                        targetCard.style.opacity = '0';
                        targetCard.style.transform = 'scale(0.9)';

                        setTimeout(() => {
                            targetCard.remove(); 
                            const remainingCards = galleryContainer.querySelectorAll('.gallery-card');
                            if (remainingCards.length === 0) {
                                galleryContainer.innerHTML = `
                                    <div id="empty-state" class="col-span-full flex flex-col items-center justify-center py-16 bg-gray-900/30 rounded-2xl border border-gray-800 border-dashed">
                                        <svg class="w-16 h-16 text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <p class="text-gray-400 text-lg font-medium">Belum ada dokumentasi.</p>
                                        <p class="text-gray-500 text-sm mt-1">Unggah kegiatan pertama di form atas.</p>
                                    </div>`;
                            }
                        }, 300);
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('Gagal menghapus data.', 'error');
            })
            .finally(() => {
                confirmDeleteBtn.disabled = false;
                confirmDeleteBtn.innerText = 'Ya, Hapus!';
            });
        });
    }
});

// --- FUNGSI GLOBAL ---

function enterWebsite() {
    const splash = document.getElementById('splash-screen');
    if (splash) {
        // Mulai animasi fade out (mengubah opacity menjadi 0)
        splash.style.opacity = '0';
        splash.style.pointerEvents = 'none'; // Agar tidak bisa diklik lagi saat memudar
        
        // Hapus elemen dari DOM setelah animasi selesai (700ms sesuai durasi CSS)
        setTimeout(() => {
            splash.style.display = 'none';
        }, 700);
    }
}

function confirmDelete(id) {
    deleteTargetId = id;
    const modal = document.getElementById('delete-modal');
    if (modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
}

function closeDeleteModal() {
    deleteTargetId = null;
    const modal = document.getElementById('delete-modal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
}

function filterDinas(selectedDinas, btnElement) {
    const cards = document.querySelectorAll('.gallery-card');
    const buttons = document.querySelectorAll('.filter-btn');

    buttons.forEach(btn => {
        btn.classList.remove('bg-blue-600/20', 'border-blue-500/50', 'text-blue-300', 'shadow-[0_0_10px_rgba(59,130,246,0.2)]', 'active');
        btn.classList.add('bg-gray-900/80', 'border-gray-800', 'text-gray-400');
    });

    if (btnElement) {
        btnElement.classList.remove('bg-gray-900/80', 'border-gray-800', 'text-gray-400');
        btnElement.classList.add('bg-blue-600/20', 'border-blue-500/50', 'text-blue-300', 'shadow-[0_0_10px_rgba(59,130,246,0.2)]', 'active');
    }

    cards.forEach(card => {
        const cardDinas = card.getAttribute('data-dinas');
        if (selectedDinas === 'all' || cardDinas === selectedDinas) {
            card.classList.remove('hidden');
        } else {
            card.classList.add('hidden');
        }
    });
}

function openLightboxById(id) {
    const cardElement = document.getElementById(`card-${id}`);
    if (!cardElement) return;

    currentVisibleCards = Array.from(document.querySelectorAll('.gallery-card:not(.hidden)'));
    currentLightboxIndex = currentVisibleCards.indexOf(cardElement);

    if (currentLightboxIndex !== -1) {
        updateLightboxContent();
        const modal = document.getElementById('lightbox-modal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }
}

function updateLightboxContent() {
    if (currentLightboxIndex < 0 || currentLightboxIndex >= currentVisibleCards.length) return;

    const activeCard = currentVisibleCards[currentLightboxIndex];
    const imgElement = activeCard.querySelector('img');
    const titleElement = activeCard.querySelector('h3');
    const descElement = activeCard.querySelector('p');
    const dinasSpan = activeCard.querySelector('span');

    document.getElementById('lightbox-img').src = imgElement.src;
    document.getElementById('lightbox-title').innerText = titleElement ? titleElement.innerText : '';
    document.getElementById('lightbox-desc').innerText = descElement ? descElement.innerText : 'Tidak ada deskripsi.';
    document.getElementById('lightbox-dinas').innerText = dinasSpan ? dinasSpan.innerText : 'BEM';
}

function nextLightboxImage() {
    if (currentVisibleCards.length === 0) return;
    currentLightboxIndex = (currentLightboxIndex + 1) % currentVisibleCards.length;
    updateLightboxContent();
}

function prevLightboxImage() {
    if (currentVisibleCards.length ===0) return;
    currentLightboxIndex = (currentLightboxIndex - 1 + currentVisibleCards.length) % currentVisibleCards.length;
    updateLightboxContent();
}

function closeLightbox() {
    const modal = document.getElementById('lightbox-modal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    currentLightboxIndex = -1;
}

document.addEventListener('keydown', function (e) {
    const modal = document.getElementById('lightbox-modal');
    if (modal && !modal.classList.contains('hidden')) {
        if (e.key === 'ArrowRight') nextLightboxImage();
        else if (e.key === 'ArrowLeft') prevLightboxImage();
        else if (e.key === 'Escape') closeLightbox();
    }
});

function showAlert(message, type) {
    const alertBox = document.getElementById('alert-box');
    if (!alertBox) return;

    alertBox.classList.remove('hidden', 'bg-emerald-500/10', 'text-emerald-400', 'border-emerald-500/30', 'bg-red-500/10', 'text-red-400', 'border-red-500/30');
    
    if (type === 'success') {
        alertBox.classList.add('bg-emerald-500/10', 'text-emerald-400', 'border', 'border-emerald-500/30');
    } else {
        alertBox.classList.add('bg-red-500/10', 'text-red-400', 'border', 'border-red-500/30');
    }

    alertBox.innerHTML = `
        <div class="flex items-center gap-2">
            ${type === 'success' 
                ? '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>'
                : '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>'
            }
            ${message}
        </div>
    `;

    setTimeout(() => {
        alertBox.classList.add('hidden');
    }, 4000);
}