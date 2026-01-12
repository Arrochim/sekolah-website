document.addEventListener("DOMContentLoaded", function () {

    const buttons = document.querySelectorAll(".galeri-menu button");
    const grid = document.getElementById("galeriGrid");

    // ===== MODAL =====
    const modal = document.getElementById("imageModal");
    const modalImg = document.getElementById("modalImg");
    const closeBtn = document.querySelector(".image-modal .close");

    closeBtn.addEventListener("click", () => {
        modal.classList.remove("active");
    });

    modal.addEventListener("click", (e) => {
        if (e.target === modal) {
            modal.classList.remove("active");
        }
    });

    // ===== DATA GAMBAR =====
    const images = {
        eksterior: [
            "images/galeri/eksterior/1.jpeg",
            "images/galeri/eksterior/2.jpg",
            "images/galeri/eksterior/3.jpg",
            "images/galeri/eksterior/4.jpg",
            "images/galeri/eksterior/5.jpg",
            "images/galeri/eksterior/6.jpg",
            "images/galeri/eksterior/7.jpeg",
            "images/galeri/eksterior/8.jpg",
            "images/galeri/eksterior/9.jpg",
            "images/galeri/eksterior/10.jpg",
            "images/galeri/eksterior/11.jpg",
            "images/galeri/eksterior/12.jpg",
        ],
        asrama: [
            "images/galeri/asrama/1.jpeg",
            "images/galeri/asrama/2.jpeg",
            "images/galeri/asrama/3.jpeg",
            "images/galeri/asrama/4.jpeg",
            "images/galeri/asrama/5.jpeg",
            "images/galeri/asrama/6.jpeg",
            "images/galeri/asrama/7.jpeg",
            "images/galeri/asrama/8.jpeg",
             "images/galeri/asrama/9.jpeg",
            "images/galeri/asrama/10.jpg",
            "images/galeri/asrama/11.jpg",
            "images/galeri/asrama/12.jpg",
        ],
        kelas: [
            "images/galeri/kelas/1.jpeg",
            "images/galeri/kelas/2.jpg",
            "images/galeri/kelas/3.jpg",
            "images/galeri/kelas/4.jpg",
             "images/galeri/kelas/5.jpg",
            "images/galeri/kelas/6.jpg",
            "images/galeri/kelas/7.jpg", 
            "images/galeri/kelas/8.jpg",
            "images/galeri/kelas/9.jpg",
            "images/galeri/kelas/10.jpg",
             "images/galeri/kelas/11.jpg",
            "images/galeri/kelas/12.jpg"
        ],
        kolam: [
            "images/galeri/kolam/10.jpg",
            "images/galeri/kolam/11.jpg",
            "images/galeri/kolam/12.jpg",
            "images/galeri/kolam/1.jpg",
             "images/galeri/kolam/2.jpg",
            "images/galeri/kolam/3.jpg",
            "images/galeri/kolam/4.jpg",
            "images/galeri/kolam/5.jpg",
             "images/galeri/kolam/6.jpg",
            "images/galeri/kolam/7.jpg",
            "images/galeri/kolam/8.jpg",
            "images/galeri/kolam/9.jpg",
        ],
        lab: [
            "images/galeri/lab/1.jpg",
            "images/galeri/lab/2.jpg",
            "images/galeri/lab/3.jpg",
            "images/galeri/lab/4.jpg",
              "images/galeri/lab/5.jpg",
            "images/galeri/lab/6.jpg",
            "images/galeri/lab/7.jpg",
            "images/galeri/lab/8.jpg",
            "images/galeri/lab/9.jpg",

        ],
        masjid: [
              "images/galeri/masjid/1.jpg",
            "images/galeri/masjid/2.jpg",
            "images/galeri/masjid/3.jpg",
            "images/galeri/masjid/4.jpg",
             "images/galeri/masjid/5.jpg",
            "images/galeri/masjid/6.jpg",
            "images/galeri/masjid/7.jpg", 
            "images/galeri/masjid/8.jpg",
            "images/galeri/masjid/9.jpg",
            "images/galeri/masjid/10.jpg",
             "images/galeri/masjid/11.jpg",
            "images/galeri/masjid/12.jpg"
        ]
    };

    // ===== LOAD IMAGE =====
    function loadImages(category) {
        grid.innerHTML = "";

        images[category].forEach(src => {
            const wrapper = document.createElement("div");
            wrapper.classList.add("galeri-item");

            const img = document.createElement("img");
            img.src = "/" + src;
            img.alt = category;

            // CLICK → MODAL
            img.addEventListener("click", () => {
                modal.classList.add("active");
                modalImg.src = img.src;
            });

            wrapper.appendChild(img);
            grid.appendChild(wrapper);
        });
    }

    // ===== DEFAULT LOAD =====
    loadImages("eksterior");

    // ===== MENU CLICK =====
    buttons.forEach(btn => {
        btn.addEventListener("click", () => {
            buttons.forEach(b => b.classList.remove("active"));
            btn.classList.add("active");
            loadImages(btn.dataset.category);
        });
    });

});
