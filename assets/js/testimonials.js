/* LetSDesign Testimonials Carousel - Frontend */

(function($, window) {
  'use strict';

  var LetSDesignTestimonials = function($wrapper) {
    this.$wrapper = $wrapper;
    this.$track   = $wrapper.find('.ld-testi__track');
    this.$slides  = this.$track.find('.ld-testi__slide');
    this.$prevBtn = $wrapper.find('.ld-testi__arrow--prev');
    this.$nextBtn = $wrapper.find('.ld-testi__arrow--next');
    this.$dots    = $wrapper.find('.ld-testi__dot');

    this.currentIndex   = 0;
    this.totalSlides    = this.$slides.length;
    this.autoplayTimer  = null;
    this.isTransitioning = false;
    this.autoplay = $wrapper.data('autoplay') === 'true' || $wrapper.data('autoplay') === true;
    this.speed    = parseInt($wrapper.data('speed'), 10) || 5000;

    this.init();
  };

  LetSDesignTestimonials.prototype.init = function() {
    if (this.totalSlides <= 1) {
      this.$prevBtn.hide();
      this.$nextBtn.hide();
      this.$dots.parent().hide();
      return;
    }

    this.bindEvents();
    if (this.autoplay) {
      this.startAutoplay();
    }
  };

  LetSDesignTestimonials.prototype.bindEvents = function() {
    this.$prevBtn.on('click.ld-testi', $.proxy(this.prev, this));
    this.$nextBtn.on('click.ld-testi', $.proxy(this.next, this));
    this.$dots.on('click.ld-testi', $.proxy(this.onDotClick, this));
    this.$wrapper.on('mouseenter.ld-testi', $.proxy(this.stopAutoplay, this));
    this.$wrapper.on('mouseleave.ld-testi', $.proxy(this.startAutoplay, this));

    // Touch
    var touchStartX = 0;
    this.$wrapper.on('touchstart.ld-testi', function(e) {
      touchStartX = e.touches[0].clientX;
    });
    this.$wrapper.on('touchend.ld-testi', $.proxy(function(e) {
      var touchEndX = e.changedTouches[0].clientX;
      if (touchStartX - touchEndX > 50) {
        this.next();
      } else if (touchEndX - touchStartX > 50) {
        this.prev();
      }
    }, this));
  };

  LetSDesignTestimonials.prototype.prev = function() {
    if (this.isTransitioning) return;
    this.currentIndex = (this.currentIndex - 1 + this.totalSlides) % this.totalSlides;
    this.update();
    this.resetAutoplay();
  };

  LetSDesignTestimonials.prototype.next = function() {
    if (this.isTransitioning) return;
    this.currentIndex = (this.currentIndex + 1) % this.totalSlides;
    this.update();
    this.resetAutoplay();
  };

  LetSDesignTestimonials.prototype.onDotClick = function(e) {
    if (this.isTransitioning) return;
    this.currentIndex = parseInt($(e.currentTarget).data('slide'), 10) || 0;
    this.update();
    this.resetAutoplay();
  };

  LetSDesignTestimonials.prototype.update = function() {
    this.isTransitioning = true;
    var offset = -this.currentIndex * 100;
    this.$track.css('transform', 'translateX(' + offset + '%)');

    this.$dots.removeClass('active');
    this.$dots.eq(this.currentIndex).addClass('active');

    setTimeout($.proxy(function() {
      this.isTransitioning = false;
    }, this), 500);
  };

  LetSDesignTestimonials.prototype.startAutoplay = function() {
    if (!this.autoplay || this.totalSlides <= 1) return;
    this.stopAutoplay();
    this.autoplayTimer = setInterval($.proxy(this.next, this), this.speed);
  };

  LetSDesignTestimonials.prototype.stopAutoplay = function() {
    if (this.autoplayTimer) {
      clearInterval(this.autoplayTimer);
      this.autoplayTimer = null;
    }
  };

  LetSDesignTestimonials.prototype.resetAutoplay = function() {
    if (this.autoplay && this.totalSlides > 1) {
      this.startAutoplay();
    }
  };

  $(function() {
    $('.ld-testi-wrapper').each(function() {
      var $wrapper = $(this);
      if (!$wrapper.data('ld-testi')) {
        $wrapper.data('ld-testi', new LetSDesignTestimonials($wrapper));
      }
    });
  });

  window.LetSDesignTestimonials = LetSDesignTestimonials;

}(jQuery, window));
