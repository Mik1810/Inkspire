document.addEventListener("DOMContentLoaded", () => {
    const logged_in= document.querySelector('#logged-in');
    if(logged_in.innerText === "Login") {
        logged_in.parentElement.href = "login.php";
    } else {
        logged_in.parentElement.href = "account.php";
    }
});