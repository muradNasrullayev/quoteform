=== Quoteform – Cost Calculator Form, Price Estimator & Quote Form ===
Contributors: miratnasrullayev
Tags: cost calculator, quote calculator, price calculator, quote form, cost estimation
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.2
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Cost calculator and quote form builder with live price estimates, multi-step forms, conditional logic and email notifications. Free forever, no pro.

== Description ==

Quoteform is a free cost calculator and quote form builder for WordPress. A
visitor picks a configuration — three rooms, two bathrooms, express turnaround —
and sees an instant price estimate. When they submit the form, the quote arrives
on your Entries screen and in your inbox.

A contact form only collects a message. Quoteform also works out the price, so
visitors know what a job costs before they write to you.

= What you can build =

* **Service cost calculator** — cleaning, moving, landscaping or repairs.
* **Construction and renovation estimate** — price by area, material and extras.
* **Project price estimator** — web design, printing, photography or marketing.
* **Event and rental quote** — price by guests, days or equipment.
* **Request a quote form** — any service whose price depends on the answers.

Conditional logic and multi-step forms are the two features that calculator
plugins usually keep behind a paid upgrade. Here they are simply part of the
plugin.

= The builder =

* **Fields** — number, slider, text, email, telephone, textarea, dropdown,
  radio, checkboxes, toggle, date, hidden and static HTML content.
* **Steps** — split a long form into steps, and order both the steps and the
  fields inside them.
* **Calculations** — named formulas such as `subtotal` and `total`. A
  calculation may refer to another one, and Quoteform works out the order for
  you.
* **Rules** — conditional logic. Show or hide a field or a whole step, or make a
  field required or optional, based on what has been answered. Conditions use
  equals, does not equal, greater than, greater than or equal, less than, less
  than or equal, contains, does not contain, is empty and is not empty.
* **Settings** — currency, currency position and the number of decimal places.
* **Notifications** — email yourself every quote: the answers, the price
  breakdown and the total, to one or more addresses.

= Showing a form to visitors =

A saved form can be placed on the site in three ways, and all three draw exactly
the same form:

* **Shortcode** — `[quoteform id="12"]`, where `12` is the id shown in the form
  list. It works in posts, pages and any widget or template that runs
  shortcodes.
* **Block** — search the block inserter for **Quote form**, then pick the form
  from the dropdown in the block itself.
* **Elementor** — the **Quote form** widget, under General. It appears only when
  Elementor is installed.

On the page, the visitor moves through the steps with Back and Next. The total
updates as they answer, fields and steps appear and disappear as the rules say
they should, and a required field they can see has to be filled in before Next
will move them on. On the last step the total is broken down into the
calculations that make it up.

= Submissions and entries =

On the last step the visitor submits the form. The server then works out the
price again from the answers alone. The browser never sends a total, so a
visitor cannot change the price that gets stored.

* **After a submission** — show a message with the total and its breakdown, or
  redirect the visitor to a URL. You choose this per form.
* **Spam protection** — a hidden honeypot field and a time check signed by the
  server. No CAPTCHA and no external service.
* **Entries screen** — every submission is stored in your WordPress database
  and listed under **Quoteform → Entries**. Filter by form, new or read, date
  and total. Open an entry to see each answer and the price breakdown.
* **Bulk actions** — mark entries as read or unread, or delete them.
* **CSV export** — export the entries that match the current filters.

= What this version does not do =

Quoteform does not take payments and does not let a visitor save a form and
come back to it later. It does not email the visitor a copy of their quote yet.

= Formulas, without writing code =

Formulas are written in a small, deliberately limited expression language:

`{room_count} * 50 + {bathrooms} * 120`

`if({urgency} == "express", {subtotal} * 1.3, {subtotal})`

`round(max({subtotal}, 99), 2)`

The available functions are `if`, `min`, `max`, `sum`, `round`, `ceil`, `floor`,
`abs`, `contains` and `is_empty`. The formula editor checks each formula as you
type: it tells you where a formula is malformed, and when a formula refers to
something the form does not have it says so — and if the name is close to one
that does exist, it asks whether that is what you meant.

= Nothing is ever executed =

The expression language is not JavaScript and it is not PHP. Formulas are read
by Quoteform's own parser into a syntax tree and evaluated one node at a time.
PHP's `eval()` and JavaScript's `eval()` and `Function()` are not used anywhere
in this plugin. The JavaScript that ships is checked before every release for
every spelling of both — `eval()`, `Function()` and `new Function()` — so the
promise is kept by a machine rather than by memory.

Every form is validated again on the server when it is saved, no matter what the
browser sent. Circular references between calculations are refused at save time
rather than discovered later.

= Light on the front end =

The front-end script is under 10 KB gzipped and loads no framework: no React,
no jQuery, no web fonts, no CDN. It is enqueued only on pages that actually
contain a form.

= Free, and that is the whole plan =

No pro version, no add-ons, no license key, no account and no hosted service.
Quoteform itself makes no request to any external server, loads no fonts or
scripts from a CDN, and collects no usage statistics. Notification emails leave
your site only through its own mail setup (`wp_mail()`).

= Contact us =

Questions, problems or ideas? Email us at
[muradnesrullayev19@gmail.com](mailto:muradnesrullayev19@gmail.com) or write in
the [support forum](https://wordpress.org/support/plugin/quoteform/).

= Support this free project =

Quoteform is free and will always stay free. If it helps you, a
[review on WordPress.org](https://wordpress.org/support/plugin/quoteform/reviews/#new-post)
makes us happy and motivates us to keep improving it. After your first quote
arrives, the plugin asks for a review in the admin area. You can close that
notice for good or postpone it for 30 days.

= Privacy =

Submitted entries stay in your own WordPress database. Each entry stores the
answers, the calculated total and its breakdown, the date, the visitor's
browser user agent and, if the visitor was logged in, their user ID. The
visitor's IP address is stored only if you turn on **Store the visitor's IP
address with each entry** in the form settings. It is off by default.

The answers can contain personal data, such as a name or an email address,
when your form asks for it. Mention this in your site's privacy policy.

The notification email contains the visitor's answers. It goes to the addresses
you choose, through your site's mail setup.

== Installation ==

1. Install the plugin from the Plugins screen in WordPress, or upload the
   `quoteform` folder to `wp-content/plugins/`.
2. Activate it on the Plugins screen.
3. Open **Quoteform** in the admin menu and create your first form.
4. Put the form on a page with the **Quote form** block, the `[quoteform id="…"]`
   shortcode or the Elementor widget.

Activating the plugin gives administrators three capabilities:

* `qform_manage_forms` — create and edit forms, and delete entries.
* `qform_view_entries` — see the Entries screen.
* `qform_export_entries` — export entries to CSV.

They are deliberately separate from `manage_options`, so you can grant them to
another role without handing over the rest of the site settings.

== Frequently Asked Questions ==

= Is it really free? =

Yes. There is no paid version to upgrade to, no add-ons to buy, no license key
to enter and no account to create. Nothing in the plugin is locked.

= How do I add a cost calculator to my WordPress site? =

Create a form under **Quoteform**, add the fields that affect the price, and
write the formula on the **Pricing** tab. Then place the form on a page with the
**Quote form** block, the shortcode or the Elementor widget.

= Can I show a price estimate before the visitor submits? =

Yes. The total updates while the visitor answers, and the last step shows the
breakdown.

= Can visitors submit the form? =

Yes. The submission is stored as an entry in your WordPress database, and you
see it under **Quoteform → Entries**. The price is calculated again on the
server, so the stored total is always the one your formulas give.

= Will I get an email when someone submits a form? =

Yes. Turn it on under the form's **Settings → Notifications**. New forms have it
on by default. Forms created before version 1.0.1 have it off until you turn
it on. Choose where the email goes and what its subject says. Leave
**Send to** empty to use the site's admin email address, or list up to ten
addresses separated by commas. Only users with the `qform_view_entries`
capability can change that address, because the email contains the answers.

The email shows the form name, every answer, the price breakdown, the total and
a link to the entry. When the form has an email field, replying to the email
writes to the visitor.

Quoteform sends the email with `wp_mail()`, so an SMTP plugin is recommended
for reliable delivery. If sending fails, the entry is still saved, the visitor
still sees the success message, and the Entries screen shows a warning.

= Do I need Elementor, Divi or a page builder? =

No. The builder is an ordinary WordPress admin screen, and the shortcode and the
block need nothing beyond WordPress itself. The Elementor widget is there for
sites that already use Elementor.

= My form is loaded by a popup or by AJAX and stays empty. What now? =

A form that arrives after the page has finished loading has to be started. Call
`window.quoteform.boot()` once the markup is in the page:

`window.quoteform.boot();`

Pass an element to limit it to that part of the page — `window.quoteform.boot(
document.querySelector( '#my-popup' ) )`. Calling it again is safe: a form that
is already running is left alone.

= Can a formula run arbitrary code? =

No. Formulas are written in Quoteform's own small expression language, which has
numbers, text, comparisons, arithmetic and ten named functions — and nothing
else. They are parsed into a syntax tree and evaluated by the plugin. `eval()` is
not used, in PHP or in JavaScript, anywhere in the plugin.

= What happens to my forms if I deactivate the plugin? =

Nothing is deleted. Forms are stored as WordPress posts, so they are still there
when you activate the plugin again. Deactivating does not remove the
capabilities it granted either, so a site that is temporarily switched off comes
back exactly as it was.

= And if I delete the plugin? =

Deleting is not the same as deactivating. **Deleting Quoteform permanently
deletes every form you have made and every entry submitted to them**, including
forms in the trash, and removes
`qform_manage_forms`, `qform_view_entries` and `qform_export_entries` from every
role on the site. On a multisite network it does this on every site of the
network, because the forms and the roles live on each site separately. Nothing
is recoverable afterwards, so export your entries to CSV and copy anything else
you want to keep before you click Delete.

= Who can create and edit forms? =

Anyone with the `qform_manage_forms` capability, which administrators get when
the plugin is activated. The same capability is required by the REST endpoints
under `quoteform/v1` that the builder uses, so there is no way around it.

= Which languages does it speak? =

The interface is written in English and is fully translatable — every string in
both the PHP and the JavaScript goes through WordPress's translation functions,
and a `.pot` file ships in `languages/`.

== Screenshots ==

1. The visitor sees the price and its breakdown on the last step, before they submit the quote.
2. After the visitor submits the form, a message shows the final price.
3. Calculations are named formulas. The editor checks each formula as you type.
4. Each option of a choice field has its own price.
5. A rule shows or hides a field or a whole step, based on the answers.
6. The Entries screen lists every submitted quote. Filter the list and export it to CSV.
7. An entry shows each answer and the price breakdown.

== Source code ==

The JavaScript and CSS in `build/` are compiled. Their human-readable source
lives in `admin-src/` and `frontend-src/` of the public repository:

https://github.com/muradNasrullayev/quoteform

To rebuild the assets from source:

1. `npm install`
2. `npm run build`

PHP dependencies are installed with `composer install --no-dev`.

== Changelog ==

= 1.0.2 =
* The plugin name now says "Cost Calculator Form".

= 1.0.1 =
* New: email notifications for the site owner. Forms created before this
  version have them off — turn them on under Settings → Notifications.
* New: after your first quote arrives, a notice in the admin area asks for a
  review. You can close it for good or postpone it for 30 days.
* New: our support email address is shown on the Quoteform screens and in the
  plugin's row on the Plugins screen.
* The plugin name, tags and description say more clearly what Quoteform does.

= 0.1.3 =
* New: a "Rate Quoteform" link in the plugin's row on the Plugins screen.
* The readme describes more clearly what Quoteform does, and the plugin page
  now has screenshots.

= 0.1.2 =
* The readme now describes submissions, the Entries screen, CSV export and the
  data each entry stores.
* Removed the "save and resume" option from the form settings. The feature is
  not implemented yet.

= 0.1.1 =
* Fix: the entries table install no longer records its version when the table
  could not be created, so it is retried on the next load.
* Fix: the entries table definition is compatible with MySQL versions before
  8.0.13.
* Security: the CSV export reads only the parameters it needs and sanitizes
  each one.
* The uninstall routine runs only when WordPress itself uninstalls the plugin.

= 0.1.0 =
* First release.
* Form builder: fields, steps, calculations, conditional rules and form
  settings.
* Expression language for pricing formulas, validated as you type in the editor
  and again on the server when the form is saved. The formula editor suggests
  the name you probably meant when a reference is a near miss.
* Front-end renderer: multi-step navigation, conditional show and hide, a live
  total, a breakdown on the last step, and per-step validation of the fields the
  visitor can actually see. No React and no jQuery.
* Three ways to place a form: the `[quoteform id="…"]` shortcode, the **Quote
  form** block and an Elementor widget. All three render the same form.
* `window.quoteform.boot()` for forms that arrive after the page has loaded.
* REST API under `quoteform/v1` for the builder, gated by the
  `qform_manage_forms` capability.
