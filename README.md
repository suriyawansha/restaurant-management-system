# Smart Restaurant Order & Queue Management System

A web-based restaurant order and queue management system built for **Data Structures and Algorithms** coursework. Demonstrates **Queue**, **Singly Linked List**, **Binary Search Tree**, and **Max Heap** in a real-world restaurant scenario.

## Technology Stack

| Layer | Technology |
|-------|------------|
| Frontend | HTML5, CSS3, Bootstrap 5, JavaScript, AJAX |
| Backend | PHP 8+ (MVC) |
| Database | MySQL |
| Server | XAMPP (Apache + MySQL) |

## Installation (XAMPP)

1. Copy the project folder to `C:\xampp\htdocs\Rest` (or update `BASE_URL` in `includes/helpers.php` if your folder name differs).

2. Start **Apache** and **MySQL** from the XAMPP Control Panel.

3. Open **phpMyAdmin** → Import → select `database/restaurant_system.sql`.

4. Edit `config/database.php` if your MySQL credentials differ (default: user `root`, empty password).

5. Visit: **http://localhost/Rest/**

## Default Login Accounts

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@restaurant.com | password |
| Staff | staff@restaurant.com | password |
| Customer | customer@restaurant.com | password |

## Project Structure

```
Rest/
├── config/database.php
├── controllers/          # MVC Controllers
├── datastructures/       # Queue, LinkedList, BST, Heap
├── models/               # Customer, Menu, Order, User
├── views/                # customer, admin, staff layouts
├── api/                  # AJAX & form handlers
├── admin/                # Admin dashboard pages
├── staff/                # Staff dashboard pages
├── css/style.css
├── js/app.js, search.js, ds-demo.js
├── database/restaurant_system.sql
├── data-structures-demo.php
└── index.php
```

## Data Structures

| Structure | Usage | Location |
|-----------|-------|----------|
| **Queue (FIFO)** | Order queue with VIP priority | `datastructures/Queue.php` |
| **Singly Linked List** | Menu CRUD traversal | `datastructures/LinkedList.php` |
| **Binary Search Tree** | Fast food name search | `datastructures/BST.php` |
| **Max Heap** | Top 5 popular foods | `datastructures/Heap.php` |

## Key Features

1. **Smart Waiting Time** — `Position × Avg Prep Time (8 min)`
2. **Popular Food Ranking** — Heap-based Top 5 dashboard
3. **VIP Priority Queue** — VIP orders dequeued before regular orders

## Modules

- **Customer** — Menu, search, cart, checkout, queue tracking
- **Staff** — Order queue, process/dequeue, customer monitor
- **Admin** — Menu, customers, VIP, reports, popular foods chart

## Reports (Admin)

- Daily / Weekly / Monthly sales
- Most ordered foods (Heap)
- Queue performance (enqueue/dequeue log)

## Viva Demo Tips

1. Open **Data Structures Demo** (`data-structures-demo.php`) and run enqueue/dequeue, linked list insert/delete, BST search, heap top 5.
2. Place an order as **customer@restaurant.com** (VIP) and show queue position on confirmation page.
3. Login as **staff** and dequeue the next order from the priority queue.
4. Login as **admin** and add a menu item (Linked List) + view Heap ranking.

## Documentation

See `docs/PROJECT_DOCUMENTATION.md` for detailed architecture and DSA mapping.
