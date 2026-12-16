-- EventHub: date demo
-- Ruleaza dupa schema.sql. Parola pentru toate conturile: parola123

USE eventhub;

INSERT INTO categories (name, color) VALUES
    ('Concert', '#e11d48'),
    ('Workshop', '#2563eb'),
    ('Conferință', '#7c3aed'),
    ('Sport', '#16a34a'),
    ('Teatru', '#d97706');

INSERT INTO users (name, email, password_hash, role) VALUES
    ('Admin EventHub', 'admin@eventhub.ro', '$2y$10$fPIaoaIcJVvn3XqGPe46nevzUz.JGXahDNNQumlPRUYkJMcO56Bb6', 'admin'),
    ('Ana Popescu', 'organizator@eventhub.ro', '$2y$10$fPIaoaIcJVvn3XqGPe46nevzUz.JGXahDNNQumlPRUYkJMcO56Bb6', 'organizer'),
    ('Mihai Ionescu', 'participant@eventhub.ro', '$2y$10$fPIaoaIcJVvn3XqGPe46nevzUz.JGXahDNNQumlPRUYkJMcO56Bb6', 'participant');