// JS: Alternar modo noturno e buscar nomes
document.addEventListener("DOMContentLoaded", function () {
    const toggle = document.getElementById("modo-noturno");
    const inputBusca = document.getElementById("busca");

    if (toggle) {
        toggle.addEventListener("click", () => {
            document.body.classList.toggle("dark");
        });
    }

    if (inputBusca) {
        inputBusca.addEventListener("keyup", function () {
            const termo = inputBusca.value.toLowerCase();
            const itens = document.querySelectorAll(".idoso");

            itens.forEach(function (el) {
                const texto = el.textContent.toLowerCase();
                el.style.display = texto.includes(termo) ? "block" : "none";
            });
        });
    }
});
