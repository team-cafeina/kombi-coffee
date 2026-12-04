
const imagens = document.querySelectorAll(".slider img");

let imagemAtual = 0;


imagens.forEach((imagem) => {
    imagem.style.display = "none";
});


imagens[imagemAtual].style.display = "block";


function trocarImagem() {

  
    imagens[imagemAtual].style.display = "none";


    imagemAtual++;


    if (imagemAtual >= imagens.length) {
        imagemAtual = 0;
    }


    imagens[imagemAtual].style.display = "block";
}

setInterval(trocarImagem, 4000);
