# VM Wholesale WordPress Site Kit

This package creates a simple 5-page WordPress catalog site for VM Wholesale:

1. Home
2. About
3. Shop
4. Clearance
5. Contact

It does not add a shopping cart or checkout. Items are displayed as catalog cards with photos, prices, descriptions, and a call/message button.

## Install

1. Back up the WordPress site first.
2. In WordPress Admin, go to Plugins > Add New > Upload Plugin.
3. Upload `vm-wholesale-site-kit.zip`.
4. Activate the plugin.
5. The plugin creates the pages and sets Home as the front page.
6. Upload the logo under Appearance > Customize or Site Editor > Logo.
7. Go to VM Items > Add New Item to add products.
8. Add a Featured Image for each product photo.
9. Add Sale Price, optional Regular Retail Price, Availability Note, and mark Clearance when required.

## Contact form

The Contact page uses the built-in shortcode `[vm_contact_form]`. It sends messages to the WordPress admin email using `wp_mail()`.

For production, configure SMTP on the hosting account so form emails are reliable.

## Colors

The theme colors are controlled in:

`assets/css/vm-wholesale.css`

Main color variables:

- `--vm-blue`
- `--vm-blue-deep`
- `--vm-red`
- `--vm-red-dark`

## Important copy note

The original WhatsApp channel says "No Tax". I did not hard-code that as a public claim. Safer public wording is "pricing confirmed before pickup or delivery" or "tax included where applicable" unless the business has confirmed the correct tax wording with its accountant.

## Antigravity

The package includes workspace rules and a build workflow under `.agent/`.

Use the rules to keep the agent focused on this as a no-cart WordPress catalog site. Use the workflow when you want the agent to review, test, or edit the plugin and pages.
