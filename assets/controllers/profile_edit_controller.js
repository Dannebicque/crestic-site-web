/* stimulusFetch: 'eager' */
import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['editableSection', 'viewState', 'editState', 'editButton', 'globalToggle'];

    connect() {
        this.isEditMode = false;
        this.updateUrl = this.element.dataset.profileEditUpdateUrl;
        // Hide edit buttons by default
        this.hideAllEditControls();
        this.cancelAllEdits();
    }

    toggleEditMode(event) {
        this.isEditMode = event.target.checked;
        if (this.isEditMode) {
            this.element.classList.add('edit-mode-active');
            this.showAllEditButtons();
        } else {
            this.element.classList.remove('edit-mode-active');
            this.hideAllEditControls();
            this.cancelAllEdits();
        }
    }

    showAllEditButtons() {
        this.editableSectionTargets.forEach(section => {
            const btn = section.querySelector('.btn-edit-inline');
            if (btn) btn.classList.remove('hidden-edit-btn');
        });
    }

    hideAllEditControls() {
        this.editableSectionTargets.forEach(section => {
            const btn = section.querySelector('.btn-edit-inline');
            if (btn) btn.classList.add('hidden-edit-btn');
        });
    }

    cancelAllEdits() {
        this.editableSectionTargets.forEach(section => {
            const viewState = section.querySelector('[data-profile-edit-target="viewState"]');
            const editState = section.querySelector('[data-profile-edit-target="editState"]');
            if (viewState && editState) {
                viewState.classList.remove('d-none');
                editState.classList.add('d-none');
            }
        });
    }

    startEdit(event) {
        const section = event.currentTarget.closest('[data-profile-edit-target="editableSection"]');
        const viewState = section.querySelector('[data-profile-edit-target="viewState"]');
        const editState = section.querySelector('[data-profile-edit-target="editState"]');

        if (viewState && editState) {
            viewState.classList.add('d-none');
            editState.classList.remove('d-none');

            // Focus on first input if exists
            const firstInput = editState.querySelector('input, textarea, select');
            if (firstInput) firstInput.focus();
        }
    }

    cancelEdit(trigger) {
        const section = trigger?.closest
            ? trigger.closest('[data-profile-edit-target="editableSection"]')
            : trigger?.currentTarget?.closest('[data-profile-edit-target="editableSection"]');

        if (!section) {
            return;
        }

        const viewState = section.querySelector('[data-profile-edit-target="viewState"]');
        const editState = section.querySelector('[data-profile-edit-target="editState"]');

        if (viewState && editState) {
            editState.classList.add('d-none');
            viewState.classList.remove('d-none');

            // Reset input values to defaults
            const inputs = editState.querySelectorAll('input, textarea, select');
            inputs.forEach(input => {
                if (input.hasAttribute('data-default-value')) {
                    input.value = input.getAttribute('data-default-value');
                }
            });
        }
    }

    async saveSimple(event) {
        event.preventDefault();
        const button = event.currentTarget;
        const section = button.closest('[data-profile-edit-target="editableSection"]');
        const fieldName = button.getAttribute('data-field');
        const input = section.querySelector(`[data-field="${fieldName}"]`);

        if (!input) return;

        const value = input.value;
        this.setLoading(button, true);

        try {
            const response = await fetch(this.updateUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ field: fieldName, value: value })
            });

            const result = await response.json();

            if (result.success) {
                // Update display value
                const display = section.querySelector('.display-value');
                if (display) {
                    if (input.tagName === 'SELECT') {
                        const selectedOption = input.options[input.selectedIndex];
                        display.textContent = selectedOption.text;
                    } else {
                        display.textContent = value;
                    }
                }

                // Update default value for cancel reset
                input.setAttribute('data-default-value', value);

                // Toggle state
                this.cancelEdit(section);
                this.showSuccessNotification(fieldName);
                if (fieldName === 'idhal' || fieldName === 'status') {
                    setTimeout(() => {
                        window.location.reload();
                    }, 500);
                }
            } else {
                alert('Erreur: ' + (result.error || 'Erreur inconnue'));
            }
        } catch (error) {
            console.error(error);
            alert('Erreur lors de la sauvegarde');
        } finally {
            this.setLoading(button, false);
        }
    }

    async saveBilingual(event) {
        event.preventDefault();
        const button = event.currentTarget;
        const section = button.closest('[data-profile-edit-target="editableSection"]');
        const fieldName = button.getAttribute('data-field');
        const inputFr = section.querySelector('.input-fr');
        const inputEn = section.querySelector('.input-en');

        if (!inputFr || !inputEn) return;

        const valueFr = inputFr.value;
        const valueEn = inputEn.value;
        this.setLoading(button, true);

        try {
            const response = await fetch(this.updateUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ field: fieldName, value: valueFr, valueEn: valueEn })
            });

            const result = await response.json();

            if (result.success) {
                // Update display values locally
                const displayFr = section.querySelector('.display-value-fr');
                const displayEn = section.querySelector('.display-value-en');

                if (displayFr) displayFr.innerHTML = valueFr;
                if (displayEn) displayEn.innerHTML = valueEn;

                // Also if there's a unified public display based on current locale, update it
                const displayLocale = section.querySelector('.display-value-locale');
                if (displayLocale) {
                    const currentLocale = document.documentElement.lang || 'fr';
                    displayLocale.innerHTML = currentLocale === 'en' ? valueEn : valueFr;
                }

                // Update defaults
                inputFr.setAttribute('data-default-value', valueFr);
                inputEn.setAttribute('data-default-value', valueEn);

                this.cancelEdit(section);
                this.showSuccessNotification(fieldName);
            } else {
                alert('Erreur: ' + (result.error || 'Erreur inconnue'));
            }
        } catch (error) {
            console.error(error);
            alert('Erreur lors de la sauvegarde');
        } finally {
            this.setLoading(button, false);
        }
    }

    setLoading(button, isLoading) {
        if (isLoading) {
            button.disabled = true;
            button.setAttribute('data-original-text', button.innerHTML);
            button.innerHTML = '<span class="fa fa-spinner fa-spin"></span> Enregistrement...';
        } else {
            button.disabled = false;
            button.innerHTML = button.getAttribute('data-original-text');
        }
    }

    showSuccessNotification(fieldName) {
        // Simple visual confirmation toast or flash effect
        const notification = document.createElement('div');
        notification.className = 'profile-toast-notification';
        notification.innerHTML = '<span class="fa fa-check-circle"></span> Modifications enregistrées !';
        document.body.appendChild(notification);

        // Styling is handled in twigs custom stylesheets
        setTimeout(() => {
            notification.classList.add('show-toast');
        }, 100);

        setTimeout(() => {
            notification.classList.remove('show-toast');
            setTimeout(() => {
                notification.remove();
            }, 500);
        }, 3000);
    }
}
