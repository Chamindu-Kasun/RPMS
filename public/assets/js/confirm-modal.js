
(function () {
    let pendingForm = null;

    function createModal() {
        if (document.getElementById('rpms-confirm-modal')) return;

        const modal = document.createElement('div');
        modal.id = 'rpms-confirm-modal';
        modal.className = 'rpms-modal-overlay';

        modal.innerHTML = `
            <div class="rpms-modal" role="dialog"
                 aria-modal="true"
                 aria-labelledby="rpms-modal-title">

                <div class="rpms-modal__icon">
                    <span>!</span>
                </div>

                <h3 id="rpms-modal-title">Are you sure?</h3>

                <p id="rpms-modal-message">
                    Please confirm this action.
                </p>

                <div class="rpms-modal__actions">
                    <button type="button"
                        class="rpms-modal__cancel"
                        id="rpms-modal-cancel">
                        Cancel
                    </button>

                    <button type="button"
                        class="rpms-modal__confirm"
                        id="rpms-modal-confirm">
                        Confirm
                    </button>
                </div>
            </div>
        `;

        document.body.appendChild(modal);

        document.getElementById('rpms-modal-cancel')
            .addEventListener('click', closeModal);

        document.getElementById('rpms-modal-confirm')
            .addEventListener('click', function () {
                const form = pendingForm;

                closeModal();

                if (form) {
                    form.dataset.confirmed = 'true';
                    form.requestSubmit();
                }
            });

        modal.addEventListener('click', function (event) {
            if (event.target === modal) closeModal();
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' &&
                modal.classList.contains('is-visible')) {
                closeModal();
            }
        });
    }

    function openModal(form) {
        createModal();

        pendingForm = form;

        const modal = document.getElementById('rpms-confirm-modal');

        document.getElementById('rpms-modal-title').textContent =
            form.dataset.confirmTitle || 'Are you sure?';

        document.getElementById('rpms-modal-message').textContent =
            form.dataset.confirmMessage || 'Please confirm this action.';

        document.getElementById('rpms-modal-confirm').textContent =
            form.dataset.confirmButton || 'Confirm';

        modal.classList.add('is-visible');

        document.getElementById('rpms-modal-cancel').focus();
    }

    function closeModal() {
        const modal = document.getElementById('rpms-confirm-modal');

        if (modal) modal.classList.remove('is-visible');

        pendingForm = null;
    }

    document.addEventListener('submit', function (event) {
        const form = event.target;

        if (!form.matches('[data-confirm]')) return;

        if (form.dataset.confirmed === 'true') {
            delete form.dataset.confirmed;
            return;
        }

        event.preventDefault();
        openModal(form);
    });
})();
