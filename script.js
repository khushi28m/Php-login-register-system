const wrapper = document.querySelector('.wrapper');
const loginlink = document.querySelector('.login-link');
const registerlink = document.querySelector('.register-link');
const btn1Popup = document.querySelector('.btn1login-popup');

registerlink.addEventListener('click', ()=> {
    wrapper.classList.add('active');
});

loginlink.addEventListener('click', ()=> {
    wrapper.classList.remove('active');
});

btn1Popup.addEventListener('click', ()=> {
    wrapper.classList.add('active-popup');
});