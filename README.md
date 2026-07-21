# LetSDesign Testimonials Carousel

A WordPress testimonial / review carousel managed from the WP admin and output via shortcode.

Each testimonial shows a product image and name on the **left**, and the review title, text, star rating, and customer name on the **right**.

## Features

- Multiple carousels, each managed as its own post (**Testimonials** menu in wp-admin).
- Per testimonial: product image, product name (+ optional link), review title, review text, optional disclaimer, **1–5 star rating**, customer name, optional "Read more" link.
- Navigation **arrows**, **dots**, touch swipe, and optional **auto-play** with configurable speed.
- Configurable accent color and star color.
- Responsive: two columns on desktop, stacked on mobile.

## Usage

1. In wp-admin go to **Testimonials → Add New**, add testimonials, and save.
2. Copy the generated shortcode, e.g. `[letsdesign_testimonials id="125"]`.
3. Paste it into any page, post, or page-builder text module.

## Structure

```
letsdesign-testimonials.php         Plugin bootstrap + constants
includes/class-testimonials.php     Custom post type, settings, asset loading
includes/class-admin.php            Admin metaboxes (items, settings, shortcode)
includes/class-shortcode.php        Front-end render
assets/css/testimonials.css         Front-end styles
assets/js/testimonials.js           Front-end carousel
assets/css/admin.css                Admin styles
```

## License

GPL v2 or later.
