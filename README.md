# OneBlink Embed v1.2

This Drupal module provides a configurable block that embeds a OneBlink form without custom page code.

## Install

1. Copy `oneblink_embed` into `web/modules/custom/`.
2. Enable **OneBlink Forms** in Extend.
3. Clear caches.
4. Place the **OneBlink Form** block.
5. In the block settings, choose a **Styling** option:
   - **Use OneBlink default styling**
   - **Use NSW Design styling**

## Notes

- The external OneBlink CDN script is loaded through Drupal libraries.
- The NSW Design stylesheet included in this package is scoped to the block wrapper so it should not restyle the rest of the Drupal site.
- Use the same Form ID and optional settings you would use in a normal OneBlink website embed script.
