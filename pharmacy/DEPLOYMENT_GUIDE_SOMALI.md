# Sida System-ka Online looga dhigo (Deployment Guide)

Si aad system-kan "Kulan Pharmacy" online uga dhigto, raac talaabooyinkan hoose:

## 1. Iibso Domain iyo Hosting
Waxaad u baahantahay meel system-ka uu dego (Hosting) iyo magac (Domain). Shirkadaha caanka ah waxaa ka mid ah:
- **Hostinger** (Waa raqiis, waana fiican yahay)
- **Bluehost**
- **Namecheap**

Markaad iibsato, waxaad helaysaa **cPanel** (Control Panel) oo aad wax walba ka maamuli karto.

## 2. Diyaari Database-kaaga (Local)
1. Fur **XAMPP** oo tag **phpMyAdmin** (http://localhost/phpmyadmin).
2. Dooro database-kaaga `pharmacy_db`.
3. Guji batoonka kore ee **Export**.
4. Guji **Go** si aad u soo dejiso faylka SQL (tusaale: `pharmacy_db.sql`).

## 3. Upload-garee Database-ka (Live Server)
1. Gal **cPanel-ka** hosting-kaaga.
2. Tag qeybta **Databases** > **MySQL Database Wizard**.
3. Samee Database cusub (tusaale: `magaca_pharmacy`).
4. Samee User cusub oo database-ka ah iyo Password (sii password adag).
5. Isku xir User-ka iyo Database-ka (sii "All Privileges").
6. Tag **phpMyAdmin** ee cPanel-ka.
7. Dooro database-ka cusub ee aad sameysay.
8. Guji **Import**, dooro faylkii aad kombiyuutarkaaga kasoo qaaday (`pharmacy_db.sql`), kadibna 'Go'.

## 4. Upload-garee Faylasha System-ka
1. Tag **cPanel** > **File Manager**.
2. Tag galka **public_html** (halkan waa meesha dadka ay ka arkayaan website-ka).
3. Dooro dhamaan faylasha ku jira galka `c:\xampp\htdocs\pharmacy` ee kombiyuutarkaaga.
4. U beddel ZIP file (Right click > Send to > Compressed folder).
5. Upload-garee ZIP file-kaas gal **public_html** dhexdiisa.
6. Right-click ku dheh ZIP-ka, oo dooro **Extract**.

## 5. Beddel Configuration-ka
Waa inaad system-ka u sheegtaa database-ka cusub iyo website-ka cusub.

### A. Beddel Database Connection
Fur file-ka `config/Database.php` ee ku jira cPanel, waxaadna beddeshaa qeybahan:

```php
// config/Database.php

private $host = "localhost"; // Badanaa waa 'localhost' sideeda ayuu ahaanayaa
private $db_name = "magaca_database_ka_cusub"; // Magacii aad cPanel ka sameysay
private $username = "magaca_user_ka_cusub";   // Userkii aad cPanel ka sameysay
private $password = "password_ka_aad_sameysay"; // Password-kii user-ka
```

### B. Beddel Website URL
Fur file-ka `config/app.php` ee ku jira cPanel:

```php
// config/app.php

// Haddii uu website-ka leeyahay SSL (qufulka), isticmaal https
define('BASE_URL', 'https://www.magaca-website-kaaga.com/'); 
```

## 6. Tijaabi System-ka
Gali magaca website-kaaga browser-ka. Haddii wax walba sax yihiin, system-ka waa inuu shaqeeyaa.

### Ciladaha Iman kara (Troubleshooting):
- **Database Connection Error**: Hubi $username iyo $password-ka `config/Database.php`. Xusuusnow, hosting-ka qaarkood waxay magaca user-ka ku daraan prefix (tusaale `username_pharmacy`).

## 7. Ikhtiyaaraad Lacag La'aan ah (Free Options)

Haddii aadan rabin inaad lacag bixiso hadda, waxaad haysataa laba wado:

### A. Hosting Lacag La'aan ah (Free Hosting)
Waxaa jira shirkado bixiya hosting bilaash ah, laakiin way gaabis yihiin, mararka qaarna way iska xirmaan. **Laguma talinayo ganacsi dhab ah**, laakiin tijaabo way ku fiican yihiin.
- **InfinityFree**: Waa mid caan ah oo bixiya MySQL iyo PHP.
- **000webhost**: Waa mid kale oo Hostinger leedahay.

Habka loo isticmaalo waa la mid kan kore (Cpanel), laakiin xaddidaad (limit) ayuu leeyahay xaga xajmiga iyo xawaaraha.

### B. Shabakadda Gudaha (Local Network / LAN) - **WAA TAN UGU FIICAN DUKAANKA**
Haddii aad rabto in aad system-ka ka isticmaasho dukaanka dhexdiisa oo kaliya (kombiyuutaro kale ama mobaylo isla WiFi-ga ku xiran), uma baahnid internet hosting.

1. Hubi in dhammaan qalabka (Computers/Mobiles) ay ku xiran yihiin isku **WiFi**.
2. Ogow **IP Address-ka** kombiyuutarka uu saaran yahay XAMPP.
   - Fur 'CMD' (Command Prompt).
   - Qor `ipconfig`.
   - Raadi `IPv4 Address` (tusaale: `192.168.1.5`).
3. Tag `config/app.php` oo beddel `BASE_URL`:
   ```php
   define('BASE_URL', 'http://192.168.1.5/pharmacy/'); // Ku beddel IP-gaaga saxda ah
   ```
4. Haddii aad rabto inaad ka gasho Mobile ama Laptop kale, kaliya browser-ka geli: `http://192.168.1.5/pharmacy`

**Fiiro Gaar ah:** Laptop-ka server-ka ah (kan XAMPP ku jiro) waa inuu shidan yahay mar walba, waana inaysan firewall-ka Windows hor istaagin connection-ka.

