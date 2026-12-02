(function () {
    'use strict';

    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    function toast(message, type) {
        const wrap = document.getElementById('toast-wrap');
        if (!wrap) return;
        const el = document.createElement('div');
        el.className = 'toast' + (type === 'error' ? ' error' : '');
        el.textContent = message;
        wrap.appendChild(el);
        setTimeout(() => el.remove(), 4200);
    }

    window.galleryToast = toast;

    document.addEventListener('DOMContentLoaded', function () {
        // Menu navigasi / sidebar
        document.querySelectorAll('[data-nav-toggle]').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.querySelector('.nav-links')?.classList.toggle('open');
            });
        });
        document.querySelectorAll('[data-sidebar-toggle]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const sidebar = document.querySelector('.sidebar');
                if (!sidebar) return;
                const open = sidebar.classList.toggle('open');
                const backdrop = document.querySelector('[data-sidebar-close]');
                if (backdrop) backdrop.hidden = !open;
            });
        });
        const sidebarBackdrop = document.querySelector('[data-sidebar-close]');
        sidebarBackdrop?.addEventListener('click', () => {
            document.querySelector('.sidebar')?.classList.remove('open');
            sidebarBackdrop.hidden = true;
        });
        document.querySelectorAll('.side-nav a').forEach((link) => {
            link.addEventListener('click', () => {
                if (!window.matchMedia('(max-width: 768px)').matches) return;
                document.querySelector('.sidebar')?.classList.remove('open');
                if (sidebarBackdrop) sidebarBackdrop.hidden = true;
            });
        });

        // Konfirmasi hapus
        const modal = document.getElementById('confirm-modal');
        let pendingForm = null;
        document.querySelectorAll('form[data-confirm]').forEach((form) => {
            form.addEventListener('submit', function (event) {
                if (form.dataset.confirmed === '1') return;
                event.preventDefault();
                pendingForm = form;
                const message = document.querySelector('[data-confirm-message]');
                if (message) message.textContent = form.dataset.confirm || 'Yakin ingin menghapus data ini?';
                if (modal) modal.hidden = false;
            });
        });
        document.getElementById('confirm-yes')?.addEventListener('click', () => {
            if (modal) modal.hidden = true;
            if (pendingForm) {
                pendingForm.dataset.confirmed = '1';
                pendingForm.submit();
            }
        });
        document.getElementById('confirm-no')?.addEventListener('click', () => {
            if (modal) modal.hidden = true;
            pendingForm = null;
        });

        // Pilih semua foto untuk bulk delete
        const checkAll = document.getElementById('check-all');
        checkAll?.addEventListener('change', () => {
            document.querySelectorAll('.row-check').forEach((box) => {
                box.checked = checkAll.checked;
            });
        });
        document.querySelectorAll('.row-check').forEach((box) => {
            box.addEventListener('change', () => {
                const all = [...document.querySelectorAll('.row-check')];
                if (checkAll) checkAll.checked = all.every((item) => item.checked);
            });
        });

        // Upload banyak foto
        const uploadForm = document.getElementById('upload-form');
        if (uploadForm) {
            const input = document.getElementById('photos-input');
            const previewGrid = document.getElementById('preview-grid');
            const countLabel = document.getElementById('photo-count');
            const progressWrap = document.getElementById('upload-progress');
            const progressFill = document.getElementById('progress-fill');
            const progressText = document.getElementById('progress-text');
            const failedBox = document.getElementById('failed-list');
            const submitButton = document.getElementById('upload-button');
            let files = [];
            const urls = [];

            function render() {
                if (!previewGrid) return;
                previewGrid.innerHTML = '';
                urls.forEach((url) => URL.revokeObjectURL(url));
                urls.length = 0;

                files.forEach((file, index) => {
                    const url = URL.createObjectURL(file);
                    urls.push(url);
                    const item = document.createElement('div');
                    item.className = 'preview-item';
                    item.innerHTML = '<img src="' + url + '" alt="preview"><button type="button" class="preview-remove" data-index="' + index + '" aria-label="Hapus foto">&times;</button>';
                    previewGrid.appendChild(item);
                });

                if (countLabel) countLabel.textContent = files.length + ' foto dipilih';
                if (submitButton) submitButton.disabled = files.length < 1 || files.length > 30;
            }

            input?.addEventListener('change', () => {
                const incoming = Array.from(input.files || []);
                const available = 30 - files.length;
                if (incoming.length > available) {
                    toast('Maksimal 30 foto. Sebagian foto tidak ditambahkan.', 'error');
                }
                files = files.concat(incoming.slice(0, Math.max(available, 0)));
                input.value = '';
                render();
            });

            previewGrid?.addEventListener('click', (event) => {
                const button = event.target.closest('.preview-remove');
                if (!button) return;
                files.splice(Number(button.dataset.index), 1);
                render();
            });

            uploadForm.addEventListener('submit', (event) => {
                event.preventDefault();
                if (files.length < 1) {
                    toast('Minimal pilih 1 foto.', 'error');
                    return;
                }

                if (failedBox) failedBox.innerHTML = '';
                if (progressWrap) progressWrap.hidden = false;
                if (submitButton) submitButton.disabled = true;

                const data = new FormData(uploadForm);
                data.delete('photos');
                data.delete('photos[]');
                files.forEach((file) => data.append('photos[]', file, file.name));

                const xhr = new XMLHttpRequest();
                xhr.open('POST', uploadForm.action);
                xhr.setRequestHeader('X-CSRF-TOKEN', csrf);
                xhr.setRequestHeader('Accept', 'application/json');
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

                xhr.upload.onprogress = (e) => {
                    if (!e.lengthComputable) return;
                    const percent = Math.round((e.loaded / e.total) * 100);
                    if (progressFill) progressFill.style.width = percent + '%';
                    if (progressText) progressText.textContent = 'Mengunggah ' + percent + '%';
                };

                xhr.onload = () => {
                    let response = {};
                    try { response = JSON.parse(xhr.responseText); } catch (e) { response = {}; }

                    if (xhr.status >= 200 && xhr.status < 300 && response.redirect_url) {
                        toast(response.message || 'Upload berhasil.');
                        setTimeout(() => { window.location.href = response.redirect_url; }, 900);
                        return;
                    }

                    if (submitButton) submitButton.disabled = false;
                    let message = response.message || 'Upload gagal. Silakan coba lagi.';
                    if (response.errors) {
                        message = Object.values(response.errors).map((items) => items[0]).join(' ');
                    }
                    toast(message, 'error');

                    if (failedBox && Array.isArray(response.failed) && response.failed.length) {
                        failedBox.innerHTML = '<strong>Foto yang gagal:</strong><ul>' +
                            response.failed.map((f) => '<li>' + escapeHtml(f.name) + ' — ' + escapeHtml(f.error) + '</li>').join('') +
                            '</ul>';
                    }
                };

                xhr.onerror = () => {
                    if (submitButton) submitButton.disabled = false;
                    toast('Koneksi terputus saat mengunggah.', 'error');
                };

                xhr.send(data);
            });

            render();
        }

        // Like
        document.querySelectorAll('.like-btn').forEach((button) => {
            button.addEventListener('click', () => {
                if (button.disabled) return;
                button.disabled = true;

                fetch(button.dataset.url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                })
                    .then((response) => response.json())
                    .then((data) => {
                        button.classList.add('liked');
                        const count = button.querySelector('[data-like-count]');
                        if (count) count.textContent = data.count;
                        button.classList.remove('pop');
                        void button.offsetWidth;
                        button.classList.add('pop');
                    })
                    .catch(() => toast('Gagal memperbarui like.', 'error'))
                    .finally(() => { button.disabled = false; });
            });
        });

        // Komentar
        const commentForm = document.getElementById('comment-form');
        commentForm?.addEventListener('submit', (event) => {
            event.preventDefault();
            const errorBox = document.getElementById('comment-error');
            if (errorBox) errorBox.innerHTML = '';

            fetch(commentForm.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new FormData(commentForm),
            })
                .then(async (response) => {
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        let message = data.message || 'Komentar gagal dikirim.';
                        if (data.errors) message = Object.values(data.errors)[0][0];
                        if (errorBox) errorBox.innerHTML = '<div class="form-error">' + escapeHtml(message) + '</div>';
                        toast(message, 'error');
                        return;
                    }
                    const list = document.getElementById('comment-list');
                    if (list) list.insertAdjacentHTML('afterbegin', data.html);
                    const count = document.getElementById('comment-count');
                    if (count) count.textContent = data.count;
                    const namaInput = document.getElementById('nama');
                    if (namaInput && data.next_nama) namaInput.value = data.next_nama;
                    const isiInput = document.getElementById('isi');
                    if (isiInput) isiInput.value = '';
                    const emailInput = document.getElementById('email');
                    if (emailInput) emailInput.value = '';
                    toast(data.message || 'Komentar berhasil dikirim.');
                })
                .catch(() => toast('Koneksi terputus saat mengirim komentar.', 'error'));
        });
    });

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, (char) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;',
        })[char]);
    }
})();
