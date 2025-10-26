# License Plate Recognition (LPR)

Robust web-based License Plate Recognition system combining a PHP admin dashboard with a Python OpenCV/Tesseract pipeline for plate detection and OCR. Includes vehicle/user management, plate logs, and metrics.

Author: Shaibu Abdullateef (latimax4all@gmail.com)


## Overview
- PHP admin panel for managing users, vehicles, plates, and viewing real-time metrics.
- Python script (lpr.py) performs plate detection and OCR.
- MySQL database integration (XAMPP friendly).
- Frontend built with Bootstrap, DataTables, ApexCharts, and supporting JS libraries.


## Repository Structure (key paths)
- /admin: Admin dashboard (PHP)
  - /admin/api: JSON endpoints for dashboard widgets
  - /admin/assets: Admin UI (CSS, JS, images)
- /assets: Public site assets (CSS, JS, images)
- Database.php: Database connection helper
- lpr.py: Python LPR pipeline
- README.md: This file


## Features
- User authentication and admin roles
- Vehicle CRUD (add, edit, delete, view)
- Plate logs with search, filter, and export via DataTables
- Dashboard metrics (recent plates, summaries, charts)
- Manual plate detection trigger from admin panel
- Modular frontend assets and reusable layout components


## Requirements
- PHP 8.x with extensions: mysqli, json, gd
- MySQL/MariaDB 10.x
- Python 3.9+ (recommended)
- Windows (project paths indicate XAMPP on Windows) or Linux/macOS equivalents
- Tesseract OCR (if used by lpr.py) installed and available on PATH


## Quick Start

### 1) PHP/XAMPP setup
1. Place project under XAMPP htdocs, e.g.
   C:\xampp\htdocs\plate-recognition or c:\xampp_2\htdocs\hosting\plate-recognition
2. Create a MySQL database (e.g., lpr_db) and import provided SQL (if available). If not provided, create required tables according to admin/*.php usage (users, vehicles, plates, etc.).
3. Configure Database.php with your DB credentials:
   - host, username, password, database
4. Start Apache and MySQL from XAMPP Control Panel.
5. Visit http://localhost/plate-recognition or the actual path you configured.


### 2) Python environment
You have two options: use the provided virtual environment archive or create from scratch.

Option A: Download prebuilt venv (Windows, Python 3.10+)
Create venv locally
- Windows (cmd):
  python -m venv venv
  venv\Scripts\activate
- Linux/macOS:
  python3 -m venv venv
  source venv/bin/activate
- Install dependencies:
  pip install --upgrade pip
  pip install opencv-python pillow pytesseract numpy imutils requests flask
- If Tesseract is used: install the Tesseract binary and set TESSDATA_PREFIX if needed.


## Running License Plate Recognition (Python)
1. Activate the Python environment (see above).
2. Ensure Tesseract is installed (if used) and accessible.
3. Run:
   python lpr.py
4. Depending on lpr.py implementation, it may:
   - Process images from a folder or webcam
   - Send results to the PHP backend or save to DB/files
   Check lpr.py for available arguments or hardcoded paths.


## Linking Python with PHP backend
- The admin panel contains actions like process-detection.php and detection pages under /admin.
- Typical flows:
  - Python detects a plate, posts JSON to an API endpoint (e.g., admin/api/* or process-detection.php).
  - PHP writes to MySQL and updates dashboard widgets.
- Ensure endpoints in PHP are reachable (http://localhost/...) and CORS/auth as needed.


## Configuration
- Database.php: set DB credentials and options.
- admin/api/*.php: verify endpoints expect the payload your Python script sends.
- lpr.py: update any camera paths, image sources, and API URLs.


## Security & Production Notes
- Change default credentials and secure admin routes.
- Validate and sanitize all user inputs (SQL injection, XSS).
- Store secrets in environment variables or a config file excluded from VCS.
- Serve PHP behind HTTPS and configure proper file permissions.
- For Python services, consider a dedicated process manager and avoid running as admin.


## Troubleshooting
- Blank pages or errors: enable PHP error reporting in php.ini or add ini_set('display_errors', 1); for debugging.
- DB connection failures: test with a simple mysqli_connect snippet using Database.php settings.
- Python cannot find Tesseract: ensure tesseract.exe is on PATH or set pytesseract.pytesseract.tesseract_cmd.
- OpenCV camera issues: verify camera index (0/1/2) and permissions.


## Development Tips
- Use virtual hosts in Apache for cleaner URLs.
- Use Composer and a router for larger PHP codebases.
- Add a requirements.txt for Python to lock dependencies.
- Add .env handling (phpdotenv) for configuration.


## Suggested Python requirements.txt
If you prefer not to use the prebuilt venv, create requirements.txt with:

opencv-python
pillow
pytesseract
numpy
imutils
requests
flask

Install with:
- pip install -r requirements.txt


## License
This project is provided as-is by Shaibu Abdullateef. Ensure compliance with third-party library licenses (Bootstrap, jQuery, ApexCharts, etc.).