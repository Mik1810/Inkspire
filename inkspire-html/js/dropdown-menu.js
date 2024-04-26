let dropdown = document.querySelector('.dropdown-menu');
let shop_button = document.querySelector('#shop-button');
let timeout;

shop_button.addEventListener('mouseover', () => {
    clearTimeout(timeout); 
    dropdown.style.display = "block";
});

shop_button.addEventListener('mouseleave', () => {
    startTimeout();
});

dropdown.addEventListener("mouseover", () =>{
    clearTimeout(timeout); 
});

dropdown.addEventListener("mouseleave", () => {
    startTimeout();
});

function startTimeout() {
    timeout = setTimeout(() => {
        dropdown.style.display = "none";
    }, 1000);
}
