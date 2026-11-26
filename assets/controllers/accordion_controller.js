/* stimulusFetch: 'eager' */
import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    toggle(event) {
        event.preventDefault();
        const item = event.currentTarget.closest('.accordion-item');
        item.classList.toggle('active');
    }
}
