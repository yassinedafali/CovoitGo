# CovoitGo



















=> Create database :
 - CREATE DATABASE covoitgo;

=> select database covoitgo ;
 <use covoitgo ;>

=>ajouter une table users:
<create table users (
    -> name varchar(100) not null ,
    -> eamil varchar(100) not null unique,
    -> phone varchar(20),
    -> password varchar(150));
>
=>modefier sur table users :
<ALTER TABLE users
    -> ADD id INT NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST;
>

=>ajouter un tabel trips:
<CREATE TABLE trips (
    ->     id INT PRIMARY KEY AUTO_INCREMENT,
    ->     driver_id INT NOT NULL,
    ->     departure VARCHAR(100) NOT NULL,
    ->     destination VARCHAR(100),
    -> 
    ->     FOREIGN KEY (driver_id)
    ->     REFERENCES users(id)
    -> );>

=>modefier sur table trips:
<ALTER TABLE trips
    -> ADD date DATE NOT NULL,
    -> ADD time TIME NOT NULL,
    -> ADD price DECIMAL(10,2) NOT NULL,
    -> ADD available_seats INT NOT NULL CHECK (available_seats >= 0);
>



=> ajouter table reservations: 
< CREATE table reservations ( id INT PRIMARY KEY AUTO_INCREMENT, user_id int not null,trip_id int not null,seats int check (seats >=0),statut ENUM('Confirmed', 'pen
ding','Cancelled') NOT NULL);>

=>modefier sur table reservations :


 ALTER TABLE reservations
    -> ADD CONSTRAINT fk_reservation_user
    -> FOREIGN KEY (user_id) REFERENCES users(id),
    -> ADD CONSTRAINT fk_reservation_trip
    -> FOREIGN KEY (trip_id) REFERENCES trips(id);

-ALTER TABLE reservations
    -> MODIFY statut ENUM('Confirmed', 'Pending', 'Cancelled') NOT NULL;

=>ajouter un table review 
<> CREATE TABLE reviews (
    ->     id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    ->     user_id INT NOT NULL,
    ->     trip_id INT NOT NULL,
    ->     rating INT NOT NULL CHECK (rating BETWEEN 0 AND 10),
    ->     comment VARCHAR(300),
    ->     FOREIGN KEY (user_id) REFERENCES users(id),
    ->     FOREIGN KEY (trip_id) REFERENCES trips(id)
    -> );
>

=> insert les informations sur table users 
< INSERT INTO users (name, eamil, phone, password)
    -> VALUES
    -> ('mokito', 'mokito24@gmail.com', '0626729256', 'TEST_PASSWORD_1'),
    -> ('rayane', 'rayanemoghit54@gmail.com', '0645768978', 'TEST_PASSWORD_2'),
    -> ('yasine', 'dafaliyassine80@gmail.com', '0643566785', 'TEST_PASSWORD_3'),
    -> ('aslam', 'aslamrbahi@gmail.com', '0765432189', 'TEST_PASSWORD_4'),
    -> ('ayoub', 'ayoubbousih77@gmail.com', '0612345678', 'TEST_PASSWORD_5');
>

=>insert les informations sur table trips 
< INSERT INTO trips
    -> (driver_id, departure, destination, date, time, price, available_seats)
    -> VALUES
    -> (1, 'Safi', 'Marrakech', '2026-12-23', '08:00:00', 80.00, 3),
    -> (2, 'Casablanca', 'Rabat', '2026-12-23', '09:30:00', 40.00, 4),
    -> (3, 'Safi', 'Casablanca', '2026-12-24', '07:00:00', 100.00, 2),
    -> (4, 'Agadir', 'Marrakech', '2026-12-24', '10:00:00', 120.00, 3),
    -> (5, 'Rabat', 'Tangier', '2026-12-25', '08:30:00', 70.00, 4),
    -> (1, 'Marrakech', 'Safi', '2026-12-25', '15:00:00', 80.00, 3);>

=> insert les informations sur table reservations
<INSERT INTO reservations
    -> (user_id, trip_id, seats, statut)
    -> VALUES
    -> (2, 1, 1, 'Confirmed'),
    -> (3, 1, 2, 'Pending'),
    -> (4, 2, 1, 'Confirmed'),
    -> (5, 2, 1, 'Cancelled'),
    -> (1, 3, 2, 'Confirmed'),
    -> (2, 4, 1, 'Pending'),
    -> (3, 5, 2, 'Confirmed'),
    -> (4, 6, 1, 'Pending');
>

=>insert les informations sur table reviews
< INSERT INTO reviews (user_id, trip_id, rating, comment)
    -> VALUES
    -> (2, 1, 5, 'Excellent trajet, conducteur tres sympa.'),
    -> (3, 1, 4, 'Bon voyage, tout s est bien passe.'),
    -> (4, 2, 5, 'Trajet confortable et ponctuel.');
>
=> pour affiche les tables
<show tables;>

=> pour affiche les info de un table 
<select * from <nom de table>;
>
=> Afficher les trajets avec le nom du conducteur.
mysql> select users.name,users.id ,trips.departure,trips.destination, trips.date ,trips.price from trips inner join users on trips.driver_id=users.id;

=>Compter les trajets de chaque conducteur.
< select users.name ,count(trips.id) from users left join trips on users.id=trips.driver_id group by users.id,users.name;
>
=>Additionner les places réservées par trajet
<
 SELECT     trips.id,     trips.departure,     trips.destination,     trips.date,     trips.price,     SUM(reservations.seats) AS total_seats from trips left join
reservations on trips.id=reservations.trip_id group by trips.id;

>
=> Modifier un prix, puis supprimer un avis.
update trips  set price=40.00 where price=80.00;
 delete from reviews where rating<5;
