---
description: Build and QA the VM Wholesale 5-page WordPress catalog site.
---

1. Read `.agent/rules/vm-wholesale-wordpress.md` and confirm the site is a no-cart catalog site.
2. Inspect the WordPress project structure and identify whether this should be implemented as a plugin or child theme.
3. Verify the 5 required pages exist: Home, About, Shop, Clearance, Contact.
4. Verify Home is set as the front page.
5. Verify Shop displays non-clearance VM Items and Clearance displays only items marked clearance.
6. Verify each item card supports photo, title, sale price, optional regular price, availability note, description, and call/message CTA.
7. Verify Contact shows VMWHOLESALE, full address, phone number, and a working form with nonce validation and sanitized fields.
8. Review CSS for a professional red/blue theme, mobile responsiveness, spacing, and readable contrast.
9. Run safe local checks only: PHP syntax checks, CSS file inspection, and WordPress debug log review if available.
10. Provide a short QA summary listing what changed, what was tested, and any manual WordPress admin steps remaining.
