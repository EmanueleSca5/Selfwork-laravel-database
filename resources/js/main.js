

document.addEventListener("DOMContentLoaded" , function(){
    document.querySelectorAll(".like").forEach(function(button){
        button.addEventListener("click" , function(){

            if(this.dataset.logged === "false"){
                window.location.href = document.body.dataset.loginUrl + "?message=Per mettere like devi prima accedere!";
                return
            }

            const url = this.dataset.url;
            const postId = this.dataset.postId;
            const btn = this;
            
            fetch(url, {
                method: 'POST',   // stesso metodo del form
                headers: {
                    // Il token di sicurezza che Laravel richiede
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
            })// "Quando il server risponde, leggi la risposta come JSON"
             .then(response => response.json()) // leggi la risposta
            .then(data => {

                // Aggiorna il numero di like
                document.querySelector('.likes-count-' + postId).textContent = data.likes_count;

                // Cambia il cuore
                const icon = btn.querySelector('i');
                if (data.liked) {
                    // Metti like → cuore pieno rosso
                    icon.classList.remove('fa-regular');
                    icon.classList.add('fa-solid', 'text-danger');
                } else {
                    // Togli like → cuore vuoto
                    icon.classList.remove('fa-solid', 'text-danger');
                    icon.classList.add('fa-regular');
                }
            });
        });
    });
});
            
