USE bridal_makeup_booking;

INSERT INTO users (username,email,password_hash,role) VALUES
('Carmen Admin','admin@bridal.local','$2y$10$OiFaSKyYAKs6DiuENHmV1OVXSeZogbe6LqeKoehMdjsT90xJJXJPS','admin'),
('Aline Mutesi','aline@example.com','$2y$10$OiFaSKyYAKs6DiuENHmV1OVXSeZogbe6LqeKoehMdjsT90xJJXJPS','client');

INSERT INTO artists(full_name,phone,portfolio_url,rate) VALUES
('Keza Aline','+250788111222','https://example.com/keza',150000),
('Maya Uwase','+250788333444','https://example.com/maya',180000),
('Ineza Grace','+250788555666','https://example.com/ineza',120000);

INSERT INTO services(name,price,duration_minutes) VALUES
('Classic Bridal Makeup',180000,90),
('Bridal Trial Session',80000,60),
('Bridal Glow Package',240000,120),
('Traditional Ceremony Makeup',200000,100);

INSERT INTO bookings(user_id,client_name,client_phone,artist_id,service_id,event_date,status)
VALUES(2,'Aline Mutesi','+250788000111',1,1,DATE_ADD(CURRENT_DATE,INTERVAL 30 DAY),'pending');
