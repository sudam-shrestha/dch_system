
document.addEventListener("DOMContentLoaded", () => {
    function counter(id, start, end, duration) {
        let obj = document.getElementById(id);
        let startTime = null;

        function animate(timestamp) {
            if (!startTime) startTime = timestamp;
            const progress = Math.min((timestamp - startTime) / duration, 1);
            const current = Math.floor(progress * (end - start) + start);
            obj.textContent = current;

            if (progress < 1) {
                requestAnimationFrame(animate);
            }
        }

        requestAnimationFrame(animate);
    }

    counter("years-of-services", 0, 10, 2000);
    counter("secure-percent", 0, 99, 2000);
    counter("postive-review", 0, 1000, 2000);
    counter("rider-count", 0, 200, 2000);
});








