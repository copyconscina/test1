// dashboard.js — small UX touches
document.addEventListener('click', function(e){
  if(e.target.matches('.nav-item')){
    document.querySelectorAll('.nav-item').forEach(i=>i.classList.remove('active'));
    e.target.classList.add('active');
  }
});

// Quick Add Slide Panel
const openBtn = document.getElementById("openAdd");
const closeBtn = document.getElementById("closeAdd");
const overlay = document.getElementById("overlay");
const panel   = document.getElementById("addPanel");

const sidebar = document.querySelector(".sidebar") || null;

function openPanel(){
  panel.classList.remove("hidden");
  overlay.classList.remove("hidden");
  if (sidebar) sidebar.classList.add("hide");
  document.body.style.overflow = "hidden";
}

function closePanel(){
  panel.classList.add("hidden");
  overlay.classList.add("hidden");
  if (sidebar) sidebar.classList.remove("hide");
  document.body.style.overflow = "auto";
}

console.log("Dashboard JS Loaded ✔");
openBtn.addEventListener("click", openPanel);
closeBtn.addEventListener("click", closePanel);
overlay.addEventListener("click", closePanel);
