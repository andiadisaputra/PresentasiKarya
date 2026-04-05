document.addEventListener("DOMContentLoaded", () => {

  const input = document.getElementById("searchInput");
  const btn = document.getElementById("searchBtn");
  const msg = document.getElementById("searchMessage");

  if (!input || !btn) return;

  btn.addEventListener("click", () => {
    const keyword = input.value.trim();
    msg.textContent = "";

    if (keyword === "") {
      msg.textContent = "Masukkan kata kunci pencarian.";
      return;
    }

    fetch("api/search.php?q=" + encodeURIComponent(keyword))
      .then(res => res.json())
      .then(data => {

        if (data.type === "gunung") {
          window.location.href =
            "detail.php?id=" + data.id;
        }

        else if (data.type === "pulau") {
          window.location.href =
            "gunung.php?pulau=" + data.value;
        }

        else if (data.type === "provinsi") {
          window.location.href =
            "gunung.php?provinsi=" + data.value;
        }

        else {
          msg.textContent =
            "Data tidak ditemukan. Coba kata lain.";
        }

      })
      .catch(() => {
        msg.textContent =
          "Terjadi kesalahan. Coba lagi.";
      });
  });

});