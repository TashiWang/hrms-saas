function loadScript(src) {
    const script = document.createElement('script');
    script.src = src;
    script.defer = true;
    document.head.appendChild(script);
}

if (
    document.querySelector("[toast-list]") ||
    document.querySelector("[data-choices]") ||
    document.querySelector("[data-provider]")
) {
    loadScript("https://cdn.jsdelivr.net/npm/toastify-js");
    loadScript("/assets/libs/flatpickr/flatpickr.min.js");
}