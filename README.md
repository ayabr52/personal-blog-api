# Personal Blog API (Laravel)

This project is a **RESTful API** for a personal blog, built with Laravel.  
It supports user authentication, post management, categories, and comments with admin workflows.

---

## 🚀 Features
- User registration and login (Sanctum authentication).
- CRUD operations for posts, categories, and comments.
- Public endpoints for viewing posts and comments.
- Admin endpoints for managing comments (approve, delete, view all).
- Observer for automatic `published_at` timestamp.
- Job Queue for background tasks (e.g., notifications).

---

## 📂 Project Structure
- `app/Models` → Eloquent models (User, Post, Category, Comment).
- `app/Http/Controllers` → Controllers for handling API requests.
- `app/Observers` → Observers for Post events.
- `app/Jobs` → Background jobs (e.g., SendPostPublishedNotification).
- `routes/api.php` → API routes (v1 versioning).

---

## 🔑 API Endpoints

### Public
- `GET /api/v1/posts` → List all approved posts (with pagination).
- `GET /api/v1/posts/{id}` → Show a single approved post with details.
- `GET /api/v1/posts/{id}/comments` → Show comments for a post.

### Authenticated
- `POST /api/v1/posts` → Create a new post.
- `PUT /api/v1/posts/{id}` → Update own post.
- `DELETE /api/v1/posts/{id}` → Delete own post.
- `apiResource categories` → Manage categories.
- `apiResource comments` → Manage own comments.

### Admin
- `GET /api/v1/comments/all` → View all comments (pending + approved).
- `PATCH /api/v1/comments/{id}/approve` → Approve a comment.
- Full CRUD for posts, categories, and comments.

---

## 🛠️ Installation
1. Clone the repository:
   ```bash
   git clone https://github.com/ayabr52/personal-blog-api.git

2.Install dependencies: composer install
3.Configure .env file (database, Sanctum, queue).
4.Run migrations: php artisan migrate
5.Start the server: php artisan serve

📬 Postman Collection
A Postman collection is included in the project for testing all endpoints. You can find it in the folder:
/postman/BlogAPI.postman_collection.json
Import this file into Postman to test the API.

⚡ Queue Worker
To run background jobs: php artisan queue:work

👩‍💻 Author
Developed by Aya – Backend Architect & Educator.



