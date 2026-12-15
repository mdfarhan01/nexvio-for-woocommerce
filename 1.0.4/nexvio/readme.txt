=== Nexvio for WooCommerce ===
Contributors: farhansadik01
Tags: woocommerce, elementor, product filter, wishlist, side cart
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Requires Plugins: woocommerce, elementor
Stable tag: 1.0.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Elementor widgets for WooCommerce: product slider, grid, AJAX filter, side cart and a built-in wishlist.

== Description ==

Nexvio adds a set of WooCommerce widgets to Elementor — product slider, product grids, an AJAX product filter, header search, related products, add to cart, a side cart and a built-in wishlist — and gives you one dashboard in wp-admin to manage them all.

Nexvio is an independent plugin and is not affiliated with or endorsed by WooCommerce or Elementor.

Everything lives under **Nexvio** in your wp-admin menu, with pages for Dashboard, Widgets, Filters, Add to Cart, Wishlist, Extra Options, Checkout Fields, Thank You, Settings and Documentation.

= Widgets =

You find them in the Elementor panel, in the **Nexvio** category.

**Single product: Product Tabs** — three tabs (Description, Reviews, Add Review). Reviews have a rating summary, clickable 5-to-1 star filter, sort menu, "read more" and "load more"; the Add Review tab has a premium form with a big star selector.

**Products**

* **Products Slider** — product carousel with the Products Card design: arrows, dots, mouse drag, autoplay, endless loop (the first product follows the last one) or continuous infinite scroll.
* **Products Slider Layouts** — the same carousel with 12 slider card designs (Showcase, Poster, Pill Cards, Landscape, Midnight Gold, Photo Frame, Aurora, Clean Line, Arch, Circle Stage, Accent Bar, Sand Studio) and the same Style tab as Products Card Layouts.
* **Latest Products Slider** — a slider of product cards with arrows outside the cards, wishlist heart, price and a purple Add to Cart button. No title, no wrapper box. Query, slider, card, image, title, price, button, heart and arrow settings are all controls.
* **Products Card** — a grid of simple product cards (image, title, description, price, button) with a short Style tab: Layout design, Image, Card Content, Button, Badges, Pagination and the No products message. Has the hover gallery image option.
* **Products Card Layouts** — a grid of chosen products (latest, featured, on sale, best sellers, categories, tags or IDs) for any page, with 12 selectable card designs and its own pagination.
* **Product Showcase (Tabs)** — a big product view (image, title, short description, price, stock countdown, payment options such as Tabby / Tamara, quantity and Add to cart) with a clickable product list that switches the view. Columns per device, list columns per device, every colour and size is a control.

* **Smart Purchase** — a products grid with the Products Card design (same query, columns, pagination and Style tab). Every card has an Add to cart button; variable products open a popup with a full-width image, gallery thumbnails inside the image, variations and quantity.
* **Product Images** — only the product image with its gallery (inside the image, plus a gallery row that can go left, right, above or below), full screen viewer and zoom. Style > Width has the widget width, a Full width image option, the image box ratio and the image fit.
* **Dashboard Features** — switch Filters, Add to Cart, Wishlist, Extra Options, Checkout Field Editor and Thank You Page on or off; a switched-off feature hides its widgets and settings page.

**Shop**

* **Products Archive** — the shop and product archive widget with the Products Card design. It shows the products of the page being viewed, follows the filters and the archive pagination, and has result count and sorting.
* **Products Archive Layouts** — shop and category grid with 12 selectable card designs, pagination, result count and sorting, Grid / List view and optional Grid / List buttons for shoppers. Works with the filter.
* **Product Filter** — AJAX filter with search, price range, categories, attributes, tags, availability, rating, on sale and featured, plus Sort by and Products per page.
* **Filter Popup (side panel)** — a Filters button that slides the Product Filter in from the left or right. Apply closes the panel and updates the products; the button shows the number of active filters.

**Single product**

* **Related Products** — related products of the current product with the Products Card design (same category, most popular first), as a slider or a grid.
* **Related Products Layouts** — the same related products with 12 selectable card designs.
* **Add to Cart** — quantity selector, AJAX add to cart (variable products add the option chosen in the Product Price widget) and a wishlist heart, all in one aligned row. 8 button designs (Classic, Solid, Pill, Outline, Gradient glow, Icon block, Minimal line, Slide icon), 4 arrangements, 9 built-in icons or your own, hover effects and icon-only on phones.
* **Product Price** (was Product Variations) — the price of the product; for a variable product it also shows the options (Color, Size…) in their own widget, with the price of the chosen variation. Choose the selector type (Dropdown, Buttons, Colour / image swatches, Checkbox style or Automatic), even a different one for each attribute. Clear link, stock line, optional price and image change. Works together with the Add to Cart widget.
* **Wishlist Button** — add / remove the product from the wishlist with full control: 7 designs, 5 built-in icons or your own (separate saved icon), text per state, counter, effects, tooltip and every colour, size, border and shadow for Normal / Hover / Saved.

**Header**

* **Header Search** — search icon that opens the search and filters products by title. Pick the layout from preview pictures (Dropdown, Top Bar, Centered Popup, Full Screen, Side Panel, Inline Expand), with a different layout per desktop / tablet / mobile and responsive sizes.
* **Wishlist Icon** — heart with a live counter that links to the wishlist page.

**Wishlist**

* **Wishlist Card** — the "My favorites" page with the Products Card design; hearts remove cards live.
* **Wishlist Card Layouts** — the same wishlist page with 12 selectable card designs.

**Hover gallery image**

Products Card, Products Archive, Related Products, Wishlist Card and the three Layouts widgets can show a second picture from the product gallery when the pointer is over the card. Settings (Content tab, Hover gallery image): Enable Gallery Image on Hover, Enable Hover Animation, Animation Effect (Fade, Zoom In, Zoom Out, Slide, None), Animation Duration and Animation Easing (Ease, Ease In, Ease Out, Ease In Out). Products without a gallery image keep their main image.

**Cart**

* **Header Cart** — cart icon with a live counter that opens the side cart.
* **Cart Panel** — the full cart shown on a page, with full control over content and style.
* **Floating Cart** — a fixed cart button with a live counter that opens the side cart.

= Dashboard features =

Each feature has a switch on the Dashboard. A switched-off feature hides its widgets and its settings page; the saved settings are kept.

* **Filters** — Product Filter and Filter Popup widgets, and the Filters settings page. Build the fields on the Filters page; products update with AJAX.
* **Add to Cart** — the side cart, the floating cart, the cart widgets (Header, Panel, Floating) and the Add to Cart settings page. The Add to Cart, Product Price and Smart Purchase widgets stay available when it is off.
* **Wishlist** — wishlist widgets, the hearts on the product cards, and the Wishlist settings page. Logged-in customers keep the list in their account, visitors in their browser.
* **Extra Options** (off by default) — extra product fields with prices (text, choices, swatches, upload), the Extra Options widget, and the Extra Options settings page. The price of the chosen options is added in the cart and the order.
* **Checkout Field Editor** (off by default) — edit, reorder, hide and add fields on the checkout page (billing, shipping, additional), and the Checkout Field Editor settings page. Values show in the order, the order page and the emails.
* **Thank You Page** — 10 designs for the page customers see after they order, a button to create the page, and its settings page. The widgets are in the **Nexvio** category in Elementor.

= Checkout page =

On activation the WooCommerce checkout page is set up with the Elementor Checkout widget (Elementor Pro): Elementor Full Width, page title hidden, padding 80px 20px on desktop, 60px 20px on tablet and 40px 15px on mobile. A checkout page you already designed in Elementor is never changed.

= Product card designs =

* **12 card designs** — Classic Vault, Minimal Light, Image Overlay, Horizontal, Glass, Neon Outline, Elevated Shop, Compact Tiles, Editorial, Price Tag, Spotlight and Boutique — chosen with a visual picker, with design-specific style controls.
* **Colour swatches** on product cards, with the variation image of the chosen colour on variable products.
* **Description and rating** — optional short description and star rating on every card.

= Product Filter =

* **Build the fields visually** — add, reorder and remove fields on the Filters page, with a live preview and a Light / Dark look.
* **Categories** — list, checkboxes, dropdown or buttons, with counts; sub-categories are collapsed under a + button and the current branch opens automatically.
* **Attributes** — checkboxes, colour circles, image swatches or size buttons.
* **AJAX updates** — the products update without reloading the page.

= Side cart =

* **Slide-in cart** — quantities, remove, coupons, subtotal, discounts, shipping, total, and checkout / view cart buttons, using the native WooCommerce cart.
* **Look settings** — Luxury, Light or Dark with one main colour and a live preview.
* **Cart texts** follow the site language automatically (WooCommerce translations plus built-in phrases in 15 languages).

= Built-in wishlist =

* **No other plugin needed** — logged-in customers keep their wishlist in their account; visitors keep it in a cookie that is added to their account when they log in.
* **Settings** — wishlist page, visitor wishlist on/off and its duration.
* **Shortcode** — `[nexvio_wishlist_count]` shows the number of items.

= Admin =

* **Dashboard** — status, key numbers and a quick setup guide.
* **Widgets** — enable or disable each widget, or all of them; search, and Active / Inactive counters.
* **Settings** — wishlist, products per page and automatic related products.
* **Documentation** — how to set up and use every widget, shortcodes, hooks and FAQ, inside wp-admin.

= For developers =

* **URL parameters** — `nexvio_q`, `min_price`, `max_price`, `nexvio_tax_{taxonomy}`, `nexvio_tax_{taxonomy}_all`, `nexvio_stock`, `nexvio_sale`, `nexvio_featured`.
* **Filters** — `nexvio_product_query_args`, `nexvio_grid_pagination_args`, `nexvio_related_query_args`.
* **Actions** — `nexvio_wishlist_added` and `nexvio_wishlist_removed` (product ID).
* **JavaScript events** (jQuery, on `body`) — `nexvio_wishlist_changed` and `nexvio_filter_updated`.
* **Shortcode** — `[nexvio_related_products]` for related products outside the single product template.

== Installation ==

1. Install and activate **WooCommerce** and **Elementor**.
2. Upload the `nexvio` folder to `/wp-content/plugins/`, or install the plugin through the Plugins screen in WordPress.
3. Activate the plugin through the 'Plugins' menu in WordPress.
4. Go to **Nexvio** in the admin menu to see the dashboard and enable the widgets you need.
5. Edit a page or template with Elementor and add the widgets from the **Nexvio** category.

Suggested setup:

1. Header template: Header Search and Wishlist Icon.
2. Products archive template: Product Filter (sidebar) and Products Archive (or Products Archive Layouts).
3. Single product template: Product Images, Product Price, Add to Cart and Related Products (or Related Products Layouts).
4. Wishlist page: Wishlist Card or Wishlist Card Layouts (create the page from **Nexvio > Settings > Wishlist page**).

== Source Code ==

All JavaScript and CSS files of this plugin are shipped unminified and human-readable, exactly as written. There is no build step, no compiled code and no external library bundle, so the files inside the plugin folder are the full source code:

* PHP: `nexvio.php`, `includes/`, `widgets/`, `admin/`
* JavaScript: `assets/js/` and `admin/assets/`
* CSS: `assets/css/` and `admin/assets/`

The development repository is on GitHub: https://github.com/mdfarhan01/nexvio-for-woocommerce

== Frequently Asked Questions ==

= What do I need to use the plugin? =

WooCommerce and Elementor must both be active. The widgets are Elementor widgets and the plugin shows a notice if one of them is missing.

= Does the wishlist need another plugin? =

No. The wishlist is built in. Set it up under **Nexvio > Settings > Wishlist page > Create the page**, edit the page with Elementor and add the **Wishlist Card** widget.

= Are visitors' wishlists saved? =

Yes. Visitors' wishlists are saved in a cookie and added to their account when they log in. You can turn the visitor wishlist off and choose its duration in the settings.

= How do I show the Filter Popup? =

Add the **Filter Popup (side panel)** widget to your shop page or template, next to a Products Archive widget. Its fields come from **Nexvio > Filters**.

= Can I use the filter and the Filter Popup on the same page? =

Yes. For example, a Product Filter in a sidebar and a Filter Popup for small screens can be on the same page.

= What happens to my data when I delete the plugin? =

Nothing is removed by default: your settings, Extra Options forms and checkout fields are kept, so they are back when you install the plugin again. To remove everything, turn on **Nexvio > Settings > Data > Delete all data when the plugin is deleted** before you delete the plugin. Customers' wishlists (stored as user meta) are always kept.

== Screenshots ==

1. Dashboard tab: switch the modules you need on or off and follow the quick setup.
2. Widgets tab: choose which Elementor widgets are available.
3. Filters tab: settings for the product filter and the filter popup.
4. Add to Cart tab: side cart, floating cart and Add to Cart settings.
5. Wishlist tab: the built-in wishlist settings and its widgets.
6. Extra Options tab: option forms with fields, prices and conditions.
7. Checkout Field Editor tab: edit, reorder, hide and add checkout fields.
8. Thank You Page tab: 10 designs for the page shown after an order.
9. Settings tab: general plugin settings.

== Changelog ==

= 1.0.4 =
* New: Login & Register tab with 9 design templates, Light/Dark, main colour and custom registration fields (saved in the user account), and one Elementor widget "Login & Register" that holds both forms.
* My Account: visitors who are not logged in see the Login & Register widget inline (no popup, no duplicate WooCommerce forms); after login or registration the normal dashboard appears. The popup only opens from a #nexvio-login / #nexvio-register link on other pages.
* The Register form is compact by default: Name, Email and Password (no Last name, no Confirm password). Forms you changed in the field builder are kept.
* New: ONE Login / Register button. Visitors see "Login / Register" (opens the Login & Register), logged-in users see "Logout" (secure AJAX logout with a nonce, then the configured redirect). Texts, colours, border, radius, padding, width, height, font, alignment, shadow and hover effect are set in Nexvio > Login Register > Button, with a live preview. Elementor widget "Login / Register Button" and shortcode [nexvio_login_button]. The state is checked on page load, so cached pages show the right label.
* Extra Options: the Product Variations widget (for example Length) can be shown inside the Extra Options form, with Availability under the last field and the variation price in the totals.

= 1.0.3 =
* Cart page: the totals box now shows only the Subtotal. Shipping (e.g. Standard delivery, Calculate shipping), VAT / tax and the Total are shown on the checkout page only. The side cart Total follows the same rule: products (after coupons) only, no shipping or VAT.
* Thank You page: the chosen page becomes an Elementor Full Width page (padding 80px 20px desktop, 60px 20px tablet, 40px 20px mobile) and the theme title is hidden.
* Thank You page: the page holds a real Elementor widget instead of the shortcode. One widget per design (10), each with full Style controls and renameable texts, in the new "Thank you" group. Only the design chosen in the dashboard is offered.
* Thank You widgets are no longer in the dashboard Widgets list. Design 1 (Classic Card) and its page are set up on first open.
* New feature: Checkout Field Editor (off by default). Rename, reorder, hide and require the checkout fields, and add your own fields (text, text area, number, email, phone, link, password, date, time, dropdown, multi select, radio, checkbox, checkbox group, hidden, heading, paragraph) to the billing, shipping and additional sections. Values show in the order, the order page and the emails.
* New: restyled wishlist message ("Added to your wishlist" / "Removed from your wishlist") with an icon, dark card and a View wishlist button.
* Change: Extra Options is now the last feature on the Dashboard and is switched off by default, together with its widgets.
* New: the checkout page is set up with the Elementor Checkout widget by default: Full Width, title hidden, padding 80px 20px desktop, 60px 20px tablet, 40px 15px mobile.
* New: Product Images has a "Full width image" option (the image is shown as it is: small stays small, big stays big), and the image width, box ratio and fit controls are in the Style tab (Width).
* Change: the product name in the checkout order review keeps one line with its details.
* Change: the Wishlist Card title is off by default, and the wishlist page uses the Elementor Full Width layout with a boxed content area.
* Fix: deleting the plugin no longer removes your Extra Options forms, settings and checkout fields. A new Settings > Data switch deletes everything when you want that.
* New: Extra Options tab in Product data. Add any field type to one product only, with the same builder and live preview as the Extra Options page.
* Docs: the documentation and readme describe every Dashboard feature and how it works.

= 1.0.2 =
* New feature: Extra Options with many field types (text, dropdown, swatches, date, file upload and more), extra prices, conditional logic and an Extra Options widget for the single product page.
* New: FAQ field and Product FAQ widget.
* New: Product Images has a full screen viewer, hover zoom and gallery arrows instead of a scrollbar.
* Change: Product Variations is now Product Price and shows the regular and sale price.
* New: Add to Cart switch on the Dashboard also turns off the side cart, floating cart and cart widgets.
* New: Floating cart icon picker with custom icon.
* Change: side cart has a smaller title and no "Calculated at checkout" shipping line.
* Change: Wishlist Icon counter matches the cart counter.
* New: Wishlist Grid widget is added automatically to the wishlist page.
* Performance: lighter on every page view.

= 1.0.1 =
* New widget: Product Tabs with Description, Reviews and Add Review tabs.
* New widget: Product Images with gallery inside or beside the image, never cropped.
* New widget: Product Variations with dropdown, buttons, swatches and checkbox style.
* New widget: Wishlist Button with 7 designs, 5 icons, counter and tooltip.
* New widget: Smart Purchase with Add to cart on every card and a popup for variable products.
* New widget: Products Slider Layouts with 12 slider card designs, endless loop and mouse drag.
* New widgets: Product Category Grid, Category Slider, Category Grid Layouts and Category Slider Layouts.
* New: Product Tabs reviews can be edited by the author, replied to by visitors, and pinned by admins.
* New: Product Tabs reviews are compact, with a "Read more" popup and a "Helpful" button.
* New: Add to Cart has 8 button designs, 4 arrangements and works with Product Variations.
* New: Add to Cart has a narrower quantity box with desktop, tablet and phone widths.

= 1.0.0 =
* Initial release: 15 Elementor widgets, 12 product card designs, AJAX Product Filter, side cart, built-in wishlist and admin dashboard.
* New widget: Cart Panel.
* New widgets: Products Card, Products Slider, Products Archive, Related Products and Wishlist Card.
* New: hover gallery image with seven effects.
* New: sliders with endless loop, smooth drag and mouse wheel support.
* New: Product Filter attributes filter products and show the picked colour on the cards.
* Change: Products Grid, Products Archive, Related Products and Wishlist Grid renamed to "... Layouts".
* Fix: Product Filter did not filter attributes and categories.
* Fix: Product Showcase (Tabs) was invisible.
