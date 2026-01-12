document.addEventListener("DOMContentLoaded", () => {
    const dropdowns = document.querySelectorAll(".dropdown");

    dropdowns.forEach(dropdown => {
        const trigger = dropdown.querySelector("a");

        // BUKA DROPDOWN (tap / click)
        trigger.addEventListener("pointerdown", e => {
            e.preventDefault();
            e.stopPropagation();

            // tutup dropdown lain
            dropdowns.forEach(d => {
                if (d !== dropdown) d.classList.remove("active");
            });

            dropdown.classList.toggle("active");
        });
    });

    // TUTUP KETIKA KLIK DI LUAR
    document.addEventListener("click", e => {
        if (!e.target.closest(".dropdown")) {
            dropdowns.forEach(d => d.classList.remove("active"));
        }
    });
});
