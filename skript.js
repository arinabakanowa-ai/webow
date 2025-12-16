
let modal = document.querySelector(".reg-modal");
let btn_reg = document.querySelector(".btn-reg");
let span = document.querySelector(".reg-modal__close");

btn_reg.addEventListener("click", () => {
    modal.classList.add("show-modal");
});

span.addEventListener("click", () => {
    modal.classList.remove("show-modal");
});