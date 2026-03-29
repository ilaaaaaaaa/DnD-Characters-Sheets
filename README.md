# ⚔️ Il Grimorio dei Personaggi — D&D Character Sheets

> 🇮🇹 [Italiano](#-descrizione) &nbsp;|&nbsp; 🇬🇧 [English](#-description)

---

## 🇮🇹 Descrizione

**Il Grimorio dei Personaggi** è un sito web personale per archiviare e visualizzare i propri personaggi di *Dungeons & Dragons* dal punto di vista del player. Costruito con PHP e MySQL su XAMPP, permette di gestire schede complete con statistiche, background, inventario e immagini di ispirazione.

### ✨ Funzionalità

- 📋 **Lista personaggi** — homepage con hero section, banner personalizzabile e statistiche rapide (totale personaggi, livello medio, livello massimo)
- ➕ **Aggiunta personaggio** — form completo con nome, razza, classe, livello, le 6 statistiche D&D (FOR, DES, COS, INT, SAG, CAR), background, inventario, immagine e banner
- 🔍 **Scheda personaggio** — pagina di dettaglio con banner hero, immagine nella sidebar, modificatori calcolati automaticamente secondo le regole ufficiali D&D, background e inventario
- ✏️ **Modifica** — aggiornamento di tutti i campi con anteprima delle immagini già caricate
- 🗑️ **Eliminazione** — rimozione del personaggio e dei file immagine dal server
- 🧭 **Navbar** — navigazione sticky con voce attiva evidenziata

### 🛠️ Tecnologie

| Tecnologia | Utilizzo |
|---|---|
| **PHP 8** | Backend, logica CRUD, gestione upload |
| **MySQL** | Database dei personaggi |
| **PDO** | Connessione sicura al database con prepared statements |
| **XAMPP** | Ambiente di sviluppo locale (Apache + MySQL) |
| **CSS3** | Tema fantasy/medievale custom, layout responsive |
| **Google Fonts** | Cinzel, Crimson Text |

### 📸 Screenshot

> *Homepage con hero section*

![Homepage](screenshots/home.png)

> *Scheda personaggio con banner e sidebar*

![Scheda personaggio](screenshots/personaggio.png)

> *Form di aggiunta personaggio*

![Aggiungi](screenshots/aggiungi.png)

### 🚀 Installazione

1. Installa [XAMPP](https://www.apachefriends.org/) e avvia **Apache** e **MySQL**
2. Clona o scarica questo repository nella cartella `htdocs`:
   ```
   C:\xampp\htdocs\DnD Characters Sheets\
   ```
3. Apri **phpMyAdmin** (`http://localhost/phpmyadmin`) ed esegui questo SQL:
   ```sql
   CREATE DATABASE dnd_personaggi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

   USE dnd_personaggi;

   CREATE TABLE personaggi (
       id INT AUTO_INCREMENT PRIMARY KEY,
       nome VARCHAR(100) NOT NULL,
       razza VARCHAR(50) NOT NULL,
       classe VARCHAR(50) NOT NULL,
       livello INT NOT NULL DEFAULT 1,
       forza INT NOT NULL DEFAULT 10,
       destrezza INT NOT NULL DEFAULT 10,
       costituzione INT NOT NULL DEFAULT 10,
       intelligenza INT NOT NULL DEFAULT 10,
       saggezza INT NOT NULL DEFAULT 10,
       carisma INT NOT NULL DEFAULT 10,
       background TEXT,
       inventario TEXT,
       immagine VARCHAR(255),
       banner VARCHAR(255)
   );
   ```
4. Apri il browser su `http://localhost/DnD%20Characters%20Sheets/`

> 💡 Per il banner della homepage, carica un'immagine nella cartella `uploads/` e rinominala `hero.jpg` (o `.png`, `.webp`)

---

## 🇬🇧 Description

**Il Grimorio dei Personaggi** *(The Grimoire of Characters)* is a personal web application to archive and showcase your *Dungeons & Dragons* player characters. Built with PHP and MySQL on XAMPP, it lets you manage full character sheets including stats, backstory, inventory, and inspiration images.

### ✨ Features

- 📋 **Character list** — homepage with hero section, customizable banner and quick stats (total characters, average level, max level)
- ➕ **Add character** — full form with name, race, class, level, all 6 D&D ability scores (STR, DEX, CON, INT, WIS, CHA), backstory, inventory, portrait and banner
- 🔍 **Character sheet** — detail page with hero banner, portrait in sidebar, ability modifiers calculated automatically following official D&D rules, backstory and inventory
- ✏️ **Edit** — update all fields with preview of already uploaded images
- 🗑️ **Delete** — removes the character and its image files from the server
- 🧭 **Navbar** — sticky navigation with active page highlight

### 🛠️ Technologies

| Technology | Usage |
|---|---|
| **PHP 8** | Backend, CRUD logic, file upload handling |
| **MySQL** | Character database |
| **PDO** | Secure database connection with prepared statements |
| **XAMPP** | Local development environment (Apache + MySQL) |
| **CSS3** | Custom fantasy/medieval theme, responsive layout |
| **Google Fonts** | Cinzel, Crimson Text |

### 📸 Screenshots

> *Homepage with hero section*

![Homepage](screenshots/home.png)

> *Character sheet with banner and sidebar*

![Character sheet](screenshots/personaggio.png)

> *Add character form*

![Add character](screenshots/aggiungi.png)

### 🚀 Installation

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**
2. Clone or download this repository into the `htdocs` folder:
   ```
   C:\xampp\htdocs\DnD Characters Sheets\
   ```
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`) and run the following SQL:
   ```sql
   CREATE DATABASE dnd_personaggi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

   USE dnd_personaggi;

   CREATE TABLE personaggi (
       id INT AUTO_INCREMENT PRIMARY KEY,
       nome VARCHAR(100) NOT NULL,
       razza VARCHAR(50) NOT NULL,
       classe VARCHAR(50) NOT NULL,
       livello INT NOT NULL DEFAULT 1,
       forza INT NOT NULL DEFAULT 10,
       destrezza INT NOT NULL DEFAULT 10,
       costituzione INT NOT NULL DEFAULT 10,
       intelligenza INT NOT NULL DEFAULT 10,
       saggezza INT NOT NULL DEFAULT 10,
       carisma INT NOT NULL DEFAULT 10,
       background TEXT,
       inventario TEXT,
       immagine VARCHAR(255),
       banner VARCHAR(255)
   );
   ```
4. Open your browser at `http://localhost/DnD%20Characters%20Sheets/`

> 💡 For the homepage banner, upload any image to the `uploads/` folder and rename it `hero.jpg` (or `.png`, `.webp`)

---

*Made with 🎲 by ilaaaaaaaa, a D&D player, for D&D players.*
