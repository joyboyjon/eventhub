# EventHub - Organizator de evenimente

Aplicatie web in care organizatorii publica evenimente, administratorul le aproba,
iar participantii cumpara bilete Standard, VIP sau Student.

## Tehnologii
- PHP 8.1+ (arhitectura MVC proprie, fara framework)
- MySQL / MariaDB
- HTML, CSS, JavaScript
- Composer (autoload), PHPUnit (teste)

## Instalare
1. Copiaza proiectul in `htdocs/eventhub` (XAMPP).
2. Ruleaza `composer install` in folderul proiectului.
3. In phpMyAdmin importa, in ordine, `database/schema.sql` si `database/seed.sql`.
4. Deschide `http://localhost/eventhub/public/`.

## Conturi demo
Parola pentru toate conturile: `parola123`

| Rol | Email |
| --- | --- |
| Administrator | admin@eventhub.ro |
| Organizator | organizator@eventhub.ro |
| Participant | participant@eventhub.ro |