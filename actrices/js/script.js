// Menu accordéon "avant/après" : au survol/clic, un item s'élargit pour révéler
// son image couleur par-dessus l'image noir et blanc, les autres se replient.
$(function(){
    var $mainMenuItems = $("#main-menu ul").children("li");
    var totalMainMenuItems = $mainMenuItems.length;
    var openedIndex = 2; // item ouvert par défaut au chargement de la page

    // Point d'entrée : attache les événements puis ouvre l'item par défaut
    var init=function(){
        bindEvents();
        if(validation(openedIndex)){
            animateItem($mainMenuItems.eq(openedIndex),true,700);
        }
    };
    // Attache les interactions souris (clic + survol) sur chaque item du menu
    var bindEvents = function(){
        $mainMenuItems.children(".images").click(function(){
            var newIndex = $(this).parent().index();
            var $item = $mainMenuItems.eq(newIndex);
            checkAndAnimateItem(newIndex);

        })
        $(".button").hover(function () {
                // survol
                $(this).addClass("hovered");
            }, function () {
                // sortie
                $(this).removeClass("hovered");
            }
        );
        $(".button").click(function(){
            var newIndex = $(this).index();
            checkAndAnimateItem(newIndex);
        })
    }
    // Vérifie qu'un index d'item est bien dans les bornes du menu
    var validation = function(indexToCheck){
        return (indexToCheck>=0) && (indexToCheck<totalMainMenuItems)
    }
    // Ouvre (toOpen=true) ou referme un item en animant sa largeur et la position de son image couleur
    var animateItem = function($item, toOpen, speed){
        var $colorImage = $item.find(".color");
        var itemParam = toOpen ? {width:"420px"} : {width:"140px"}
        var colorImageParam = toOpen ? {left:"0px"} : {left:"140px"}

        $colorImage.animate(colorImageParam,speed);
        $item.animate(itemParam,speed);
    };
    // Referme l'item actuellement ouvert et ouvre le nouveau (sauf si c'est le même : dans ce cas on referme juste)
    var checkAndAnimateItem = function(indexToCheckAndAnimate){
        if(openedIndex==indexToCheckAndAnimate){
            animateItem($mainMenuItems.eq(indexToCheckAndAnimate),false,250);
            openedIndex=-1
        }else{
            if(validation(indexToCheckAndAnimate)){
                animateItem($mainMenuItems.eq(openedIndex),false,250);
                openedIndex=indexToCheckAndAnimate;
                animateItem($mainMenuItems.eq(openedIndex),true,250);
            }
        };
    }
    init()
});