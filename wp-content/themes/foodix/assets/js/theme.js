/*-----------------------------------------------------------------------------------

Template Name: Foodix - Fast Foods & Restaurants WordPress Theme
Author: Pixelfit
Version: 1.0

-----------------------------------------------------------------------------------*/

(function ($) {
    'use strict';

    /*====================================================
      FUNCTIONS
    ====================================================*/

    function mainMenu() {
        var navbarToggler = $('.navbar-toggler'),
            navMenu = $('.foodix-nav-menu'),
            closeIcon = $('.navbar-close');

        navbarToggler.on('click', function () {
            $(this).toggleClass('active');
            navMenu.toggleClass('menu-on');
        });

        closeIcon.on('click', function () {
            navMenu.removeClass('menu-on');
            navbarToggler.removeClass('active');
        });

        navMenu.find('li a').each(function () {
            if ($(this).next('ul').length && !$(this).children('.dd-trigger').length) {
                $(this).append('<span class="dd-trigger"><i class="far fa-angle-down"></i></span>');
            }
        });

        navMenu.on('click', '.dd-trigger', function (e) {
            e.preventDefault();
            $(this).toggleClass('sub-menu-open')
                .parent().next('ul').slideToggle(350)
                .parent().siblings().find('ul').slideUp();
        });
    }

    function stickyHeader() {
        $('.header-area').toggleClass('sticky', $(window).scrollTop() >= 100);
    }

    function backToTopToggle() {
        $('.back-to-top').toggle($(window).scrollTop() > 600);
    }

    /*================ SLIDERS =================*/

    function menu_slider_one_active() {
        $('.menu-slider-one').not('.slick-initialized').slick({
            autoplay: true,
            speed: 800,
            slidesToShow: 5,
            responsive: [
                { breakpoint: 1500, settings: { slidesToShow: 4 } },
                { breakpoint: 1200, settings: { slidesToShow: 3 } },
                { breakpoint: 991, settings: { slidesToShow: 2 } },
                { breakpoint: 575, settings: { slidesToShow: 1 } }
            ]
        });
    }

    function testimonial_slider_one() {
        $('.testimonial-slider-one').not('.slick-initialized').slick({
            dots: true,
            autoplay: true,
            slidesToShow: 3,
            responsive: [
                { breakpoint: 1200, settings: { slidesToShow: 2 } },
                { breakpoint: 767, settings: { slidesToShow: 1 } }
            ]
        });
    }

    function testimonial_slider_two() {
        $('.testimonial-slider-two').not('.slick-initialized').slick({
            dots: true,
            autoplay: true,
            slidesToShow: 2,
            responsive: [
                { breakpoint: 767, settings: { slidesToShow: 1 } }
            ]
        });
    }

    function testimonial_slider_three() {
        $('.testimonial-slider-three').not('.slick-initialized').slick({
            autoplay: true,
            slidesToShow: 4,
            responsive: [
                { breakpoint: 1200, settings: { slidesToShow: 3 } },
                { breakpoint: 991, settings: { slidesToShow: 2 } },
                { breakpoint: 575, settings: { slidesToShow: 1 } }
            ]
        });
    }

    function gallery_slider_one() {
        $('.gallery-slider-one').not('.slick-initialized').slick({
            autoplay: true,
            slidesToShow: 5,
            responsive: [
                { breakpoint: 1200, settings: { slidesToShow: 3 } },
                { breakpoint: 767, settings: { slidesToShow: 2 } },
                { breakpoint: 575, settings: { slidesToShow: 1 } }
            ]
        });
    }

    function gallery_slider_two() {
        $('.gallery-slider-two').not('.slick-initialized').slick({
            autoplay: true,
            slidesToShow: 3,
            responsive: [
                { breakpoint: 767, settings: { slidesToShow: 2 } },
                { breakpoint: 575, settings: { slidesToShow: 1 } }
            ]
        });
    }

    function instagram_slider_one() {
        $('.instagram-slider-one').not('.slick-initialized').slick({
            autoplay: true,
            slidesToShow: 6,
            responsive: [
                { breakpoint: 1200, settings: { slidesToShow: 4 } },
                { breakpoint: 767, settings: { slidesToShow: 2 } }
            ]
        });
    }

    function instagram_slider_two() {
        $('.instagram-slider-two').not('.slick-initialized').slick({
            autoplay: true,
            slidesToShow: 5,
            responsive: [
                { breakpoint: 1200, settings: { slidesToShow: 4 } },
                { breakpoint: 767, settings: { slidesToShow: 2 } }
            ]
        });
    }

    function special_off_slider() {
        $('.special-off-slider').not('.slick-initialized').slick({
            autoplay: true,
            slidesToShow: 3,
            responsive: [
                { breakpoint: 1200, settings: { slidesToShow: 2 } },
                { breakpoint: 767, settings: { slidesToShow: 1 } }
            ]
        });
    }

    /*====================================================
      DOCUMENT READY
    ====================================================*/

    $(document).ready(function () {

        mainMenu();

        $('[data-bg-img]').each(function () {
            $(this).css('background-image', 'url(' + $(this).attr('data-bg-img') + ')');
        });

        $('[data-bg-color-main]').each(function () {
            $(this).css('background-color', $(this).attr('data-bg-color-main'));
        });

        $('[data-color]').each(function () {
            $(this).css('color', $(this).attr('data-color'));
        });

        $('.cart-button').on('click', function () {
            $('.sidemenu-wrapper-cart').addClass('info-open');
            $('.offcanvas__overlay').addClass('overlay-open');
        });

        $('.offcanvas__overlay, .sidemenu-cart-close').on('click', function () {
            $('.sidemenu-wrapper-cart, .offcanvas__overlay').removeClass('info-open overlay-open');
            $('.foodix-nav-menu').removeClass('menu-on');
            $('.navbar-toggler').removeClass('active');
        });

        $('.video-popup').magnificPopup({ type: 'iframe' });
        $('.img-popup').magnificPopup({ type: 'image', gallery: { enabled: true } });

        if ($('select').length) $('select').niceSelect();

        $('.scene').each(function () {
            new Parallax(this);
        });

        $('#datepicker').datepicker();

        new WOW().init();

        $('.back-to-top').on('click', function (e) {
            e.preventDefault();
            $('html, body').animate({ scrollTop: 0 }, 1500);
        });

        setTimeout(function () {
            if ($('.flex-control-thumbs > li').length >= 5) {
                $('.flex-control-thumbs')
                    .addClass('product-thumbnails-slider')
                    .slick({
                        slidesToShow: 5,
                        autoplay: true,
                        arrows: false
                    });
            }
        }, 100);

    });

    /*====================================================
      WINDOW LOAD
    ====================================================*/

    $(window).on('load', function () {
        $('.fd-preloader').delay(400).fadeOut(400);
    });

    /*====================================================
      WINDOW SCROLL
    ====================================================*/

    $(window).on('scroll', function () {
        stickyHeader();
        backToTopToggle();
    });

    /*====================================================
      ELEMENTOR FRONTEND
    ====================================================*/

    $(window).on('elementor/frontend/init', function () {
        var hooks = elementorFrontend.hooks;

        hooks.addAction('frontend/element_ready/features.default', menu_slider_one_active);
        hooks.addAction('frontend/element_ready/features.default', special_off_slider);
        hooks.addAction('frontend/element_ready/features.default', instagram_slider_one);
        hooks.addAction('frontend/element_ready/features.default', instagram_slider_two);
        hooks.addAction('frontend/element_ready/process.default', gallery_slider_two);
        hooks.addAction('frontend/element_ready/slider.default', gallery_slider_one);
        hooks.addAction('frontend/element_ready/tp-testimonial.default', testimonial_slider_one);
        hooks.addAction('frontend/element_ready/tp-testimonial.default', testimonial_slider_two);
        hooks.addAction('frontend/element_ready/tp-testimonial.default', testimonial_slider_three);
    });

})(jQuery);
