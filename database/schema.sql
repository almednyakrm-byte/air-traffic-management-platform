CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE flights (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  departure VARCHAR(255) NOT NULL,
  arrival VARCHAR(255) NOT NULL,
  departure_time DATETIME NOT NULL,
  arrival_time DATETIME NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE aircrafts (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  type VARCHAR(255) NOT NULL,
  capacity INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE staffs (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  role VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE user_flights (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  flight_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (flight_id) REFERENCES flights(id)
);

CREATE TABLE user_aircrafts (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  aircraft_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (aircraft_id) REFERENCES aircrafts(id)
);

CREATE TABLE user_staffs (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  staff_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (staff_id) REFERENCES staffs(id)
);

INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO flights (name, departure, arrival, departure_time, arrival_time) VALUES
('Flight 1', 'New York', 'Los Angeles', '2024-01-01 10:00:00', '2024-01-01 12:00:00'),
('Flight 2', 'Los Angeles', 'New York', '2024-01-02 10:00:00', '2024-01-02 12:00:00');

INSERT INTO aircrafts (name, type, capacity) VALUES
('Aircraft 1', 'Boeing 737', 200),
('Aircraft 2', 'Airbus A320', 150);

INSERT INTO staffs (name, role) VALUES
('Staff 1', 'Pilot'),
('Staff 2', 'Crew');

INSERT INTO user_flights (user_id, flight_id) VALUES
(1, 1),
(1, 2);

INSERT INTO user_aircrafts (user_id, aircraft_id) VALUES
(1, 1),
(1, 2);

INSERT INTO user_staffs (user_id, staff_id) VALUES
(1, 1),
(1, 2);