let slides = document.querySelectorAll('.slide-container');
let benefit = 0;

function next(){
  slides[benefit].classList.remove('active');
  benefit = (benefit + 1) % slides.length;
  slides[benefit].classList.add('active');
}

function prev(){
  slides[benefit].classList.remove('active');
  benefit = (benefit - 1 + slides.length) % slides.length;
  slides[benefit].classList.add('active');
}

//setInterval(next, 20000);