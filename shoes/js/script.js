let userBox = document.querySelector('.header .flex .account-box');

document.querySelector('#user-btn').onclick = () =>{
    userBox.classList.toggle('active');
    navbar.classList.remove('active');
}

let navbar = document.querySelector('.header .flex .navbar');

document.querySelector('#menu-btn').onclick = () =>{
    navbar.classList.toggle('active');
    userBox.classList.remove('active');
}

window.onscroll = () =>{
    userBox.classList.remove('active');
    navbar.classList.remove('active');
}

   const scrollBox = document.querySelector('.reviews-container');
   let scrollAmount = 0;
   setInterval(() => {
      scrollAmount += 300;
      if (scrollAmount >= scrollBox.scrollWidth - scrollBox.clientWidth) scrollAmount = 0;
      scrollBox.scrollTo({ left: scrollAmount, behavior: 'smooth' });
   }, 3000);
