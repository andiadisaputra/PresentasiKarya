const grid = document.querySelector(".gunung-grid");

const searchInput = document.getElementById("search");
const pulauSelect = document.getElementById("pulau");
const provSelect  = document.getElementById("provinsi");
const tinggiSelect = document.getElementById("ketinggian");
const sortSelect  = document.getElementById("sort");


function isFilterEmpty() {
  return (
    searchInput.value === "" &&
    pulauSelect.value === "" &&
    provSelect.value === "" &&
    tinggiSelect.value === ""
  );
}

const form = document.querySelector(".filter-bar");

/*
  Ambil SEMUA input & select di filter
*/
const filters = document.querySelectorAll(
  ".filter-bar input, .filter-bar select"
);

/*
  Setiap filter berubah → submit form otomatis
*/
filters.forEach(el => {
  el.addEventListener("change", () => {
    form.submit();
  });
});
const provinsiData = {
  Jawa: ["Jawa Timur","Jawa Tengah","Jawa Barat","Banten","DIY"],
  Sulawesi: ["Sulawesi Selatan","Sulawesi Utara","Sulawesi Tengah"],
  Sumatera: ["Sumatera Barat","Sumatera Utara","Lampung"],
};

const pulau = document.getElementById("pulau");
const prov  = document.getElementById("provinsi");

pulau.addEventListener("change", () => {
  prov.innerHTML = `<option value="">Semua Provinsi</option>`;

  if (!provinsiData[pulau.value]) return;

  provinsiData[pulau.value].forEach(p => {
    prov.innerHTML += `<option value="${p}">${p}</option>`;
  });
});

// LOAD AWAL
filterData();
