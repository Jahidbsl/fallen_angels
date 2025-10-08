import './bootstrap';
import 'preline';
import './echo.js';

function initPreline() {
    if (window.HSStaticMethods) {
        window.HSStaticMethods.autoInit();
    }
}


document.addEventListener('livewire:load', initPreline);
document.addEventListener('livewire:navigated', initPreline);
document.addEventListener('livewire:update', initPreline);
