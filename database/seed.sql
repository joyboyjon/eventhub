-- EventHub: date demo
-- Ruleaza dupa schema.sql. Parola pentru toate conturile: parola123
-- Datele evenimentelor sunt relative la momentul importului (NOW()),
-- ca demo-ul sa aiba mereu evenimente viitoare.

USE eventhub;
SET NAMES utf8mb4;

INSERT INTO categories (id, name, color) VALUES
    (1, 'Concert', '#e11d48'),
    (2, 'Workshop', '#2563eb'),
    (3, 'Conferință', '#7c3aed'),
    (4, 'Sport', '#16a34a'),
    (5, 'Teatru', '#d97706');

INSERT INTO users (id, name, email, password_hash, role) VALUES
    (1, 'Admin EventHub', 'admin@eventhub.ro', '$2y$10$fPIaoaIcJVvn3XqGPe46nevzUz.JGXahDNNQumlPRUYkJMcO56Bb6', 'admin'),
    (2, 'Ana Popescu', 'organizator@eventhub.ro', '$2y$10$fPIaoaIcJVvn3XqGPe46nevzUz.JGXahDNNQumlPRUYkJMcO56Bb6', 'organizer'),
    (3, 'Mihai Ionescu', 'participant@eventhub.ro', '$2y$10$fPIaoaIcJVvn3XqGPe46nevzUz.JGXahDNNQumlPRUYkJMcO56Bb6', 'participant'),
    (4, 'Radu Marin', 'organizator2@eventhub.ro', '$2y$10$fPIaoaIcJVvn3XqGPe46nevzUz.JGXahDNNQumlPRUYkJMcO56Bb6', 'organizer');

INSERT INTO events (id, organizer_id, category_id, title, description, location, city, event_date, capacity, base_price, image, status, rejection_reason) VALUES
    (1, 2, 1, 'Seară de rock în aer liber',
        'Trei trupe locale urcă pe scenă pentru o seară plină de energie. Porțile se deschid cu o oră înainte de concert, iar în incintă găsești food trucks și zonă de relaxare.',
        'Arenele Romane', 'București', DATE_ADD(CURDATE() + INTERVAL 20 HOUR, INTERVAL 12 DAY), 500, 120.00,
        'images/demo/concert-rock.jpg', 'approved', NULL),
    (2, 2, 2, 'Workshop: introducere în fotografie',
        'Înveți bazele expunerii, compoziției și luminii naturale. Workshop practic, în grupuri mici. Adu-ți aparatul foto sau telefonul.',
        'Casa de Cultură a Studenților', 'Cluj-Napoca', DATE_ADD(CURDATE() + INTERVAL 10 HOUR, INTERVAL 7 DAY), 3, 80.00,
        'images/demo/workshop-foto.jpg', 'approved', NULL),
    (3, 4, 3, 'Conferința Tech Future',
        'O zi întreagă de prezentări despre inteligență artificială, cloud și securitate, susținute de ingineri din companii locale și internaționale. Include pauze de networking.',
        'Palas Congress Hall', 'Iași', DATE_ADD(CURDATE() + INTERVAL 9 HOUR, INTERVAL 20 DAY), 300, 250.00,
        'images/demo/conferinta-tech.jpg', 'approved', NULL),
    (4, 4, 4, 'Semimaratonul de iarnă',
        'Traseu de 21 km prin centrul orașului și pe malul râului. Există și o cursă de 5 km pentru începători. Fiecare participant primește medalie și tricou.',
        'Piața Sfatului', 'Brașov', DATE_ADD(CURDATE() + INTERVAL 9 HOUR, INTERVAL 15 DAY), 1000, 60.00,
        'images/demo/semimaraton.jpg', 'approved', NULL),
    (5, 2, 5, 'O scrisoare pierdută',
        'Comedia lui I. L. Caragiale într-o montare nouă, cu o distribuție tânără. Spectacolul durează aproximativ două ore, cu o pauză.',
        'Teatrul Național', 'Timișoara', DATE_ADD(CURDATE() + INTERVAL 19 HOUR, INTERVAL 9 DAY), 150, 70.00,
        'images/demo/teatru.jpg', 'approved', NULL),
    (6, 2, 1, 'Jazz acustic la lumina lumânărilor',
        'Un trio de jazz cântă standarde și compoziții proprii într-un cadru intim, la lumina lumânărilor. Număr foarte mic de locuri.',
        'Cafeneaua Atelier', 'Sibiu', DATE_ADD(CURDATE() + INTERVAL 20 HOUR, INTERVAL 5 DAY), 2, 90.00,
        'images/demo/jazz.jpg', 'approved', NULL),
    (7, 2, 2, 'Workshop de ceramică pentru începători',
        'Modelezi primul tău vas la roata olarului, ghidat de un ceramist cu experiență. Materialele și arderea pieselor sunt incluse în preț.',
        'Atelierul de Lut', 'Cluj-Napoca', DATE_ADD(CURDATE() + INTERVAL 11 HOUR, INTERVAL 25 DAY), 12, 150.00,
        'images/demo/ceramica.jpg', 'pending', NULL),
    (8, 2, 1, 'Concert de colinde',
        'Corul orașului interpretează colinde tradiționale și cântece de iarnă. Intrarea copiilor sub 7 ani este gratuită.',
        'Catedrala Mitropolitană', 'București', DATE_SUB(CURDATE() + INTERVAL 18 HOUR, INTERVAL 3 DAY), 200, 40.00,
        'images/demo/colinde.jpg', 'approved', NULL),
    (9, 2, 1, 'Petrecere de weekend',
        'Muzică și distracție. Mai multe detalii vor fi anunțate în curând.',
        'Club Central', 'Constanța', DATE_ADD(CURDATE() + INTERVAL 22 HOUR, INTERVAL 30 DAY), 100, 50.00,
        'images/demo/concert-rock.jpg', 'rejected', 'Descrierea este prea vagă. Adaugă programul și artiștii.');

-- Evenimentul 6 (jazz) are toate cele 2 locuri ocupate: demonstreaza starea "Sold out".
-- Evenimentul 2 (fotografie) mai are un singur loc liber din 3.
INSERT INTO tickets (event_id, user_id, type, price_paid, code, status) VALUES
    (6, 3, 'standard', 90.00, 'EVH-7K2M9Q', 'active'),
    (6, 3, 'vip', 180.00, 'EVH-P4X8TB', 'active'),
    (2, 3, 'student', 40.00, 'EVH-H3N6WD', 'active'),
    (2, 3, 'standard', 80.00, 'EVH-R8C2LF', 'active'),
    (1, 3, 'vip', 240.00, 'EVH-Z5Q7MA', 'cancelled');