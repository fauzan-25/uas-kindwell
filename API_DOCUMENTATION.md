# KindWell API Documentation

## Base URL
```
http://localhost/kind-well/server
```

## Authentication
Most endpoints require JWT authentication. Include the token in the Authorization header:
```
Authorization: Bearer <your_jwt_token>
```

---

## Authentication Endpoints

### Register
Create a new user account.

**Endpoint:** `POST /api/auth/register`

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "role": "ibu"
}
```

**Response (201 Created):**
```json
{
  "success": true,
  "message": "User registered successfully",
  "data": {
    "message": "Registration successful. Please login."
  }
}
```

---

### Login
Authenticate and receive JWT token.

**Endpoint:** `POST /api/auth/login`

**Request Body:**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "role": "ibu"
    },
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
    "refresh_token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
    "expires_in": 3600
  }
}
```

---

### Get Current User
Get authenticated user information.

**Endpoint:** `GET /api/auth/me`

**Headers:** `Authorization: Bearer <token>`

**Response (200 OK):**
```json
{
  "success": true,
  "message": "User details retrieved",
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "ibu",
    "created_at": "2024-01-01 10:00:00"
  }
}
```

---

### Logout
Logout user (client-side token removal).

**Endpoint:** `POST /api/auth/logout`

**Headers:** `Authorization: Bearer <token>`

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Logout successful. Please remove token from client.",
  "data": null
}
```

---

## Patient Endpoints

### Get All Patients
Retrieve list of patients with pagination.

**Endpoint:** `GET /api/patients`

**Headers:** `Authorization: Bearer <token>`

**Query Parameters:**
- `page` (optional): Page number (default: 1)
- `limit` (optional): Items per page (default: 10)
- `search` (optional): Search by name or NIK

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Patients retrieved successfully",
  "data": {
    "data": [
      {
        "id": 1,
        "name": "Jane Doe",
        "nik": "1234567890123456",
        "age": 28,
        "address": "Jakarta",
        "phone": "08123456789",
        "created_at": "2024-01-01 10:00:00"
      }
    ],
    "pagination": {
      "current_page": 1,
      "per_page": 10,
      "total": 50,
      "total_pages": 5
    }
  }
}
```

---

### Get Patient by ID
Retrieve single patient details.

**Endpoint:** `GET /api/patients/{id}`

**Headers:** `Authorization: Bearer <token>`

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Patient retrieved successfully",
  "data": {
    "id": 1,
    "name": "Jane Doe",
    "nik": "1234567890123456",
    "age": 28,
    "address": "Jakarta",
    "phone": "08123456789",
    "created_at": "2024-01-01 10:00:00"
  }
}
```

---

### Create Patient
Create new patient (Admin only).

**Endpoint:** `POST /api/patients`

**Headers:** `Authorization: Bearer <token>`

**Request Body:**
```json
{
  "name": "Jane Doe",
  "nik": "1234567890123456",
  "age": 28,
  "address": "Jakarta",
  "phone": "08123456789"
}
```

**Response (201 Created):**
```json
{
  "success": true,
  "message": "Patient created successfully",
  "data": {
    "id": 1,
    "name": "Jane Doe",
    "nik": "1234567890123456",
    "age": 28,
    "address": "Jakarta",
    "phone": "08123456789",
    "created_at": "2024-01-01 10:00:00"
  }
}
```

---

### Update Patient
Update patient information (Admin only).

**Endpoint:** `PUT /api/patients/{id}`

**Headers:** `Authorization: Bearer <token>`

**Request Body:**
```json
{
  "name": "Jane Doe Updated",
  "age": 29
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Patient updated successfully",
  "data": {
    "id": 1,
    "name": "Jane Doe Updated",
    "nik": "1234567890123456",
    "age": 29,
    "address": "Jakarta",
    "phone": "08123456789",
    "created_at": "2024-01-01 10:00:00"
  }
}
```

---

### Delete Patient
Delete patient (Admin only).

**Endpoint:** `DELETE /api/patients/{id}`

**Headers:** `Authorization: Bearer <token>`

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Patient deleted successfully",
  "data": null
}
```

---

## Visit Endpoints

### Get All Visits
Retrieve list of visits with pagination.

**Endpoint:** `GET /api/visits`

**Headers:** `Authorization: Bearer <token>`

**Query Parameters:**
- `page` (optional): Page number
- `limit` (optional): Items per page
- `patient_id` (optional): Filter by patient ID

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Visits retrieved successfully",
  "data": {
    "data": [
      {
        "id": 1,
        "patient_id": 1,
        "patient_name": "Jane Doe",
        "patient_nik": "1234567890123456",
        "visit_date": "2024-01-15",
        "weight": 65.5,
        "blood_pressure": "120/80",
        "notes": "Normal checkup",
        "created_at": "2024-01-15 10:00:00"
      }
    ],
    "pagination": {
      "current_page": 1,
      "per_page": 10,
      "total": 30,
      "total_pages": 3
    }
  }
}
```

---

### Create Visit
Create new visit record (Admin only).

**Endpoint:** `POST /api/visits`

**Headers:** `Authorization: Bearer <token>`

**Request Body:**
```json
{
  "patient_id": 1,
  "visit_date": "2024-01-15",
  "weight": 65.5,
  "blood_pressure": "120/80",
  "notes": "Normal checkup"
}
```

**Response (201 Created):**
```json
{
  "success": true,
  "message": "Visit created successfully",
  "data": {
    "id": 1,
    "patient_id": 1,
    "patient_name": "Jane Doe",
    "visit_date": "2024-01-15",
    "weight": 65.5,
    "blood_pressure": "120/80",
    "notes": "Normal checkup",
    "created_at": "2024-01-15 10:00:00"
  }
}
```

---

## Article Endpoints

### Get All Articles
Retrieve list of articles (Public access).

**Endpoint:** `GET /api/articles`

**Query Parameters:**
- `page` (optional): Page number
- `limit` (optional): Items per page
- `search` (optional): Search by title or content

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Articles retrieved successfully",
  "data": {
    "data": [
      {
        "id": 1,
        "title": "Tips Kesehatan Ibu Hamil",
        "content": "Lorem ipsum dolor sit amet...",
        "image": null,
        "author_id": 1,
        "author_name": "Dr. Smith",
        "created_at": "2024-01-01 10:00:00"
      }
    ],
    "pagination": {
      "current_page": 1,
      "per_page": 10,
      "total": 20,
      "total_pages": 2
    }
  }
}
```

---

### Create Article
Create new article (Admin only).

**Endpoint:** `POST /api/articles`

**Headers:** `Authorization: Bearer <token>`

**Request Body:**
```json
{
  "title": "Tips Kesehatan Ibu Hamil",
  "content": "Lorem ipsum dolor sit amet, consectetur adipiscing elit..."
}
```

**Response (201 Created):**
```json
{
  "success": true,
  "message": "Article created successfully",
  "data": {
    "id": 1,
    "title": "Tips Kesehatan Ibu Hamil",
    "content": "Lorem ipsum dolor sit amet...",
    "author_id": 1,
    "author_name": "Dr. Smith",
    "created_at": "2024-01-01 10:00:00"
  }
}
```

---

## Dashboard Endpoints

### Get Dashboard Statistics
Retrieve dashboard statistics (Authenticated users).

**Endpoint:** `GET /api/dashboard/stats`

**Headers:** `Authorization: Bearer <token>`

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Dashboard statistics retrieved successfully",
  "data": {
    "total_users": 50,
    "total_patients": 120,
    "total_visits": 350,
    "total_articles": 25,
    "recent_visits": [...],
    "recent_articles": [...]
  }
}
```

---

## HTTP Status Codes

- `200 OK`: Request successful
- `201 Created`: Resource created successfully
- `400 Bad Request`: Invalid request data
- `401 Unauthorized`: Authentication required or token invalid
- `403 Forbidden`: Insufficient permissions
- `404 Not Found`: Resource not found
- `422 Unprocessable Entity`: Validation error
- `500 Internal Server Error`: Server error

---

## Error Response Format

```json
{
  "success": false,
  "message": "Error message",
  "errors": {
    "field_name": "Error description"
  }
}
```

---

## Testing with Postman

1. Import the API collection
2. Set environment variable `base_url` to `http://localhost/kind-well/server`
3. Register a new user
4. Login to get JWT token
5. Set environment variable `token` with the received token
6. Test other endpoints with authentication

---

## Notes

- All timestamps are in `YYYY-MM-DD HH:MM:SS` format
- JWT tokens expire after 1 hour
- Refresh tokens expire after 7 days
- Admin role is `bidan`, regular user role is `ibu`
- All endpoints return JSON responses
