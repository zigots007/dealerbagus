(function($) {
    $(document).ready(function() {
        const $mobileMenu = $('#mobile-menu');
        const $menuOverlay = $('#menu-overlay');
        const $menuTrigger = $('#menu-toggle');

        // Show mobile menu and overlay
        $menuTrigger.on('click', function() {
            $mobileMenu.removeClass('translate-x-full'); // Slide menu in
            $menuOverlay.removeClass('hidden');          // Show overlay
        });

        // Hide mobile menu and overlay
        $menuOverlay.on('click', function() {
            $mobileMenu.addClass('translate-x-full');    // Slide menu out
            $menuOverlay.addClass('hidden');             // Hide overlay
        });

        $('.menu-item.has-submenu > a').on('click', function (e) {
            // Prevent the link from being followed
            e.preventDefault();
     
            // Prevent the event from propagating to parent elements
            e.stopPropagation();
    
            // Toggle the 'open' class to show/hide the submenu
            $(this).parent().toggleClass('open');
    
            // Close other submenus if they are open
            $('.menu-item').not($(this).parent()).removeClass('open');
        });
    
        // Close the submenu if clicked outside
        $(document).on('click', function () {
            $('.menu-item').removeClass('open');
        });
    
        // Prevent the click event on the menu itself from propagating
        $('.menu-item.has-submenu').on('click', function (e) {
            e.stopPropagation();
        });
    });
})(jQuery);
