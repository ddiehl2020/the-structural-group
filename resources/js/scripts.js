/* ========================================================================
   CHECK FOR IE 10 or 11
   ======================================================================== */

if (Function('/*@cc_on return document.documentMode===10@*/')()){
	document.documentElement.className+=' ie10';
} else if (!!navigator.userAgent.match(/Trident.*rv\:11\./)){
	document.documentElement.className+=' ie11';
} else {
	$('.browser-alert').remove();
}

if (/Edge\/\d./i.test(navigator.userAgent)){
	document.documentElement.className+=' ieEdge';
}





/* ========================================================================
   TOUCH DEVICE CONTROL
   ======================================================================== */

if ("ontouchstart" in document.documentElement){
	$('body').addClass('touch-device');
	document.addEventListener("touchstart", function(){}, true);
} else {
	$('body').addClass('no-touch-device');
}





/* ========================================================================
   SWIPERS
   ======================================================================== */

$('.hero-module').each(function (index) {
    var navigationVar = 's'+index;
    var paginationVar = 's'+index;
    $(this).find('.swiper-button').addClass(navigationVar);
    $(this).find('.swiper-pagination').addClass(paginationVar);
    var contentSwiper = new Swiper($(this).find('.swiper-container')[0], {
        effect: 'slide',
		slidesPerView: 'auto',
        speed: 600,
        loop: true,
        grabCursor: true,
		parallax: false,
		autoplay: {
			delay: 5000,
			disableOnInteraction: true,
		},
		pagination: {
			el: '.swiper-pagination.' + paginationVar,
			type: 'progressbar',
		},
        navigation: {
            nextEl: '.swiper-button-next.' + navigationVar,
            prevEl: '.swiper-button-prev.' + navigationVar,
        },
		on: {
			init: function(){
				var slideTotal = this.slides.length - this.loopedSlides*2;
				$('.hero-module__count--total').html('0' + slideTotal);
			},
			slideChange: function(){
				var slideCurrent = this.realIndex + 1;
				$('.hero-module__count--current').html('0' + slideCurrent);
			}
		}
    });
});

$('.values-module__wrapper').each(function (index) {
    var navigationVar = 's'+index;
    var paginationVar = 's'+index;
    $(this).find('.swiper-button').addClass(navigationVar);
    $(this).find('.swiper-pagination').addClass(paginationVar);
    var contentSwiper = new Swiper($(this).find('.swiper-container')[0], {
        effect: 'slide',
		slidesPerView: 'auto',
        speed: 600,
        loop: true,
        grabCursor: true,
		parallax: true,
		autoplay: {
			delay: 6000,
			disableOnInteraction: true,
		},
		pagination: {
			el: '.swiper-pagination.' + paginationVar,
			type: 'progressbar',
		},
        navigation: {
            nextEl: '.swiper-button-next.' + navigationVar,
            prevEl: '.swiper-button-prev.' + navigationVar,
        },
		on: {
			init: function(){
				var slideTotal = this.slides.length - this.loopedSlides*2;
				$('.values-module__count--total').html('0' + slideTotal);
			},
			slideChange: function(){
				var slideCurrent = this.realIndex + 1;
				$('.values-module__count--current').html('0' + slideCurrent);
			}
		}
    });
});

$('.featured-projects-module__swiper--copy').each(function (index) {
    var navigationVar = 's'+index;
    var paginationVar = 's'+index;
    $(this).siblings('.featured-projects-module__controls').find('.swiper-button').addClass(navigationVar);
    $(this).siblings('.featured-projects-module__controls').find('.swiper-pagination').addClass(paginationVar);
    var imageSwiper = new Swiper($(this).parent('.featured-projects-module__item-content').siblings('.featured-projects-module__item-image').find('.featured-projects-module__swiper--image')[0], {
        effect: 'slide',
		slidesPerView: 'auto',
        speed: 600,
        loop: true,
        grabCursor: false,
		parallax: false,
		autoplay: false,
    });
    var contentSwiper = new Swiper($(this)[0], {
        effect: 'slide',
		slidesPerView: 'auto',
        speed: 600,
        loop: true,
        grabCursor: true,
		parallax: false,
		autoplay: {
			delay: 5000,
			disableOnInteraction: true,
		},
        controller: {
            control: imageSwiper,
            by: 'slide',
        },
		pagination: {
			el: '.swiper-pagination.featured-projects-module__pagination.' + paginationVar,
			type: 'progressbar',
		},
        navigation: {
            nextEl: '.swiper-button-next.' + navigationVar,
            prevEl: '.swiper-button-prev.' + navigationVar,
        },
		on: {
			init: function(){
				var slideTotal = this.slides.length - this.loopedSlides*2;
				$('.featured-projects-module__count--total').html('0' + slideTotal);
			},
			slideChange: function(){
				var slideCurrent = this.realIndex + 1;
				$('.featured-projects-module__count--current').html('0' + slideCurrent);
			}
		}
    });
});

$('.highlight-module__swiper--copy').each(function (index) {
    var navigationVar = 's'+index;
    var paginationVar = 's'+index;
    $(this).siblings('.highlight-module__controls').find('.swiper-button').addClass(navigationVar);
    $(this).siblings('.highlight-module__controls').find('.swiper-pagination').addClass(paginationVar);
    var imageSwiper = new Swiper($(this).parent('.highlight-module__item-content').siblings('.highlight-module__item-image').find('.highlight-module__swiper--image')[0], {
        effect: 'slide',
		slidesPerView: 'auto',
        speed: 600,
        loop: true,
        grabCursor: false,
		parallax: false,
		autoplay: false,
    });
    var contentSwiper = new Swiper($(this)[0], {
        effect: 'slide',
		slidesPerView: 'auto',
        speed: 600,
        loop: true,
        grabCursor: true,
		parallax: false,
		autoplay: false,
        controller: {
            control: imageSwiper,
            by: 'slide',
        },
		pagination: {
			el: '.swiper-pagination.highlight-module__pagination.' + paginationVar,
			type: 'progressbar',
		},
        navigation: {
            nextEl: '.swiper-button-next.' + navigationVar,
            prevEl: '.swiper-button-prev.' + navigationVar,
        },
		on: {
			init: function(){
				var slideTotal = this.slides.length - this.loopedSlides*2;
				$('.highlight-module__count--total').html('0' + slideTotal);
			},
			slideChange: function(){
				var slideCurrent = this.realIndex + 1;
				$('.highlight-module__count--current').html('0' + slideCurrent);
			}
		}
    });
});
	
	
	
	
	
/* ========================================================================
   PARALLAX
   ======================================================================== */





/* ========================================================================
   HIDE HEADER / ANIMATION
   ======================================================================== */

var prev = 0;

$(window).on('scroll', function(){
    'use strict';
    var scrollTop = $(window).scrollTop();
    var windowHeight = $(window).height();
    var documentHeight = $(document).height();
    var bottomOfWindow = $(window).scrollTop() + $(window).height();
    

    /* HIDE/SCROLL HEADER
    ======================================================================== */

	if (documentHeight > windowHeight) {
		if ((scrollTop > 50) && (scrollTop + windowHeight < documentHeight - 150)) {
			$('.header').toggleClass('header--hide', scrollTop > prev);
		} else if (scrollTop + windowHeight >= documentHeight - 150) {
			$('.header').addClass('header--hide');
		} else {
			$('.header').removeClass('header--hide');
		}
	} else {
		$('.header--hide').removeClass('header--hide');
	}
    $('.header').toggleClass('header--scroll', scrollTop > 250);
    prev = scrollTop;
    

    /* ANIMATION
    ======================================================================== */
    
	$('.section, .block, .portfolio-grid-module__item, .news-grid-module__item, .accordion-module__item, .awards-module__item').each( function(){
		var windowWidth = $(window).innerWidth();
		var topOfObject = $(this).offset().top;
		if(windowWidth > 980){
			topOfObject = $(this).offset().top + 80;
		} else if ((windowWidth < 981) && (windowWidth > 760)) {
			topOfObject = $(this).offset().top + 60;
		} else {
			topOfObject = $(this).offset().top + 40;
		}
		if(bottomOfWindow > topOfObject){
			$(this).addClass('animate');
        } else {
			$('.section:first-child').addClass('animate');
        }
	});
	
	$('.portfolio-grid-module__item.animation, .news-grid-module__item.animation').each( function(){
		var windowWidth = $(window).innerWidth();
		var topOfObject = $(this).offset().top;
		if(windowWidth > 980){
			topOfObject = $(this).offset().top + 80;
		} else if ((windowWidth < 981) && (windowWidth > 760)) {
			topOfObject = $(this).offset().top + 60;
		} else {
			topOfObject = $(this).offset().top + 40;
		}
		if(bottomOfWindow > topOfObject){
			$(this).addClass('animate');
        }
	});
});






$(function(){
	
	
	
	
	
	/* ========================================================================
	   UNIVERSAL
   	   ======================================================================== */

        var device = 'mobile';
		var filterVal;
		if ( sessionStorage && sessionStorage.getItem("filTerm") ){
			filterVal = sessionStorage.getItem("filTerm");
		}  else {
			filterVal = "featured";
			sessionStorage.setItem("filTerm", filterVal);
		}
    
        function checkWindowWidth() {
			var windowWidth = $(window).innerWidth();
            $(window).trigger('scroll');

			if(windowWidth > 760){
				if(device == 'mobile'){
					$('.header').removeClass('header--open');
					$('.main-menu').show();
					$('.main-menu').removeClass('main-menu--open');
					$('.menu-item').removeClass('menu-item--current');
					$('.sub-menu__wrapper').removeClass('sub-menu__wrapper--open');
					$('.sub-menu__wrapper').stop().slideUp(0);
                    $('.main-menu__toggle-btn--close').removeClass('main-menu__toggle-btn--close');
                    $('html').removeClass('hidden');
					device = 'desktop';
				}
			} else {
				if(device == 'desktop'){
					$('.main-menu').hide();
					$('.main-menu').removeClass('main-menu--open');
					$('.menu-item').removeClass('menu-item--current');
					$('.sub-menu__wrapper').removeClass('sub-menu__wrapper--open');
					$('.sub-menu__wrapper').stop().slideUp(0);
					device = 'mobile';
				}
			}
        }

		$(window).resize(function(){
			checkWindowWidth();
            $(window).trigger('scroll');
            $('body').addClass('no-animation');
            setTimeout(function(){
                $('.no-animation').removeClass('no-animation');
            }, 200);

		});

        $(window).ready(function () {
			checkWindowWidth();
            $(window).trigger('scroll');
            objectFitVideos();
			$('.hero-module, .module').addClass('module--loaded');
        });


        /* FULLSCREEN IMAGE (IE FALLBACK)
		======================================================================== */
	
		var ua = window.navigator.userAgent;
		var msie = ua.indexOf("MSIE ");
	
		if (msie > 0 || !!navigator.userAgent.match(/Trident.*rv\:11\./) || /Edge\/\d./i.test(navigator.userAgent)){
			$('.full-bg').each(function () {
				var $container = $(this),
				imgUrl = $container.find('img').prop('src');
				if (imgUrl) {
					$container
					.css({'backgroundImage': 'url(' + imgUrl + ')','background-repeat':'no-repeat'})
					.addClass('compat-object-fit');
				}  
			});
		}
	
	
	
	
	
	/* ========================================================================
	   MAIN MENU
   	   ======================================================================== */
    
	function openMainMenu() {
		$('.header').addClass('header--open');
		$('.main-menu').stop().slideDown(300,'easeOutCubic');
		$('.main-menu').addClass('main-menu--open').scrollTop(0);
		$('.menu-item').removeClass('menu-item--current');
		$('.sub-menu__wrapper').removeClass('sub-menu__wrapper--open');
		$('.sub-menu__wrapper').stop().slideUp(0);
		$('.main-menu__toggle-btn').addClass('main-menu__toggle-btn--close');
		$('html').addClass('hidden');
	}

	function closeMainMenu() {
		$('.header').removeClass('header--open');
		$('.main-menu').stop().slideUp(200,'easeOutCubic');
		$('.main-menu').removeClass('main-menu--open');
		$('.main-menu__toggle-btn').removeClass('main-menu__toggle-btn--close');
		$('html').removeClass('hidden');
	}

	$('.touch-device .main-menu .main-menu__wrapper > .main-menu__list > .menu-item > a').on('click',function(e){
		sessionStorage.clear();
		if($(this).siblings('.sub-menu__wrapper').length) {
			e.preventDefault();
			if($(this).siblings('.sub-menu__wrapper').hasClass('sub-menu__wrapper--open')){
				$(this).parent('.menu-item').removeClass('menu-item--current');
				$(this).siblings('.sub-menu__wrapper').stop().slideUp(150,'easeOutCubic');
				$(this).siblings('.sub-menu__wrapper').removeClass('sub-menu__wrapper--open');
			} else {
				$(this).parent('.menu-item').addClass('menu-item--current');
				$(this).siblings('.sub-menu__wrapper').stop().slideDown(250,'easeOutCubic');
				$(this).siblings('.sub-menu__wrapper').addClass('sub-menu__wrapper--open');
			}
		}
	});

	$('.no-touch-device .main-menu .main-menu__wrapper > .main-menu__list > .menu-item').mouseenter(function(){
		if(device == 'desktop'){
			if($(this).children('.sub-menu__wrapper').length) {
				if($(this).children('.sub-menu__wrapper').hasClass('sub-menu__wrapper--open')){
					$(this).removeClass('menu-item--current');
					$(this).children('.sub-menu__wrapper').stop().slideUp(150,'easeOutCubic').removeClass('sub-menu__wrapper--open');
				} else {
					$(this).addClass('menu-item--current');
					$(this).children('.sub-menu__wrapper').stop().slideDown(250,'easeOutCubic').addClass('sub-menu__wrapper--open');
				}
			}
		}
	});

	$('.no-touch-device .main-menu .main-menu__wrapper > .main-menu__list > .menu-item > a').on('click',function(e){
		sessionStorage.clear();
		if(device == 'mobile'){
			e.preventDefault();
			if($(this).siblings('.sub-menu__wrapper').length) {
				if($(this).siblings('.sub-menu__wrapper').hasClass('sub-menu__wrapper--open')){
					$(this).parent('.menu-item').removeClass('menu-item--current');
					$(this).siblings('.sub-menu__wrapper').stop().slideUp(150,'easeOutCubic');
					$(this).siblings('.sub-menu__wrapper').removeClass('sub-menu__wrapper--open');
				} else {
					$(this).parent('.menu-item').addClass('menu-item--current');
					$(this).siblings('.sub-menu__wrapper').stop().slideDown(250,'easeOutCubic');
					$(this).siblings('.sub-menu__wrapper').addClass('sub-menu__wrapper--open');
				}
			}
		}
	});

	$('.no-touch-device .main-menu .main-menu__wrapper > .main-menu__list > .menu-item').mouseleave(function(){
		if(device == 'desktop'){
			$('.menu-item--current').removeClass('menu-item--current');
			$('.sub-menu__wrapper').stop().slideUp(150,'easeInOutCubic');
			$('.sub-menu__wrapper').removeClass('sub-menu__wrapper--open');
		}
	});
	
	$('.sub-menu__wrapper .menu-item > a, a.btn').on('click',function(){
		sessionStorage.clear();
	});

	$('.main-menu__toggle-btn').on('click',function(){
		if($(this).hasClass('main-menu__toggle-btn--close')){
			closeMainMenu();
		} else {
			openMainMenu();
		}
	});
	
	
	
	
	
	/* ========================================================================
	   ACCORDION
   	   ======================================================================== */
	
	$('.accordion-module__item-btn').on('click',function(e){
		e.preventDefault();
		if($(this).hasClass('accordion-module__item-btn--active')){
			$(this).removeClass('accordion-module__item-btn--active');
			$(this).siblings('.accordion-module__item-content').slideUp(800,'easeInOutExpo');
			$(this).siblings('.accordion-module__item-content').find('.accordion-module__item-copy').animate({opacity:0},800);
		} else {
			$(this).addClass('accordion-module__item-btn--active');
			$(this).siblings('.accordion-module__item-content').slideDown(800,'easeInOutExpo');
			$(this).siblings('.accordion-module__item-content').find('.accordion-module__item-copy').animate({opacity:1},800);
		}
	});
	
	
	
	
	
	/* ========================================================================
	   NEWS FILTER
   	   ======================================================================== */

	$('.section--news-grid .grid__filter-btn').on('click',function(e){
		e.preventDefault();
		var filter = $(this).attr('data-id');
		$('.grid__filter-btn--current').removeClass('grid__filter-btn--current');
		$(this).addClass('grid__filter-btn--current');
		$('.news-grid-module__item').removeClass('animate').hide();
        if(filter == 'recent'){
            $('.news-grid-module__item').addClass('animation').show();
        } else {
            $('.news-grid-module__item.' + filter).addClass('animation').show();
        }
        setTimeout(function(){
			$(window).trigger('scroll');
        }, 100);
	});
	
	
	
	
	
	/* ========================================================================
	   PORTFOLIO FILTER
   	   ======================================================================== */

	$('.grid__filter-item > .grid__filter-btn').on('click',function(e){
		e.preventDefault();
		if(!$(this).hasClass('grid__filter-btn--current')) {
			var filter = $(this).attr('data-id');
			if(device == 'mobile'){
				$('.grid__filter-item > .grid__filter-btn--current').siblings('.grid__sub-filter').slideUp(300);
			} else {
				$('.grid__filter-item > .grid__filter-btn--current').siblings('.grid__sub-filter').fadeOut(300);
			}
			$('.grid__filter-item > .grid__filter-btn--current').removeClass('grid__filter-btn--current');
			$(this).addClass('grid__filter-btn--current');
			$(this).siblings('.grid__sub-filter').find('.grid__filter-btn--current').removeClass('grid__filter-btn--current');
			$(this).siblings('.grid__sub-filter').find('.grid__filter-btn--all').addClass('grid__filter-btn--current');
			if(device == 'mobile'){
				$(this).siblings('.grid__sub-filter').css("display", "flex").hide().slideDown(300);
			} else {
				$(this).siblings('.grid__sub-filter').css("display", "flex").hide().fadeIn(300);
			}
			$('.portfolio-grid-module__item').removeClass('animate').hide();
			$('.portfolio-grid-module__item.' + filter).addClass('animation').show();
			setTimeout(function(){
				$(window).trigger('scroll');
			}, 100);
			filterVal = $(this).attr("data-id");
			sessionStorage.setItem("filTerm", filterVal);
			updateView();
		}
	});

	$('.grid__sub-filter-item > .grid__filter-btn').on('click',function(e){
		e.preventDefault();
		var filter = $(this).attr('data-id');
		$('.grid__sub-filter-item > .grid__filter-btn--current').removeClass('grid__filter-btn--current');
		$(this).addClass('grid__filter-btn--current');
		$('.portfolio-grid-module__item').removeClass('animate').hide();
		$('.portfolio-grid-module__item.' + filter).addClass('animation').show();
		setTimeout(function(){
			$(window).trigger('scroll');
		}, 100);
	});
	
	$('.grid__sub-filter').each(function() {
		if($(this).find('.grid__sub-filter-item').length == 1) {
			$(this).remove();
		}
	});

	function updateView(){
		$('.grid__filter-item > .grid__filter-btn[data-id="' + filterVal + '"]').trigger('click');
	}

	updateView();
	
	
	
	
	
	/* ========================================================================
	   MOBILE TAP/CLICK TRIGGER
   	   ======================================================================== */
	
	$('.touch-device a.btn, .touch-device .portfolio-grid-module__item, .touch-device .case-studies-module__item, .touch-device .team-module__item, .touch-device .news-grid-module__item-btn, .touch-device .more-projects__btn').on('click',function(e){
		e.preventDefault();
		var newUrl = $(this).attr('href');
		var newUrlTarget = $(this).attr('target');
		$(this).addClass('touch-active');
		setTimeout(function(){
			if(newUrlTarget == "_blank") {
				window.open(newUrl);
			} else {
				window.location = newUrl;
			}
		},400);
	});
	
	
	
	
	
	
	/* ========================================================================
	   FORMS
   	   ======================================================================== */
	
	$('.no-touch-device .form__item--file input[type=file]').mouseenter(function() {
		$(this).parent().siblings('.form__item--file-default').addClass('form__item--file-default-hover');
	}).mouseleave(function() {
		$(this).parent().siblings('.form__item--file-default').removeClass('form__item--file-default-hover');
	});
	
	$("input:file").change(function (){
		if ($(this).get(0).files.length > 0) {
			if($(this).val() != '') {
				$(this).parent().siblings('.form__item--file-default').css({'display':'none'});
				$(this).parent().siblings('.form__item--file-success').css({'display':'inline-block'});
				$(this).css({'pointer-events':'none'});
			}
		}
	});
	
	
	
	
	
});
