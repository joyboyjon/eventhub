# EventHub - Organizator de evenimente

Aplicatie web in care organizatorii publica evenimente, administratorul le aproba,
iar participantii cumpara bilete Standard, VIP sau Student.

## Functionalitati

**Vizitator**
- vede evenimentele care urmeaza (carusel pe prima pagina + lista completa)
- vede detaliile unui eveniment: data, locatie, pret, locuri libere
- isi creeaza cont de participant sau de organizator

**Participant**
- cumpara bilete Standard (pret de baza), VIP (pret dublu) sau Student (reducere 50%)
- vede biletele cumparate si pagina fiecarui bilet (cu cod unic, se poate printa)
- anuleaza un bilet pana la inceperea evenimentului

**Organizator**
- creeaza, editeaza si sterge propriile evenimente, cu imagine
- vede lista de participanti, numarul de bilete pe tipuri si incasarile

**Administrator**
- aproba sau respinge (cu motiv) evenimentele noi sau modificate

## Tehnologii
- PHP 8.2+ (arhitectura MVC proprie, fara framework)
- MySQL / MariaDB
- HTML, CSS (2 fisiere: `main.css` si `responsive.css`), JavaScript
- Composer (autoload PSR-4), PHPUnit 11 (teste)

## Structura
```
app/
  Controllers/   primesc cererea si aleg ce se afiseaza
  Core/          router, clasele de baza Controller si Model, sesiune, view
  Exceptions/    exceptiile aplicatiei
  Models/        interogarile catre baza de date
  Services/      reguli de business (bilete, upload de imagini)
  Tickets/       interfata, clasa abstracta si cele 3 tipuri de bilet
  Views/         paginile HTML
database/        schema.sql si seed.sql (date demo)
public/          singurul folder accesibil din browser (index.php, css, js, imagini)
tests/           testele PHPUnit
```

## Instalare (XAMPP)
1. Copiaza proiectul in `C:\xampp\htdocs\eventhub`.
2. In folderul proiectului ruleaza `composer install`.
3. Porneste Apache si MySQL din XAMPP Control Panel.
4. In phpMyAdmin importa, in ordine, `database/schema.sql` si `database/seed.sql`.
5. Deschide `http://localhost/eventhub/` (vei fi trimis automat in `public/`).

## Conturi demo
Parola pentru toate conturile: `parola123`

| Rol | Email |
| --- | --- |
| Administrator | admin@eventhub.ro |
| Organizator | organizator@eventhub.ro |
| Organizator (al doilea) | organizator2@eventhub.ro |
| Participant | participant@eventhub.ro |

Datele demo acopera fiecare situatie: un eveniment sold out (jazz), unul cu un singur loc
liber (workshop de fotografie), unul in asteptarea aprobarii (ceramica), unul respins
(petrecere) si unul care a avut deja loc (colinde). Datele evenimentelor sunt calculate
fata de momentul importului, asa ca exista mereu evenimente viitoare.

## Teste
```
vendor\bin\phpunit
```
21 de teste pentru calculul preturilor, crearea biletelor si regulile de cumparare si anulare
(sold out, eveniment expirat, limita de 5 bilete pe eveniment, anulare).

## Cerinte acoperite

| Cerinta | Unde |
| --- | --- |
| MVC | `app/Models`, `app/Views`, `app/Controllers`, `app/Core/Router.php` |
| Clase | modele, controllere, servicii, clasele de bilete |
| Interfata | `app/Tickets/TicketInterface.php` |
| Mostenire | `Ticket` -> `StandardTicket`, `VipTicket`, `StudentTicket`; `Controller` -> controllere; `Model` -> modele; `AppException` -> exceptii |
| Exceptii | `SoldOutException`, `EventExpiredException`, `TicketLimitException`, `InvalidImageException`, `NotFoundException`, `ForbiddenException` |
| Autentificare si autorizare | `AuthController`, `Controller::requireRole()`, verificarea proprietarului la evenimente si bilete |
| Carusel | `app/Views/home/index.php` + `public/js/carousel.js` (sageti, puncte, autoplay, swipe) |
| Responsive | `public/css/responsive.css` (tableta sub 900px, telefon sub 600px) |
| Teste | `tests/TicketPriceTest.php`, `tests/TicketServiceTest.php` |

## Securitate
- **SQL Injection:** toate interogarile folosesc PDO cu prepared statements.
- **XSS:** orice valoare afisata trece prin `e()` (`htmlspecialchars`).
- **CSRF:** fiecare formular POST are un token, verificat automat in `Controller`.
- **Parole:** salvate doar ca hash (`password_hash` / `password_verify`).
- **Sesiuni:** ID nou la login, cookie `HttpOnly` si `SameSite`, mod strict.
- **Upload:** se verifica tipul real al imaginii si dimensiunea; fisierul primeste un nume aleator.
- **Autorizare:** fiecare actiune verifica rolul si, unde e cazul, proprietarul resursei.
- **Modificari doar prin POST:** stergere, anulare, aprobare, logout.
- **Acces la fisiere:** `.htaccess` blocheaza din browser tot ce nu este in `public/`.
- **Antete HTTP:** `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`.
- **Erori:** in productie (`debug => false` in `app/config.php`) utilizatorul vede doar o pagina prietenoasa.