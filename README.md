# Notification System Platform (Laravel + Docker + Redis)

This project demonstrates how large-scale notification systems work in real production environments like Instagram, Uber, and Amazon.

It focuses on system design, scalability, queue-based processing, and future-ready architecture.

- System Design fundamentals
- Event-driven architecture
- Queue-based async processing
- Docker-based development setup
- Database design for scalable systems
- Handling 10k–10M users
- Retry & failure handling

Admin → Laravel API → Redis Queue → Workers → MySQL → Future FCM Push Notifications

- Laravel 13
- Docker
- MySQL 8
- Redis
- Nginx
- Filament Admin Panel

🚀 Setup Instructions (IMPORTANT)

We document this step so ANYONE can rebuild:

1. Clone repository
   git clone <repo-url>

2. Build containers
   docker compose up -d --build

3. Enter app container
   docker exec -it notification_app bash

4. Install Laravel
   composer create-project laravel/laravel .

5. Run migrations
   php artisan migrate

6. Open browser
   http://localhost:8080

📊 Scaling Strategy

Phase 1: 10k users → Laravel Queue + Redis
Phase 2: 50k users → Batch processing + chunking
Phase 3: 1M+ users → Event-driven architecture
Phase 4: 10M users → Distributed workers + streaming system

🧪 Testing Strategy

- Factory-based fake users
- Queue simulation
- Load testing with chunks
- Worker monitoring

⚠️ Key Design Decisions

- Async processing via queues
- Batch processing instead of per-user jobs
- Retry mechanism for failures
- Separate delivery tracking table
