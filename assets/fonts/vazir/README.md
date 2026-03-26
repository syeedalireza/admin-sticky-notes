# Vazir Font

This directory is for the Vazir Persian font files.

## Download Fonts

To comply with WordPress repository guidelines and reduce plugin size, font files are not included in the plugin package.

### Option 1: CDN (Default - Already configured)
The plugin uses CDN by default for development. This is configured in `vazir.css`.

### Option 2: Self-Host (Recommended for production)

1. Download the latest Vazir font from:
   https://github.com/rastikerdar/vazir-font/releases

2. Extract the font files (WOFF2 and WOFF formats recommended)

3. Copy these files to this directory:
   - Vazir-Regular.woff2
   - Vazir-Regular.woff
   - Vazir-Bold.woff2
   - Vazir-Bold.woff
   - Vazir-Medium.woff2
   - Vazir-Medium.woff
   - Vazir-Light.woff2
   - Vazir-Light.woff

4. Edit `vazir.css` and:
   - Comment out the CDN import line
   - Uncomment the @font-face rules

## License

Vazir Font is licensed under the SIL Open Font License (OFL)
https://github.com/rastikerdar/vazir-font/blob/master/LICENSE

## Credits

Font designed by Saber Rastikerdar
https://github.com/rastikerdar

