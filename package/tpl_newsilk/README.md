# tpl_newsilk (Joomla 4)

Installable site template for Joomla 4 preserving the New Silk Road BRICS+ visual style.

## Build install package

From repository root:

```bash
cd package && ./build-template.sh
```

Archive output: `package/dist/tpl_newsilk-1.0.1.zip`

Then install via Joomla Administrator:

`System -> Install -> Extensions -> Upload Package File`

## Required module positions

- top-strip-left
- top-strip-right
- menu
- language-switcher
- hero
- top-a
- top-b
- sidebar-left
- sidebar-right
- content-top
- content-bottom
- footer-a
- footer-b
- footer-c

## Notes

- Desktop: dropdown menu with nested levels.
- Mobile: off-canvas sandwich menu + language switcher.
- Content overrides included for `com_content` article and category blog.


### Troubleshooting
- If Joomla says `JInstaller: :Install: Can't find XML setup file`, your zip structure is wrong.
- Correct root in zip: `tpl_newsilk/templateDetails.xml`
- Wrong root in zip: `package/tpl_newsilk/templateDetails.xml`
