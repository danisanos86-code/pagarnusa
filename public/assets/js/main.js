(function () {

    /*=====================================
    Sticky
    ======================================= */
    window.onscroll = function () {
        var header_navbar = document.querySelector(".navbar-area");
        var sticky = header_navbar.offsetTop;

        if (window.pageYOffset > sticky) {
            header_navbar.classList.add("sticky");
        } else {
            header_navbar.classList.remove("sticky");
        }



        // show or hide the back-top-top button
        var backToTo = document.querySelector(".scroll-top");
        if (document.body.scrollTop > 50 || document.documentElement.scrollTop > 50) {
            backToTo.style.display = "flex";
        } else {
            backToTo.style.display = "none";
        }
    };

	// section menu active
	function onScroll(event) {
		var sections = document.querySelectorAll('.page-scroll');
		var scrollPos = window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop;

		for (var i = 0; i < sections.length; i++) {
			var currLink = sections[i];
			var val = currLink.getAttribute('href');
			if (!val || !val.startsWith('#') || val.length < 2) {
				continue;
			}
			var refElement = document.querySelector(val);
			if (!refElement) {
				continue;
			}
			var scrollTopMinus = scrollPos + 90;
			if (refElement.offsetTop <= scrollTopMinus && (refElement.offsetTop + refElement.offsetHeight > scrollTopMinus)) {
				sections.forEach(function (item) { item.classList.remove('active'); });
				currLink.classList.add('active');
			} else {
				currLink.classList.remove('active');
			}
		}
	};

    window.document.addEventListener('scroll', onScroll);
    
    // for menu scroll 
    var pageLink = document.querySelectorAll('.page-scroll');

    pageLink.forEach(elem => {
        elem.addEventListener('click', e => {
            var targetSelector = elem.getAttribute('href');
            if (!targetSelector || !targetSelector.startsWith('#') || targetSelector.length < 2) {
                return;
            }
            var targetEl = document.querySelector(targetSelector);
            if (!targetEl) {
                return;
            }
            e.preventDefault();
            targetEl.scrollIntoView({
                behavior: 'smooth',
                block: 'start',
            });
        });
    });

    "use strict";

}) ();
