//Binding general Events for menu behaviour
jQuery(document).ready(function () {

    //Preloading for performance reason. Here the complete page will be rendered
    //as a screenshot and the image will be blurred after rendering
    BlurryMenu.preloadMenu();

    //Just close the menu when window gets resized to avoid some display bugs
    $(window).resize(function () {
        // BlurryMenu.closeMenu();
    });

    //Click on everything closes the menu except clicks on the menu itself
    $(document).bind('click touchend', function (e) 
	{
		// alert($(e.target));
        if ($(e.target).closest('#menu').length === 0 && $(e.target).closest('#loginboxpop').length === 0  && $(e.target).closest('.apprise').length === 0 && $(e.target).closest('.apprise-overlay').length === 0) 
		{
            // alert(1);
			BlurryMenu.closeMenu();
			jQuery(function($){ powerinstance = new Powerlistmenu({menuid: 'powermenu1'})});
        }
		
		/* if ($(e.target).closest('.login').length === 0 && $(e.target).closest('.user_data').length === 0 ) 
		{
			if($('#login_frm').is(':visible'))
			{
				$('#login_frm').hide();
				$('.login').removeClass('active');				
			}
			
			if($('#wishbox_frm').is(':visible'))
			{
				$('#wishbox_frm').hide();
				$('.favoritos').removeClass('active');				
			}
			
			if($('#cartbox_frm').is(':visible'))
			{
				$('#cartbox_frm').hide();
				$('.carrinho').removeClass('active');				
			}
        } */
    });
});

//BlurryMenu action
var BlurryMenu = function () {

    //configure the menu style
    self.menuWidth = 280;
    self.animationDuration = 500;
    self.animationStyle = "easeOutQuart";
    self.blurStrength = 16;

    //checkvar for the displaying state
    self.menuOpened = false;

    return {
        //animate closing the menu and the menu content
        closeMenu: function () {
            if (self.menuOpened) 
			{
                $("#menu").animate({
                    width: 0

                }, {
                    duration: self.animationDuration,
                    specialEasing: {
                        width: self.animationStyle
                    }
                });

                $("#menu-content").animate({
                    width: 0
                }, {
                    duration: self.animationDuration,
                    specialEasing: {
                        width: self.animationStyle
                    },
                    complete: function () {
                        $("#menu-content").css("position", "relative");
                        self.menuOpened = false;
                    }
                });
				self.menuOpened = false;
            }
        },
        //preloading, save page to canvas to image to blurred image
        preloadMenu: function () {},
        //animate opening the menu and the menu content
        openMenu: function (t) 
		{
            // console.log(self.menuOpened);
			if (!self.menuOpened) 
			{
                $("#menu-content").css("position", "fixed");
                $("#menu-content").css("width", 0);
                $("#menu").height($(document).height());

                $("#menu-content").animate(
				{
                    width: self.menuWidth
                }, 
				{
                    duration: self.animationDuration,
                    specialEasing: 
					{
                        width: self.animationStyle
                    }

                });

                $("#menu").animate(
				{
                    width: self.menuWidth
                }, 
				{
                    duration: self.animationDuration,
                    specialEasing: 
					{
                        width: self.animationStyle
                    },
                    complete: function () 
					{
						// se clicar no botao da pesquisa fazemos focus na caixa de texto da pesquisa dentro do menu
						if(t==1) $("#pesquisa-mobile").focus();
						// alert(t);
                        self.menuOpened = true;
                    }
                });
            }
        }
    };

}();