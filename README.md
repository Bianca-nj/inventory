# Inventory Management API 📦

A backend API built with Laravel to manage inventory. This project is tested using Postman to simulate real-world API usage.

---

## 🚀 Features

* Create, update, and delete inventory items
* RESTful API structure
* Tested using Postman

---

## 🛠️ Tech Stack

* **Backend:** Laravel (PHP)
* **Database:** MySQL
* **API Testing:** Postman

---

## ⚙️ Installation

1. Clone the repository:

```
git clone https://github.com/Bianca-nj/inventory.git
cd inventory
```

2. Install dependencies:

```
composer install
```

3. Setup environment:

```
cp .env.example .env
```

4. Generate app key:

```
php artisan key:generate
```

5. Run migrations:

```
php artisan migrate
```

6. Start server:

```
php artisan serve
```


## 🔌 API Usage (Tested with Postman)

Example endpoints:

* `GET /api/items` → Fetch all items
* `POST /api/items` → Add a new item
* `PUT /api/items/{id}` → Update item
* `DELETE /api/items/{id}` → Delete item


