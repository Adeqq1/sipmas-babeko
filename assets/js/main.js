/**
 * SIPMAS BABEKO - Script Umum
 */
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('appSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const toggleBtn = document.getElementById('sidebarToggle');

    if (toggleBtn && sidebar && backdrop) {
        const closeSidebar = () => {
            sidebar.classList.remove('show');
            backdrop.classList.remove('show');
        };

        toggleBtn.addEventListener('click', function () {
            sidebar.classList.toggle('show');
            backdrop.classList.toggle('show');
        });

        backdrop.addEventListener('click', closeSidebar);
    }

    // Preview gambar sebelum upload pada form pengaduan
    const fotoInput = document.getElementById('fotoInput');
    const fotoPreview = document.getElementById('fotoPreview');
    const fotoPreviewContainer = document.getElementById('fotoPreviewContainer');

    if (fotoInput && fotoPreview && fotoPreviewContainer) {
        fotoInput.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    fotoPreview.src = e.target.result;
                    fotoPreviewContainer.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            } else {
                fotoPreview.src = '';
                fotoPreviewContainer.classList.add('d-none');
            }
        });
    }
});
