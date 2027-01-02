// VARIABLES
    const inputLoginUser = document.querySelector(".loginUser");
    const inputLoginMDP = document.querySelector(".loginMDP");
    const btnSeConnecter = document.querySelector(".loginBtnSubmit");
    
    const date = document.querySelector("#dateEtHeure");
    
    const sousMenuCalc = document.querySelector(".menuCalc");





// TRAITEMENT
    // Sous menu onglet Calculatrice
    sousMenuCalc.addEventListener("click", (e) => {
        sousMenuCalc.classList.toggle("sousMenuVisible");
    });


    // Date et heure en temps réel
    function actualiser(){
        date.textContent = new Date().toLocaleString();
    };
    actualiser();
    setInterval(actualiser, 1000);
