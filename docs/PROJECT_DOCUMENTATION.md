# Project Documentation

## 1. Introduction

The Smart Restaurant Order & Queue Management System is a full-stack web application that applies core data structures to restaurant operations: order queuing, menu management, food search, and popularity analytics.

## 2. System Architecture (MVC)

- **Model** — `models/` — Database access and business logic
- **View** — `views/` — HTML templates with Bootstrap UI
- **Controller** — `controllers/` — Request handling and view loading

Entry scripts (`index.php`, `admin/dashboard.php`, etc.) bootstrap the app and delegate to controllers.

## 3. Data Structure Mapping

### 3.1 Queue — Order Management

**File:** `datastructures/Queue.php`

- `enqueue()` — New pending order enters queue
- `dequeue()` — Staff processes next order (VIP sub-queue first)
- `length()` / `toArray()` — Display queue and metrics
- **VIP extension:** Two internal arrays (`vipItems`, `regularItems`) implement priority without breaking FIFO within each tier.

**Integration:** `Order::getQueue()` loads pending orders from MySQL and builds a `Queue` instance. `Order::placeOrder()` logs enqueue; staff `processNext()` performs dequeue.

### 3.2 Singly Linked List — Menu Management

**File:** `datastructures/LinkedList.php`

- `add()` — Append menu node
- `removeById()` — Delete node
- `updateById()` — Update node data
- `traverse()` — List all items for display

**Integration:** `Menu::getLinkedList()` builds the list from DB; admin menu CRUD uses list operations before persisting to MySQL.

### 3.3 Binary Search Tree — Food Search

**File:** `datastructures/BST.php`

- `insert()` — O(log n) average insert by name
- `search()` — Exact name lookup
- `searchPartial()` — In-order traversal with substring match

**Integration:** `Menu::search()` and AJAX endpoint `api/search.php`.

### 3.4 Max Heap — Popular Food Ranking

**File:** `datastructures/Heap.php`

- `insert()` / `updateCount()` — Maintain heap property by `total_orders`
- `getTop(5)` — Extract top 5 without destroying main heap (copy + repeated extractMax)

**Integration:** `Order::getPopularHeap()`, admin dashboard, reports, customer home page.

## 4. Novel Features

### Smart Waiting Time

```
Estimated Waiting Time = Queue Position × Average Preparation Time
```

Default average prep time: 8 minutes (`settings` table).

### VIP Priority Queue

VIP flag on `orders` and `vip_customers` table. Queue dequeues all VIP orders before regular FIFO queue.

## 5. Database Schema

Database name: `restaurant_system`

Tables: `users`, `customers`, `menu_items`, `orders`, `order_items`, `vip_customers`, `popular_foods`, `queue_log`, `settings`.

## 6. Security Notes

- Passwords hashed with `password_hash()` (bcrypt)
- PDO prepared statements for SQL injection prevention
- Role-based access via `requireRole()` helper

## 7. Screenshots Checklist (for report)

1. Customer home + popular foods
2. Menu page (Linked List badge)
3. BST search with AJAX results
4. Cart and checkout with waiting time
5. Order confirmation with queue position
6. Queue status page (VIP + regular)
7. Staff order queue dequeue
8. Admin dashboard with charts
9. Popular foods heap dashboard
10. Data structures demo page animations
