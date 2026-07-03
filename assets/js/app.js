document.addEventListener('DOMContentLoaded', () => {
    // --- Flash messages ---
    document.querySelectorAll('[data-flash-type][data-flash-message]').forEach((flash) => {
        if (typeof Swal === 'undefined') return;

        const isSuccess = flash.dataset.flashType === 'success';

        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: isSuccess ? 'success' : 'error',
            title: flash.dataset.flashMessage,
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            customClass: {
                popup: 'swal-toast',
                title: 'swal-toast__title',
                timerProgressBar: 'swal-toast__bar',
            },
        });
    });

    // --- Confirm / Delete dialogs ---
    document.querySelectorAll('.js-delete-form, .js-confirm-form').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (typeof Swal === 'undefined') return;
            event.preventDefault();

            const isDelete = form.classList.contains('js-delete-form');
            const title = form.dataset.confirmTitle || (isDelete ? 'Hapus data ini?' : 'Konfirmasi');
            const text = form.dataset.confirmText || (isDelete ? 'Data yang dihapus tidak dapat dikembalikan.' : 'Lanjutkan aksi ini?');

            Swal.fire({
                title: title,
                text: text,
                icon: null,
                showCancelButton: true,
                confirmButtonText: form.dataset.confirmButton || (isDelete ? 'Hapus' : 'Ya, lanjutkan'),
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'swal-confirm',
                    title: 'swal-confirm__title',
                    htmlContainer: 'swal-confirm__text',
                    actions: 'swal-confirm__actions',
                    confirmButton: isDelete ? 'swal-confirm__btn swal-confirm__btn--danger' : 'swal-confirm__btn swal-confirm__btn--primary',
                    cancelButton: 'swal-confirm__btn swal-confirm__btn--secondary',
                },
                buttonsStyling: false,
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    // --- Flatpickr ---
    document.querySelectorAll('.js-date').forEach((input) => {
        if (typeof flatpickr === 'undefined' || input.dataset.flatpickrReady === '1') return;
        flatpickr(input, {
            dateFormat: 'Y-m-d',
            altInput: true,
            altFormat: 'd F Y',
            locale: typeof flatpickr.l10ns !== 'undefined' ? flatpickr.l10ns.id : 'default',
        });
        input.dataset.flatpickrReady = '1';
    });

    // --- Tom Select ---
    document.querySelectorAll('.js-select').forEach((select) => {
        if (typeof TomSelect === 'undefined' || select.tomselect) return;
        new TomSelect(select, {
            create: false,
            sortField: { field: 'text', direction: 'asc' },
        });
    });

    // --- Table search + pagination ---
    document.querySelectorAll('[data-table-search]').forEach((wrapper) => {
        const input = wrapper.querySelector('[data-search-input]');
        const table = wrapper.querySelector('table');
        const tbody = table ? table.querySelector('tbody') : null;
        const perPage = parseInt(wrapper.dataset.perPage || '15', 10);

        if (!input || !tbody) return;

        const rows = Array.from(tbody.querySelectorAll('tr'));
        let filtered = rows;
        let page = 1;

        const paginationEl = document.createElement('div');
        paginationEl.className = 'app-pagination';
        wrapper.appendChild(paginationEl);

        function render() {
            const totalPages = Math.ceil(filtered.length / perPage);
            if (page > totalPages) page = totalPages || 1;

            const start = (page - 1) * perPage;
            const end = start + perPage;

            rows.forEach(r => r.style.display = 'none');
            filtered.slice(start, end).forEach(r => r.style.display = '');

            // Pagination controls
            if (totalPages <= 1) {
                paginationEl.innerHTML = '';
                return;
            }

            let html = '<span class="app-pagination__info">' + filtered.length + ' data · Hal ' + page + '/' + totalPages + '</span><div class="app-pagination__btns">';
            html += '<button class="app-pagination__btn" ' + (page <= 1 ? 'disabled' : '') + ' data-page="' + (page - 1) + '"><i class="ti ti-chevron-left"></i></button>';
            html += '<button class="app-pagination__btn" ' + (page >= totalPages ? 'disabled' : '') + ' data-page="' + (page + 1) + '"><i class="ti ti-chevron-right"></i></button>';
            html += '</div>';
            paginationEl.innerHTML = html;

            paginationEl.querySelectorAll('[data-page]').forEach(btn => {
                btn.addEventListener('click', () => {
                    page = parseInt(btn.dataset.page, 10);
                    render();
                });
            });
        }

        input.addEventListener('input', () => {
            const q = input.value.toLowerCase().trim();
            filtered = q === '' ? rows : rows.filter(r => r.textContent.toLowerCase().includes(q));
            page = 1;
            render();
        });

        render();
    });
});
