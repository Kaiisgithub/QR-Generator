# QR Code Generator



## Features

- **Multiple Input Types**: Generate QR codes from URLs, plain text, or PDF files
- **Custom Colors**: Personalize your QR codes with custom dot and background colors
- **Scannable**: Guaranteed to work with all modern QR scanners and phone cameras
- **High-Quality Download**: Export as 1000x1000px PNG images
- **Real-time Preview**: See your QR code update as you type
- **PDF Support**: Upload PDFs and generate shareable QR codes
- **Clean UI**: Modern, intuitive interface with responsive design

## Screenshots

### Main Interface
- Website QR codes
- Text-based QR codes  
- PDF upload and QR generation
- Color customization

## Installation

### Prerequisites

- **XAMPP** (or any web server with PHP 7.4+)
- **Composer** (PHP dependency manager)
- **PHP GD Extension** (for image processing)

### Step 1: Download the Project

```bash
# Clone or download to your htdocs folder
cd C:\xampp\htdocs
# Place the qr folder here
```

### Step 2: Install Dependencies

Open Command Prompt and run:

```bash
cd C:\xampp\htdocs\qr
composer install
```

This will install the `chillerlan/php-qrcode` library.

### Step 3: Set Up Uploads Folder

Create an uploads folder (if it doesn't exist):

```bash
mkdir uploads
```

On Windows/XAMPP, this folder is automatically writable.

### Step 4: Start XAMPP

1. Open XAMPP Control Panel
2. Start **Apache**
3. Visit `http://localhost/qr/`

## Project Structure

```
qr/
├── uploads/              # PDF storage (auto-created)
├── vendor/               # Composer dependencies
├── app.js               # Frontend logic
├── composer.json         # PHP dependencies
├── composer.lock         # Locked versions
├── generate_fixed.php    # QR code generator (PNG)
├── index.php             # Main interface
├── styles.css            # Styling
├── upload.php            # PDF upload handler
└── README.md            # Documentation
```

## Usage

### Generate URL QR Code

1. Click the **Website** tab
2. Enter a URL (e.g., `https://google.com`)
3. QR code appears instantly
4. Click **Download PNG** to save

### Generate Text QR Code

1. Click the **Text** tab
2. Type your message
3. QR code updates in real-time
4. Customize colors if desired
5. Download

### Generate PDF QR Code

1. Click the **PDF** tab
2. Click **Click to Upload PDF**
3. Select your PDF file (max 10MB)
4. QR code generates automatically
5. Share or download

### Customize Colors

- **Dots Color**: Color of QR code modules (default: black)
- **Background**: Canvas background color (default: white)
- Colors update in real-time

## Technical Details

### PHP Backend

**generate_fixed.php**
- Uses `chillerlan/php-qrcode` library
- Generates PNG images (not SVG for better scanning)
- Supports custom RGB colors
- Returns high-quality 400x400px base images
- Scaled to 1000x1000px on download

**upload.php**
- Handles PDF uploads securely
- Validates file type and size
- Generates unique filenames
- Returns public URL for QR generation

### JavaScript Frontend

**app.js**
- Real-time QR generation with debouncing
- Smart caching to prevent unnecessary regeneration
- Ghost mode for empty states
- Error handling and loading states

### Styling

**styles.css**
- Modern, clean design
- Responsive layout
- Smooth transitions
- Mobile-friendly

## Configuration

### Change Upload Size Limit

Edit `upload.php` to change max file size:

```php
$maxSize = 10 * 1024 * 1024; // 10MB (change as needed)
```

Also update `php.ini`:

```ini
upload_max_filesize = 10M
post_max_size = 10M
```

### Change QR Code Size

Edit `generate_fixed.php`:

```php
'scale' => 20,  // Change this value (higher = larger)
```

### Change Error Correction Level

In `generate_fixed.php`:

```php
'eccLevel' => QRCode::ECC_L,  // L, M, Q, or H
```

- **L** (Low): 7% error correction
- **M** (Medium): 15% error correction  
- **Q** (Quartile): 25% error correction
- **H** (High): 30% error correction

## Troubleshooting

### QR Codes Not Generating

**Problem**: Blank page or errors

**Solution**:
```bash
cd C:\xampp\htdocs\qr
composer install
# Check if vendor folder was created
```

### QR Codes Not Scannable

**Problem**: Phone won't scan QR codes

**Solutions**:
- Use high contrast colors (black on white works best)
- Ensure QR code is at least 2cm x 2cm when printed
- Try increasing error correction level to `ECC_H`
- Make sure you're using `generate_fixed.php` (not `generate.php`)

### Upload Not Working

**Problem**: PDF upload fails

**Solutions**:
- Check `uploads/` folder exists
- Verify file is actually a PDF
- Check file size is under 10MB
- Look at XAMPP error logs: `C:\xampp\apache\logs\error.log`

### Browser Caching Issues

**Problem**: QR code doesn't update

**Solutions**:
- Clear browser cache (Ctrl + Shift + Delete)
- Use Incognito mode (Ctrl + Shift + N)
- Force refresh (Ctrl + F5)

### Composer Not Found

**Problem**: `'composer' is not recognized`

**Solution**:
1. Download Composer from: https://getcomposer.org/Composer-Setup.exe
2. Run installer
3. Point to `C:\xampp\php\php.exe` when asked
4. Restart Command Prompt

## Security Notes

- PDF uploads are validated for type and size
- Filenames are randomized to prevent overwrites
- No user input is executed server-side
- QR content is properly escaped
- Upload folder is isolated

## Browser Support

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+
- Mobile browsers (iOS/Android)

## Contributing

Contributions are welcome! Feel free to:

1. Fork the project
2. Create a feature branch
3. Make your changes
4. Submit a pull request


## Source Use

- **QR Code Library**: [chillerlan/php-qrcode](https://github.com/chillerlan/php-qrcode)
- **Design**: Custom modern UI
- **Icons**: Unicode emoji