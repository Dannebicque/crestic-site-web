/* stimulusFetch: 'eager' */
import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['form', 'input', 'page', 'clear'];
    static values = { delay: Number };

    connect() {
        this.timeout = null;
        this.syncClearButton();
    }

    queueSubmit() {
        this.pageTarget.value = '1';
        this.syncClearButton();

        window.clearTimeout(this.timeout);
        this.timeout = window.setTimeout(() => this.submit(), this.hasDelayValue ? this.delayValue : 250);
    }

    clear(event) {
        event.preventDefault();
        this.inputTarget.value = '';
        this.pageTarget.value = '1';
        this.syncClearButton();
        this.submit();
        this.inputTarget.focus();
    }

    submit() {
        if (typeof this.formTarget.requestSubmit === 'function') {
            this.formTarget.requestSubmit();
            return;
        }

        this.formTarget.submit();
    }

    syncClearButton() {
        if (!this.hasClearTarget) {
            return;
        }

        const hasQuery = this.inputTarget.value.trim() !== '';
        this.clearTarget.classList.toggle('d-none', !hasQuery);
    }
}
