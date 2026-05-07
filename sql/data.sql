INSERT INTO agences (nom_ville) VALUES
('Paris'),
('Lyon'),
('Marseille'),
('Toulouse'),
('Nice'),
('Nantes'),
('Strasbourg'),
('Montpellier'),
('Bordeaux'),
('Lille'),
('Rennes'),
('Reims');

INSERT INTO users (nom, prenom, telephone, email, password, role) VALUES

('Martin','Alexandre','0612345678','alexandre.martin@email.fr','$2y$10$rHC5si4R/muV0VqcTWxU1OHoJuN4AxS6xKV1XbC1CaVysGclEXgCm','admin'),
('Dubois','Sophie','0698765432','sophie.dubois@email.fr','$2y$10$Oh3.qnFm/oWYzVp2iOk1eeH0nLJrsOsJU3qTHLVUOUhQrigBhGRQ..','user'),
('Bernard','Julien','0622446688','julien.bernard@email.fr','$2y$10$Oh3.qnFm/oWYzVp2iOk1eeH0nLJrsOsJU3qTHLVUOUhQrigBhGRQ.','user'),
('Moreau','Camille','0611223344','camille.moreau@email.fr','$2y$10$Oh3.qnFm/oWYzVp2iOk1eeH0nLJrsOsJU3qTHLVUOUhQrigBhGRQ.','user'),
('Lefèvre','Lucie','0777889900','lucie.lefevre@email.fr','$2y$10$Oh3.qnFm/oWYzVp2iOk1eeH0nLJrsOsJU3qTHLVUOUhQrigBhGRQ.','user'),
('Leroy','Thomas','0655443322','thomas.leroy@email.fr','$2y$10$Oh3.qnFm/oWYzVp2iOk1eeH0nLJrsOsJU3qTHLVUOUhQrigBhGRQ.','user'),
('Roux','Chloé','0633221199','chloe.roux@email.fr','$2y$10$Oh3.qnFm/oWYzVp2iOk1eeH0nLJrsOsJU3qTHLVUOUhQrigBhGRQ.','user'),
('Petit','Maxime','0766778899','maxime.petit@email.fr','$2y$10$Oh3.qnFm/oWYzVp2iOk1eeH0nLJrsOsJU3qTHLVUOUhQrigBhGRQ.','user'),
('Garnier','Laura','0688776655','laura.garnier@email.fr','$2y$10$Oh3.qnFm/oWYzVp2iOk1eeH0nLJrsOsJU3qTHLVUOUhQrigBhGRQ.','user'),
('Dupuis','Antoine','0744556677','antoine.dupuis@email.fr','$2y$10$Oh3.qnFm/oWYzVp2iOk1eeH0nLJrsOsJU3qTHLVUOUhQrigBhGRQ.','user'),
('Lefebvre','Emma','0699887766','emma.lefebvre@email.fr','$2y$10$Oh3.qnFm/oWYzVp2iOk1eeH0nLJrsOsJU3qTHLVUOUhQrigBhGRQ.','user'),
('Fontaine','Louis','0655667788','louis.fontaine@email.fr','$2y$10$Oh3.qnFm/oWYzVp2iOk1eeH0nLJrsOsJU3qTHLVUOUhQrigBhGRQ.','user'),
('Chevalier','Clara','0788990011','clara.chevalier@email.fr','$2y$10$Oh3.qnFm/oWYzVp2iOk1eeH0nLJrsOsJU3qTHLVUOUhQrigBhGRQ.','user'),
('Robin','Nicolas','0644332211','nicolas.robin@email.fr','$2y$10$Oh3.qnFm/oWYzVp2iOk1eeH0nLJrsOsJU3qTHLVUOUhQrigBhGRQ.','user'),
('Gauthier','Marine','0677889922','marine.gauthier@email.fr','$2y$10$Oh3.qnFm/oWYzVp2iOk1eeH0nLJrsOsJU3qTHLVUOUhQrigBhGRQ.','user'),
('Fournier','Pierre','0722334455','pierre.fournier@email.fr','$2y$10$Oh3.qnFm/oWYzVp2iOk1eeH0nLJrsOsJU3qTHLVUOUhQrigBhGRQ.','user'),
('Girard','Sarah','0688665544','sarah.girard@email.fr','$2y$10$Oh3.qnFm/oWYzVp2iOk1eeH0nLJrsOsJU3qTHLVUOUhQrigBhGRQ.','user'),
('Lambert','Hugo','0611223366','hugo.lambert@email.fr','$2y$10$Oh3.qnFm/oWYzVp2iOk1eeH0nLJrsOsJU3qTHLVUOUhQrigBhGRQ.','user'),
('Masson','Julie','0733445566','julie.masson@email.fr','$2y$10$Oh3.qnFm/oWYzVp2iOk1eeH0nLJrsOsJU3qTHLVUOUhQrigBhGRQ.','user'),
('Henry','Arthur','0666554433','arthur.henry@email.fr','$2y$10$Oh3.qnFm/oWYzVp2iOk1eeH0nLJrsOsJU3qTHLVUOUhQrigBhGRQ.','user');

INSERT INTO trajets (depart_agence_id, arrivee_agence_id, date_depart, date_arrivee, places_totales, places_libres, conducteur_id) VALUES
(1, 2, '2026-06-21 08:00:00', '2026-06-21 10:30:00', 4, 3, 1);