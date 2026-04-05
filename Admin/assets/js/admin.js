// TAB SWITCH
document.querySelectorAll(".tab-btn").forEach(btn=>{
  btn.addEventListener("click", function(){
    document.querySelectorAll(".tab-btn").forEach(b=>b.classList.remove("active"));
    document.querySelectorAll(".tab-content").forEach(c=>c.classList.remove("active"));

    this.classList.add("active");
    document.getElementById(this.dataset.tab).classList.add("active");
  });
});

// LOAD DATA
function loadMountains(){
  let island = document.getElementById("filterIsland").value;
  let province = document.getElementById("filterProvince").value;

  fetch(`get_mountains.php?island=${island}&province=${province}`)
    .then(res=>res.text())
    .then(data=>{
      document.getElementById("mountainTable").innerHTML = data;
    });
}

// TOGGLE POPULER
function togglePopular(id){
  fetch("toggle_popular.php",{
    method:"POST",
    headers:{"Content-Type":"application/x-www-form-urlencoded"},
    body:"id="+id
  })
  .then(res=>res.text())
  .then(()=>{
    loadMountains();
  });
}

window.onload = loadMountains;