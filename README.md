# Laravel AI Integration

## Setup & Run Instructions

### Using Docker Compose
1. Ensure Docker and Docker Compose are installed on your system.
2. Navigate to the project directory.
3. Run the following command to start the services:
   ```bash
   docker-compose up -d
   ```
4. Verify the containers are running:
   ```bash
   docker ps
   ```
5. Access the services:
   - Laravel: [http://localhost:8000](http://localhost:8000)
   - n8n: [http://localhost:5678](http://localhost:5678) (Login: `admin/admin`)

### Without Docker Compose
1. Install PHP, Composer, and MySQL on your system.
2. Clone the repository:
   ```bash
   git clone <repository-url>
   ```
3. Install dependencies:
   ```bash
   composer install
   ```
4. Configure the `.env` file with your database and n8n settings.
5. Run migrations:
   ```bash
   php artisan migrate
   ```
6. Start the Laravel development server:
   ```bash
   php artisan serve
   ```
7. Access Laravel at [http://localhost:8000](http://localhost:8000).

## Sample curl/Postman Collection

### Sample curl Command
To trigger the n8n webhook:
```bash
curl -X POST http://localhost:5678/webhook-url \
-H "Content-Type: application/json" \
-d '{
    "task_id": 123,
    "reference_script": "Analyze this text",
    "outcome_description": "Expected result"
}'
```

### Postman Collection
1. Open Postman.
2. Create a new request:
   - **Method**: POST
   - **URL**: `http://localhost:5678/webhook-url`
   - **Headers**:
     - `Content-Type: application/json`
   - **Body** (raw, JSON):
     ```json
     {
         "task_id": 123,
         "reference_script": "Analyze this text",
         "outcome_description": "Expected result"
     }
     ```
3. Send the request and verify the response.