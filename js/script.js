// VARIABLES
    const inputLoginUser = document.querySelector(".loginUser");
    const inputLoginMDP = document.querySelector(".loginMDP");
    const btnSeConnecter = document.querySelector(".loginBtnSubmit");
    const date = document.querySelector("#dateEtHeure");


// TRAITEMENT
    // Date et heure en temps réel
    function actualiser(){
        date.textContent = new Date().toLocaleString();
    };
    actualiser();
    setInterval(actualiser, 1000);
