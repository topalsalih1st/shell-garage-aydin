import './bootstrap';
import $ from 'jquery';
import feather from 'feather-icons';

// Bunları pencereye (window) tanıt ki diğer dosyalardan erişilebilsin
window.$ = window.jQuery = $;
window.feather = feather;

// Diğer dosyalarını çağır
import './custom';
import './panel-list-item-delete';

// Sayfa yüklendiğinde ikonları ve diğer JS tetikleyicilerini çalıştır
$(document).ready(function() {
    feather.replace();
});