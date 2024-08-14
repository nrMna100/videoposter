import './bootstrap';
import { Fancybox } from "@fancyapps/ui";
import "@fancyapps/ui/dist/fancybox/fancybox.css";

document.addEventListener('DOMContentLoaded', () => {
    Fancybox.bind('[data-fancybox]');
});
document.addEventListener('turbo:load', () => {
    Fancybox.bind('[data-fancybox]');
})
