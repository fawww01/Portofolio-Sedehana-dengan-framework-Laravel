// === NAVBAR SCROLL EFEK ===
window.addEventListener('scroll', function() {
  const navbar = document.querySelector('.custom-navbar');
  navbar.classList.toggle('scrolled', window.scrollY > 10);
});

// === EFEK BACKGROUND HERO MENGIKUTI KURSOR ===
const hero = document.querySelector('.hero');
if (hero) {
  hero.addEventListener('mousemove', (e) => {
    const x = (e.clientX / window.innerWidth) * 100;
    const y = (e.clientY / window.innerHeight) * 100;
    hero.style.setProperty('--x', `${x}%`);
    hero.style.setProperty('--y', `${y}%`);
  });
}

// === NAVBAR TRANSPARAN KETIKA MASUK BAGIAN SECTION ===
window.addEventListener('scroll', function() {
  const navbar = document.querySelector('.custom-navbar');
  const heroHeight = document.querySelector('#hero').offsetHeight;

  if (window.scrollY < heroHeight - 50) {
    navbar.classList.add('initial');
    navbar.classList.remove('scrolled');
  } else {
    navbar.classList.remove('initial');
    navbar.classList.add('scrolled');
  }
});

// === NAVBAR TRANSPARAN SAAT MASUK BAGIAN ABOUT/SKILLS/CONTACT ===
const navbar = document.querySelector(".navbar");
const sections = document.querySelectorAll("#about, #skills, #contact");

window.addEventListener("scroll", () => {
  let scrollPos = window.scrollY + navbar.offsetHeight;
  let isInSection = false;

  sections.forEach(section => {
    if (scrollPos >= section.offsetTop && scrollPos < section.offsetTop + section.offsetHeight) {
      isInSection = true;
    }
  });

  if (isInSection) {
    navbar.classList.add("transparent");
  } else {
    navbar.classList.remove("transparent");
  }
});

// === DARK/LIGHT MODE ABOUT SECTION ===
const toggleButton = document.getElementById("toggleMode");
const aboutSection = document.querySelector(".about-section");

const body = document.body;

// Cek mode tersimpan sebelumnya
if (localStorage.getItem("mode") === "dark") {
  body.classList.add("dark-mode");
  toggleButton.textContent = "☀️ Siang";
}

// Klik tombol mode
toggleButton.addEventListener("click", () => {
  body.classList.toggle("dark-mode");

  if (body.classList.contains("dark-mode")) {
    toggleButton.textContent = "☀️ Siang";
    localStorage.setItem("mode", "dark");
  } else {
    toggleButton.textContent = "🌙 Malam";
    localStorage.setItem("mode", "light");
  }
});


if (toggleButton && aboutSection) {
  // Ambil preferensi dari localStorage
  if (localStorage.getItem("aboutMode") === "light") {
    aboutSection.classList.add("light");
    toggleButton.textContent = "🌞 Siang";
  } else {
    aboutSection.classList.add("dark");
    toggleButton.textContent = "🌙 Malam";
  }

  toggleButton.addEventListener("click", () => {
    aboutSection.classList.toggle("light");
    aboutSection.classList.toggle("dark");
    const isLight = aboutSection.classList.contains("light");
    toggleButton.textContent = isLight ? "🌞 Siang" : "🌙 Malam";
    localStorage.setItem("aboutMode", isLight ? "light" : "dark");
  });
}

document.addEventListener("DOMContentLoaded", function () {
  const navbar = document.querySelector(".custom-navbar");

  window.addEventListener("scroll", function () {
    if (window.scrollY > 50) {
      navbar.classList.add("scrolled");
    } else {
      navbar.classList.remove("scrolled");
    }
  });
});

  window.addEventListener('scroll', reveal);

  function reveal() {
    const reveals = document.querySelectorAll('.reveal');
    for (let i = 0; i < reveals.length; i++) {
      const windowHeight = window.innerHeight;
      const elementTop = reveals[i].getBoundingClientRect().top;
      const revealPoint = 150; // jarak sebelum animasi muncul

      if (elementTop < windowHeight - revealPoint) {
        reveals[i].classList.add('active');
      } else {
        reveals[i].classList.remove('active');
      }
    }
  }
