# GhostCMS

Un CMS per blog ispirato a [Ghost](https://ghost.org), realizzato con Laravel. È un progetto personale, non affiliato a Ghost Foundation.

![Elenco dei post](docs/posts.webp)

| Tema scuro | Editor | Mobile |
|---|---|---|
| ![Tema scuro](docs/posts-scuro.webp) | ![Creazione di un post](docs/nuovo-post.webp) | <img src="docs/posts-mobile.webp" alt="Elenco su mobile" width="200"> |

## Cosa fa

- Registrazione, accesso e modifica del profilo.
- Post in bozza, programmati o pubblicati, con tag, categoria e immagine.
- I post programmati diventano pubblici da soli alla data scelta, senza cron.
- Filtri per autore, tag e categoria.
- Galleria personale di immagini riutilizzabili nei post.
- Tema chiaro e scuro, interfaccia adatta anche al telefono.

I post pubblicati sono visibili a tutti gli utenti registrati; bozze e programmati solo all'autore. La pagina pubblica `/YourSite` è una vetrina statica e non elenca i post.

## Tecnologie

Laravel 13, PHP 8.3 o successivo, MySQL, Blade, Bootstrap 5.3 e Vite 8.

## Installazione

Servono PHP 8.3+, [Composer](https://getcomposer.org), Node.js 20.19+ o 22.12+ e MySQL.

```bash
git clone https://github.com/michelemammucari/GhostCMS.git
cd GhostCMS
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Crea un database vuoto, inserisci i suoi dati in `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), poi:

```bash
php artisan migrate
npm run build
php artisan serve
```

Apri <http://localhost:8000> e crea un account da "Get started here".

Le date usano il fuso orario di `APP_TIMEZONE`. Per caricare immagini fino a 5 MB, in `php.ini` servono `upload_max_filesize` e `post_max_size` di almeno 6 MB: il valore predefinito di PHP per i singoli file è 2 MB.

## Aggiornare un'installazione precedente

1. Fai un backup del database e **copia altrove il tuo `.env`**: non è più versionato, quindi Git lo elimina dalla cartella quando passi a questa versione.
2. Crea il nuovo `.env` da `.env.example` e genera una nuova chiave con `php artisan key:generate`.
3. Esegui `composer install`, `npm install`, `npm run build` e `php artisan migrate`.

La migrazione si ferma se più utenti hanno la stessa email e indica quali: correggili e rilanciala. Le vecchie password continuano a funzionare.

La versione precedente salvava una categoria sbagliata nei nuovi post. L'errore è corretto, ma le categorie dei post già esistenti vanno controllate a mano.

## Sviluppo

```bash
npm run dev            # ricarica automatica di CSS, JS e viste
php artisan test       # test, su un database SQLite in memoria
vendor/bin/pint        # formattazione del codice
```

| Cartella | Contenuto |
|---|---|
| `app/Http/Controllers`, `app/Http/Requests` | Pagine e regole di validazione |
| `app/Policies` | Chi può vedere e modificare cosa |
| `app/Support/ImageStore.php` | Salvataggio ed eliminazione delle immagini |
| `resources/views` | Viste e componenti Blade |
| `resources/css`, `resources/js` | Stile e comportamento, compilati da Vite |

In produzione imposta `APP_ENV=production` e `APP_DEBUG=false`.
