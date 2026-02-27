# Joomla template package source

Template source is located in:

- `package/tpl_newsilk/`

To build install zip manually:

```bash
cd package
./build-template.sh
```

Result archive:
- `package/dist/tpl_newsilk-1.0.1.zip`

> ⚠️ Important: do **not** zip the `package/` folder itself.
> Joomla must see `tpl_newsilk/templateDetails.xml` directly inside the archive.
> If archive root is `package/tpl_newsilk/...`, installer shows: `JInstaller: :Install: Can't find XML setup file.`
