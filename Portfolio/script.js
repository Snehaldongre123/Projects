function showDetails(projectName) {
    alert("You clicked on: " + projectName);
    console.log("Project clicked:", projectName);
}
const form = document.getElementById('contactForm');
const popup = document.getElementById('popup');

form.addEventListener('submit', function (e) {
    e.preventDefault();
    popup.classList.add('show');
    setTimeout(() => popup.classList.remove('show'), 2500);
    form.reset();
});



const navigationbar = document.querySelectorAll('.nav-list li');
const cube = document.querySelector('.box');
const sec = document.querySelectorAll('.section');


navigationbar.forEach((nav, idx) => {
    nav.addEventListener('click', () => {
        document.querySelector('.nav-list li.active').classList.remove('active');
        nav.classList.add('active');

        cube.style.transform = `rotateY(${idx * -90}deg)`;

        document.querySelector('.section.active').classList.remove('active');
        sec[idx].classList.add('active');

        const array = Array.from(sec);
        const arrSec = array.slice(1, -1);

        arrSec.forEach(arrSec => {
            if (arrSec.classList.contains('active')) {
                sec[4].classList.add('action-contact');
            }

        });
        if(sec[0].classList.contains('active')) {
            sec[4].classList.remove('action-contact');
        }


    });
});

