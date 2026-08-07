$(function(){
    // Défilement fluide vers l'ancre au clic sur un lien du menu ou du footer
    $(".navbar a, footer a").on("click",function(event){
        event.preventDefault();
        var hash = this.hash;
        $("body,html").animate({scrollTop: $(hash).offset().top}, 900, function(){window.location.hash=hash;})

    });

    // Envoi du formulaire de contact en AJAX vers php/contact.php, sans recharger la page
    $("#contact-form").submit(function(e){
        e.preventDefault();
        $(".comments").empty();
        var postdata=$("#contact-form").serialize();
        $.ajax({
            type: 'POST',
            url: 'php/contact.php',
            data: postdata,
            dataType: 'json',
            success: function(result){
                if(result.isSuccess){
                    // Formulaire valide : message envoyé, on affiche le remerciement et on vide les champs
                    $("#contact-form").append("<p class='thank-you'>Votre message a bien été envoyé. Merci de m'avoir contacté.</p>");
                    $("#contact-form")[0].reset();
                }else{
                    // Formulaire invalide : on affiche les erreurs renvoyées par contact.php sous chaque champ
                    $("#firstname + .comments").html(result.firstnameError);
                    $("#name + .comments").html(result.nameError);
                    $("#email + .comments").html(result.emailError);
                    $("#message + .comments").html(result.messageError);
                }
            }
        })
    });


})