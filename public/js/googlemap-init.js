function loadQSUMap() {
    const mapContainer = document.getElementById("qsu-map");
    if (mapContainer) {
        mapContainer.innerHTML = `
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d3192.8494533477838!2d121.5302293644058!3d16.50376412203622!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sph!4v1756224744655!5m2!1sen!2sph" 
                width="100%" 
                height="100%" 
                style="border:0;" 
                allowfullscreen 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        `;
    }
}

document.addEventListener("DOMContentLoaded", loadQSUMap);

// Para gumana after back navigation
window.addEventListener("pageshow", function (event) {
    if (event.persisted) {
        loadQSUMap();
    }
});