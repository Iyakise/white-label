================================================================
  NEXORA — Multi-Industry Vertical Business Platform
  Version 1.0.0 | Built with PHP + MySQL
================================================================

Thank you for purchasing Nexora! This file will get you up
and running in under 10 minutes.

----------------------------------------------------------------
  WHAT IS NEXORA?
----------------------------------------------------------------

Nexora is a self-hosted, white-label business management
platform that works for four different industries:

  - Construction  (projects, tasks, sites, clients, portfolio)
  - Healthcare    (patients, appointments, doctors, booking)
  - Real Estate   (properties, leads, viewings, agents, portal)
  - Legal         (cases, clients, lawyers, documents, billing)

Each industry gets its own dashboard, navigation, workflows
and a public-facing portal — all from one installation.

----------------------------------------------------------------
  WHAT'S IN THIS PACKAGE
----------------------------------------------------------------

  nexora/              Main application folder
  documentation.html   Full documentation (open in browser)
  README.txt           This file

----------------------------------------------------------------
  SERVER REQUIREMENTS
----------------------------------------------------------------

  PHP           7.4 or higher (8.1 / 8.2 recommended)
  MySQL         5.7 or higher
  Web server    Apache (with mod_rewrite) or Nginx
  PHP extensions: PDO, PDO_MySQL, mbstring, fileinfo

  Works on: WAMP, XAMPP, Laragon, cPanel shared hosting,
            Hostinger, Namecheap, any LAMP VPS

----------------------------------------------------------------
  QUICK INSTALLATION (5 steps)
----------------------------------------------------------------

  STEP 1 — Create a database
  ---------------------------
  Log in to phpMyAdmin or your hosting control panel.
  Create a new MySQL database and note down:
    - Database name
    - Database username
    - Database password
    - Host (usually: localhost)

  STEP 2 — Upload files
  ----------------------
  Upload the entire nexora/ folder to your server.

  Local (WAMP):    C:\wamp64\www\nexora\
  Local (XAMPP):   C:\xampp\htdocs\nexora\
  Live server:     public_html/nexora/  (or your preferred path)

  STEP 3 — Open the installer
  ----------------------------
  Visit this URL in your browser:

  Local:   http://localhost/nexora/public/
  Live:    https://yourdomain.com/nexora/public/

  The setup wizard will launch automatically.

  STEP 4 — Follow the 4-step wizard
  -----------------------------------
  1. Select your industry (Construction / Healthcare /
     Real Estate / Legal)
  2. Enter your database credentials
  3. Create your superadmin account (name, email, password)
  4. Click Finish

  STEP 5 — Log in and configure
  ------------------------------
  Go to:  http://localhost/nexora/public/login

  Use the email and password you set in Step 4.

  First things to do after logging in:
    - Settings → Company branding → upload logo + company name
    - Settings → Email (SMTP) → configure your email
    - Users → create accounts for your team

----------------------------------------------------------------
  YOUR PUBLIC PORTAL URLS
----------------------------------------------------------------

  After installation, your public portals are available at:

  Real estate portal:       /nexora/public/portal
  Construction portfolio:   /nexora/public/portfolio
  Healthcare booking:       /nexora/public/book
  Marketing landing page:   /nexora/public/landing.php

  These pages are visible to anyone — no login required.

----------------------------------------------------------------
  SWITCHING BETWEEN INDUSTRIES
----------------------------------------------------------------

  To switch to a different industry module, open:

    nexora/app/config/installed.php

  Change the 'industry' value to one of:

    'construction'   Construction management
    'healthcare'     Healthcare management
    'realestate'     Real estate management
    'legal'          Legal management

  Example:
    return array (
      'industry' => 'realestate',
    );

  IMPORTANT: Run the industry migration SQL before switching.
  Migration files are in:
    nexora/modules/{industry}/migrations/001_{industry}_tables.sql

----------------------------------------------------------------
  EMAIL SETUP (GMAIL)
----------------------------------------------------------------

  1. Enable 2-Step Verification on your Google account
  2. Go to: myaccount.google.com/apppasswords
  3. Create an App Password for "Mail"
  4. Copy the 16-character password
  5. In Nexora: Settings → Email notifications (SMTP)
     - Host: smtp.gmail.com
     - Port: 465
     - Encryption: SSL
     - Username: your Gmail address
     - Password: the 16-character app password
     - Check "Enable email notifications"
  6. Click Save → use "Send test email" to verify

----------------------------------------------------------------
  DEFAULT FOLDER PERMISSIONS
----------------------------------------------------------------

  The following folders must be writable by the web server:

    nexora/public/uploads/           (755 or 775)
    nexora/public/uploads/logos/
    nexora/public/uploads/properties/
    nexora/public/uploads/projects/
    nexora/public/uploads/legal/
    nexora/app/config/

  On Linux/cPanel, set permissions to 755:
    chmod -R 755 nexora/public/uploads/

----------------------------------------------------------------
  INCLUDED FILES & LIBRARIES
----------------------------------------------------------------

  Bootstrap 5.3        UI framework (loaded via CDN)
  Tabler Icons         Icon set (loaded via CDN)
  PHPMailer 6.x        Email library (included in /phpMailer/)

  No Composer required. No npm required.
  No command line access needed.

----------------------------------------------------------------
  WHAT BUYERS CAN AND CANNOT DO
----------------------------------------------------------------

  Regular License (single end product):
    ✓ Use for one project / one client
    ✓ White-label with your own branding
    ✓ Modify the code for your own use
    ✗ Cannot resell or redistribute the source code
    ✗ Cannot use for multiple client projects

  Extended License:
    ✓ Everything in Regular License
    ✓ Use for unlimited projects
    ✓ Use as a SaaS product and charge end users
    ✓ Resell as white-label to clients

----------------------------------------------------------------
  COMMON ISSUES & QUICK FIXES
----------------------------------------------------------------

  Problem: Blank white page
  Fix:     Check PHP version is 7.4+. Enable mod_rewrite
           on Apache. Check .htaccess exists in nexora/public/

  Problem: 404 on all pages except homepage
  Fix:     mod_rewrite is not active. On WAMP: click WAMP
           icon → Apache → Apache modules → rewrite_module

  Problem: Image uploads fail
  Fix:     Check uploads/ folder exists and is writable (755)
           Check PHP upload_max_filesize is at least 10M

  Problem: Emails not sending
  Fix:     Use Gmail App Password, not your account password.
           Check "Enabled" checkbox is ticked in Settings.
           Try port 465 SSL if 587 TLS fails.

  Problem: Booking portal shows no doctors
  Fix:     Add doctors in the admin and mark them as Active.
           Make sure you are on the healthcare module.

  Problem: Portal shows no properties/projects
  Fix:     Edit the property/project → check "Published"
           checkbox → save.

----------------------------------------------------------------
  FULL DOCUMENTATION
----------------------------------------------------------------

  Open documentation.html in your browser for the complete
  guide including:

    - Full installation walkthrough
    - All module features explained
    - Database table reference
    - Customisation guide
    - FAQ (8 common questions)
    - Troubleshooting guide
    - Changelog

----------------------------------------------------------------
  SUPPORT
----------------------------------------------------------------

  For support, please contact the author through the
  marketplace where you purchased this item.

  When requesting support, please include:
    - Your PHP version (phpinfo())
    - Your web server type (Apache / Nginx)
    - Your hosting environment (local / cPanel / VPS)
    - A description of the issue and any error messages

  Response time: 1–2 business days

----------------------------------------------------------------
  THANK YOU
----------------------------------------------------------------

  Thank you for choosing Nexora. We hope it serves your
  business well. If you find it useful, please consider
  leaving a review on the marketplace — it helps us
  continue improving the platform.

================================================================
  Nexora v1.0.0 — https://nexora.app
  Built with PHP + MySQL | Documentation: documentation.html
================================================================
