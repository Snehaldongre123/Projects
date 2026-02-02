var tl = gsap.timeline({
  scrollTrigger: {
    trigger: ".two",
    start: "0% 95%",
    end: "50% 50%",
    scrub: true,
    //markers: true
  }
});


tl.to("#poster", {
  top: "115%",
  left: "16%",
}, 'anim')
tl.to("#broom", {
  top: "110%",
  left: "5%",
}, 'anim')
tl.to("#snake", {
  rotate: "360deg",
  top: "147%",
  left: "30%",
}, 'anim')
tl.to("#dobby", {
  top: "140%",
  left: "16%",
}, 'anim')
tl.to("#fly", {
  rotate: "360deg",
  top: "105%",
  left: "15%",
}, 'anim')
tl.to("#ron", {
  top: "160%",
  left: "75%",
}, 'anim')


var tl2 = gsap.timeline({
  scrollTrigger: {
    trigger: ".three",
    start: "0% 95%",
    end: "50% 50%",
    scrub: true,
    //markers: true
  }
})

tl2.from("#Snitch", { rotate: "360deg", top: "90%", left: "-50%" }, 'anim')
  .from("#weasley", { rotate: "360deg", top: "90%", left: "50%" }, 'anim')
  .fromTo("#dobby",
    { top: "140%", left: "16%", scale: 1.2 }, // Start from last known position & size
    { top: "220%", left: "45%", scale: 2 }, // Move Dobby **higher** & **center**
    'anim'
  );


