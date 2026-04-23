# BijuAsks Backend

## Local Development with Docker

### Prerequisites
- Docker and Docker Compose installed

### Start the backend locally:

```bash
docker-compose up -d
```

This will:
- Start MySQL on port 3306
- Start PHP/Apache on port 8000
- Auto-create the database and tables from schema.sql

### Test the APIs:

```bash
# Submit a score
curl -X POST http://localhost:8000/submit_score.php \
  -H "Content-Type: application/json" \
  -d '{"player_name":"TestPlayer","score":8,"total":10}'

# Get leaderboard
curl http://localhost:8000/leaderboard.php

# Get questions
curl "http://localhost:8000/questions.php?category=tech&limit=5"
```

## Deployment to Render

### 1. Create a Render Blueprint
Create `render.yaml` in project root:

```yaml
services:
  - type: web
    name: bijuasks-backend
    env: php
    region: Oregon
    buildCommand: |
      docker build -t bijuasks ./backend
    startCommand: |
      docker run -p 10000:80 \
        -e DB_HOST=$DB_HOST \
        -e DB_NAME=$DB_NAME \
        -e DB_USER=$DB_USER \
        -e DB_PASS=$DB_PASS \
        bijuasks
    envVars:
      - key: DB_HOST
        fromDatabase:
          name: bijuasks-db
          property: host
      - key: DB_NAME
        value: bijuasks
      - key: DB_USER
        fromDatabase:
          name: bijuasks-db
          property: user
      - key: DB_PASS
        fromDatabase:
          name: bijuasks-db
          property: password

databases:
  - name: bijuasks-db
    databaseName: bijuasks
    user: bijuasks
```

### 2. Deploy via Render Dashboard
1. Go to https://render.com
2. Create a new Blueprint
3. Connect your GitHub repository
4. Render will create both the web service and MySQL database
5. Wait for deployment to complete

### 3. Update Frontend Configuration
In `index.html`, add your Render URL before loading app.js:

```html
<script>
  window.API_BASE_URL = 'https://your-render-app.onrender.com';
  window.USE_BACKEND = true;
</script>
<script src="app.js"></script>
```

## Environment Variables

| Variable | Description | Default |
|----------|-------------|---------|
| DB_HOST | MySQL host | localhost |
| DB_NAME | Database name | bijuasks |
| DB_USER | Database user | root |
| DB_PASS | Database password | (empty) |

## API Endpoints

| Endpoint | Method | Description |
|----------|--------|-------------|
| `/submit_score.php` | POST | Submit player score |
| `/leaderboard.php` | GET | Get top scores |
| `/questions.php` | GET | Get quiz questions |