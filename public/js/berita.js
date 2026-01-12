document.addEventListener("DOMContentLoaded", () => {

    /* =========================
       1) TAB BERITA / ARTIKEL
    ========================== */
    const buttons = document.querySelectorAll(".tab-btn");
    const contents = document.querySelectorAll(".tab-content");

    buttons.forEach(btn => {
        btn.addEventListener("click", () => {
            buttons.forEach(b => b.classList.remove("active"));
            btn.classList.add("active");

            contents.forEach(c => c.classList.remove("active"));

            const target = document.getElementById(btn.dataset.tab);
            if (target) target.classList.add("active");
        });
    });


    /* =========================
       2) MODAL DETAIL BERITA
    ========================== */
    const modal = document.getElementById("newsModal");
    const closeBtn = document.getElementById("closeModal");
    const overlay = document.querySelector(".news-modal-overlay");

    // kalau modal ga ada di halaman, stop biar ga error
    if (!modal || !closeBtn || !overlay) return;

    const modalImg = document.getElementById("modalImg");
    const modalDate = document.getElementById("modalDate");
    const modalTitle = document.getElementById("modalTitle");
    const modalText = document.getElementById("modalText");

    // OPEN MODAL
    document.querySelectorAll(".open-modal").forEach(card => {
        card.addEventListener("click", (e) => {
            e.preventDefault();

            modalImg.src = card.dataset.img;
            modalDate.textContent = card.dataset.date;
            modalTitle.textContent = card.dataset.title;

            // supaya content bisa HTML (kalau kamu pakai <p> di dataset)
            modalText.innerHTML = card.dataset.text;

            modal.classList.add("active");
            document.body.style.overflow = "hidden";
        });
    });

    // CLOSE MODAL
    function closeModal() {
        modal.classList.remove("active");
        document.body.style.overflow = "";
    }

    closeBtn.addEventListener("click", closeModal);
    overlay.addEventListener("click", closeModal);

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") closeModal();
    });

});
