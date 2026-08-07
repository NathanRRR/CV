// Copié depuis le script du site racine. Cette page n'a pas de ".navbar" ni de
// "#contact-form", mais son footer a bien un lien "footer a" (retour en haut de page),
// donc seul le premier gestionnaire ci-dessous s'applique ici.
$(function(){
    // Défilement fluide vers l'ancre au clic sur un lien du menu ou du footer
    $(".navbar a, footer a").on("click",function(event){
        event.preventDefault();
        var hash = this.hash;
        $("body,html").animate({scrollTop: $(hash).offset().top}, 900, function(){window.location.hash=hash;})

    });

    // Envoi du formulaire de contact en AJAX (inutilisé sur cette page)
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
                    $("#contact-form").append("<p class='thank-you'>Votre message a bien été envoyé. Merci de m'avoir contacté.</p>");
                    $("#contact-form")[0].reset();
                }else{
                    $("#firstname + .comments").html(result.firstnameError);
                    $("#name + .comments").html(result.nameError);
                    $("#email + .comments").html(result.emailError);
                    $("#message + .comments").html(result.messageError);
                }
            }
        })
    });
    
    
})