# Hotel Reservation System
==========================

## Overview & Project Purpose

Hotel Reservation System is a web-based application designed to manage hotel reservations, bookings, and customer information. The primary purpose of this project is to provide a user-friendly interface for hotel staff to manage reservations, bookings, and customer data, while also ensuring data security and integrity.

## Project Structure Mapping


hotel-reservation-system/
├── docker-compose.yml
├── .env
├── backend/
│   ├── app.py
│   ├── models/
│   │   ├── __init__.py
│   │   ├── customer.py
│   │   ├── hotel.py
│   │   ├── reservation.py
│   ├── routes/
│   │   ├── __init__.py
│   │   ├── customer.py
│   │   ├── hotel.py
│   │   ├── reservation.py
│   ├── requirements.txt
│   ├── run.py
│   └── setup.py
├── frontend/
│   ├── index.html
│   ├── styles.css
│   ├── scripts.js
│   └── package.json
├── tests/
│   ├── __init__.py
│   ├── test_customer.py
│   ├── test_hotel.py
│   ├── test_reservation.py
│   └── test_utils.py
└── README.md


## Running the Environment using Docker-Compose

### Step 1: Clone the repository

bash
git clone https://github.com/your-username/hotel-reservation-system.git


### Step 2: Create a .env file

Create a new file named `.env` in the root directory of the project and add the following environment variables:

makefile
DB_HOST=localhost
DB_USER=your_username
DB_PASSWORD=your_password
DB_NAME=hotel_reservation_system


### Step 3: Build and run the containers using Docker-Compose

bash
docker-compose up --build


This will build the Docker images and start the containers. Once the containers are up and running, you can access the application by visiting `http://localhost:5000` in your web browser.

## Modules, Tables, and Roles

### Modules

*   Customer Module: Handles customer information, including registration, login, and profile management.
*   Hotel Module: Manages hotel information, including hotel details, room types, and availability.
*   Reservation Module: Handles reservation and booking management, including creating, updating, and canceling reservations.

### Tables

*   customers (customer table)
*   hotels (hotel table)
*   rooms (room table)
*   reservations (reservation table)
*   reservation_details (reservation details table)

### Roles

*   Admin: Has full access to all modules and tables.
*   Hotel Staff: Has access to hotel module and reservation module.
*   Customer: Has access to customer module.

## Contact Developer Details

### Developer Name

John Doe

### Email

[johndoe@example.com](mailto:johndoe@example.com)

### Phone Number

+1 123 456 7890

### GitHub Profile

https://github.com/johndoe

### LinkedIn Profile

https://www.linkedin.com/in/johndoe

---

## 📧 للتواصل (Contact)
almednyakrm@gmail.com
