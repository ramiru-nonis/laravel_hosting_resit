# Cellario Lite — REST API Documentation

**Base URL:** `http://<your-domain>/api`  
**Content-Type:** `application/json`  
**Authentication:** Laravel Sanctum (Bearer Token)

---

## Table of Contents

1. [Authentication](#1-authentication)
   - [Register](#11-register)
   - [Login](#12-login)
   - [Logout](#13-logout)
2. [Products](#2-products)
   - [List All Products](#21-list-all-products)
   - [Get Single Product](#22-get-single-product)
3. [User Profile](#3-user-profile)
   - [Get Current User](#31-get-current-user)
   - [Update Current User](#32-update-current-user)
4. [Billing](#4-billing)
   - [Get Billing Info](#41-get-billing-info)
   - [Update Billing Info](#42-update-billing-info)
5. [Orders](#5-orders)
   - [Get My Orders](#51-get-my-orders)
6. [Cart](#6-cart)
   - [Get Cart](#61-get-cart)
   - [Add to Cart](#62-add-to-cart)
   - [Remove from Cart](#63-remove-from-cart)
7. [Checkout](#7-checkout)
8. [Admin](#8-admin)
   - [Get System Statistics](#81-get-system-statistics)
   - [Create Product](#82-create-product)
   - [Update Product](#83-update-product)
   - [Delete Product](#84-delete-product)

---

## 1. Authentication

### 1.1 Register

Create a new customer account and receive an API token.

| Detail | Value |
|--------|-------|
| **Method** | `POST` |
| **URL** | `/api/register` |
| **Auth** | ❌ Public |

**Request Body:**

```json
{
  "firstName": "John",
  "lastName": "Doe",
  "email": "john.doe@example.com",
  "password": "secret123",
  "password_confirmation": "secret123"
}
```

**Validation Rules:**

| Field | Rules |
|-------|-------|
| `firstName` | required, string, max:255 |
| `lastName` | required, string, max:255 |
| `email` | required, email, unique |
| `password` | required, min:8, confirmed |

**Response `201 Created`:**

```json
{
  "user": {
    "id": 5,
    "firstName": "John",
    "lastName": "Doe",
    "email": "john.doe@example.com",
    "role": "customer",
    "created_at": "2026-05-15T00:00:00.000000Z",
    "updated_at": "2026-05-15T00:00:00.000000Z"
  },
  "token": "1|abcdefghij1234567890..."
}
```

---

### 1.2 Login

Authenticate an existing user and receive a Sanctum API token.

| Detail | Value |
|--------|-------|
| **Method** | `POST` |
| **URL** | `/api/login` |
| **Auth** | ❌ Public |

**Request Body:**

```json
{
  "email": "john.doe@example.com",
  "password": "secret123"
}
```

**Response `200 OK`:**

```json
{
  "user": {
    "id": 5,
    "firstName": "John",
    "lastName": "Doe",
    "email": "john.doe@example.com",
    "role": "customer"
  },
  "token": "2|xyz987abc..."
}
```

**Response `401 Unauthorized`:**

```json
{
  "message": "Invalid credentials"
}
```

---

### 1.3 Logout

Revoke the current access token.

| Detail | Value |
|--------|-------|
| **Method** | `POST` |
| **URL** | `/api/logout` |
| **Auth** | ✅ Required (Bearer Token) |

**Request Headers:**

```
Authorization: Bearer <token>
```

**Response `200 OK`:**

```json
{
  "message": "Logged out successfully"
}
```

---

## 2. Products

### 2.1 List All Products

Returns all products. Optionally filter by category.

| Detail | Value |
|--------|-------|
| **Method** | `GET` |
| **URL** | `/api/products` |
| **Auth** | ❌ Public |

**Query Parameters (optional):**

| Parameter | Type | Description |
|-----------|------|-------------|
| `category` | string | Filter products by category name |

**Example:** `GET /api/products?category=Laptops`

**Response `200 OK`:**

```json
[
  {
    "id": 1,
    "name": "MacBook Pro 14\"",
    "description": "Apple M3 chip...",
    "price": "2499.99",
    "stock": 12,
    "category": "Laptops",
    "main_image": {
      "id": 3,
      "image_path": "https://res.cloudinary.com/.../macbook.jpg"
    }
  }
]
```

---

### 2.2 Get Single Product

Returns a single product with all its images.

| Detail | Value |
|--------|-------|
| **Method** | `GET` |
| **URL** | `/api/products/{id}` |
| **Auth** | ❌ Public |

**URL Parameters:**

| Parameter | Type | Description |
|-----------|------|-------------|
| `id` | integer | The product ID |

**Response `200 OK`:**

```json
{
  "id": 1,
  "name": "MacBook Pro 14\"",
  "description": "Apple M3 chip...",
  "price": "2499.99",
  "stock": 12,
  "category": "Laptops",
  "images": [
    { "id": 3, "image_path": "https://res.cloudinary.com/.../macbook.jpg" },
    { "id": 4, "image_path": "https://res.cloudinary.com/.../macbook-side.jpg" }
  ]
}
```

**Response `404 Not Found`:**

```json
{
  "message": "Product not found"
}
```

---

## 3. User Profile

> All endpoints in this section require a valid Bearer Token.

### 3.1 Get Current User

Returns the authenticated user's profile.

| Detail | Value |
|--------|-------|
| **Method** | `GET` |
| **URL** | `/api/user` |
| **Auth** | ✅ Required |

**Response `200 OK`:**

```json
{
  "id": 5,
  "firstName": "John",
  "lastName": "Doe",
  "email": "john.doe@example.com",
  "role": "customer",
  "created_at": "2026-05-15T00:00:00.000000Z",
  "updated_at": "2026-05-15T00:00:00.000000Z"
}
```

---

### 3.2 Update Current User

Update the authenticated user's profile information.

| Detail | Value |
|--------|-------|
| **Method** | `PUT` |
| **URL** | `/api/user` |
| **Auth** | ✅ Required |

**Request Body (all fields optional):**

```json
{
  "firstName": "Jane",
  "lastName": "Smith",
  "email": "jane.smith@example.com"
}
```

**Validation Rules:**

| Field | Rules |
|-------|-------|
| `firstName` | optional, string, max:255 |
| `lastName` | optional, string, max:255 |
| `email` | optional, email, unique (excluding self) |

**Response `200 OK`:**

```json
{
  "id": 5,
  "firstName": "Jane",
  "lastName": "Smith",
  "email": "jane.smith@example.com",
  "role": "customer"
}
```

---

## 4. Billing

> All endpoints in this section require a valid Bearer Token.

### 4.1 Get Billing Info

Returns the authenticated user's billing address.

| Detail | Value |
|--------|-------|
| **Method** | `GET` |
| **URL** | `/api/user/billing` |
| **Auth** | ✅ Required |

**Response `200 OK` (if billing exists):**

```json
{
  "id": 2,
  "customerID": 5,
  "address": "123 Main Street",
  "apartment": "Apt 4B",
  "city": "New York",
  "country": "USA",
  "zipcode": "10001"
}
```

**Response `200 OK` (if no billing set):**

```json
{
  "message": "No billing info found"
}
```

---

### 4.2 Update Billing Info

Create or update the authenticated user's billing address.

| Detail | Value |
|--------|-------|
| **Method** | `PUT` |
| **URL** | `/api/user/billing` |
| **Auth** | ✅ Required |

**Request Body:**

```json
{
  "address": "456 Oak Avenue",
  "apartment": "Suite 10",
  "city": "Los Angeles",
  "country": "USA",
  "zipcode": "90001"
}
```

**Validation Rules:**

| Field | Rules |
|-------|-------|
| `address` | required, string, max:255 |
| `apartment` | optional, string, max:255 |
| `city` | required, string, max:255 |
| `country` | required, string, max:255 |
| `zipcode` | required, string, max:20 |

**Response `200 OK`:**

```json
{
  "id": 2,
  "customerID": 5,
  "address": "456 Oak Avenue",
  "apartment": "Suite 10",
  "city": "Los Angeles",
  "country": "USA",
  "zipcode": "90001"
}
```

---

## 5. Orders

> Requires a valid Bearer Token.

### 5.1 Get My Orders

Returns all orders placed by the authenticated user.

| Detail | Value |
|--------|-------|
| **Method** | `GET` |
| **URL** | `/api/user/orders` |
| **Auth** | ✅ Required |

**Response `200 OK`:**

```json
[
  {
    "id": 10,
    "customerID": 5,
    "productID": 1,
    "quantity": 2,
    "price": "2499.99",
    "status": "pending",
    "created_at": "2026-05-15T00:00:00.000000Z",
    "product": {
      "id": 1,
      "name": "MacBook Pro 14\"",
      "price": "2499.99"
    }
  }
]
```

---

## 6. Cart

> All endpoints in this section require a valid Bearer Token.

### 6.1 Get Cart

Returns all items currently in the authenticated user's cart.

| Detail | Value |
|--------|-------|
| **Method** | `GET` |
| **URL** | `/api/cart` |
| **Auth** | ✅ Required |

**Response `200 OK`:**

```json
[
  {
    "id": 7,
    "customerID": 5,
    "productID": 1,
    "quantity": 1,
    "product": {
      "id": 1,
      "name": "MacBook Pro 14\"",
      "price": "2499.99",
      "main_image": {
        "id": 3,
        "image_path": "https://res.cloudinary.com/.../macbook.jpg"
      }
    }
  }
]
```

---

### 6.2 Add to Cart

Add a product to the cart. If the product is already in the cart, its quantity will be incremented.

| Detail | Value |
|--------|-------|
| **Method** | `POST` |
| **URL** | `/api/cart/add` |
| **Auth** | ✅ Required |

**Request Body:**

```json
{
  "product_id": 1,
  "quantity": 2
}
```

**Validation Rules:**

| Field | Rules |
|-------|-------|
| `product_id` | required, exists in products table |
| `quantity` | required, integer, min:1 |

**Response `201 Created`:**

```json
{
  "id": 7,
  "customerID": 5,
  "productID": 1,
  "quantity": 3
}
```

---

### 6.3 Remove from Cart

Remove a specific item from the cart by its cart item ID.

| Detail | Value |
|--------|-------|
| **Method** | `DELETE` |
| **URL** | `/api/cart/{id}` |
| **Auth** | ✅ Required |

**URL Parameters:**

| Parameter | Type | Description |
|-----------|------|-------------|
| `id` | integer | The cart item ID |

**Response `200 OK`:**

```json
{
  "message": "Removed from cart"
}
```

---

## 7. Checkout

Process all items in the cart, create orders, and clear the cart.

| Detail | Value |
|--------|-------|
| **Method** | `POST` |
| **URL** | `/api/checkout` |
| **Auth** | ✅ Required |

> **Note:** No request body needed. All current cart items are converted to orders automatically. Product stock is decremented accordingly.

**Response `200 OK`:**

```json
{
  "message": "Checkout successful"
}
```

**Response `400 Bad Request` (empty cart):**

```json
{
  "message": "Cart is empty"
}
```

---

## 8. Admin

> Requires a valid Bearer Token **and** the authenticated user must have the `admin` role. All admin endpoints return `403` for non-admin users.

### 8.1 Get System Statistics

Returns platform-wide statistics.

| Detail | Value |
|--------|-------|
| **Method** | `GET` |
| **URL** | `/api/admin/stats` |
| **Auth** | ✅ Required (Admin only) |

**Response `200 OK`:**

```json
{
  "total_products": 48,
  "total_orders": 312,
  "total_users": 95,
  "revenue": 154820.50
}
```

---

### 8.2 Create Product

Create a new product with an image. Image is uploaded to Cloudinary.

| Detail | Value |
|--------|-------|
| **Method** | `POST` |
| **URL** | `/api/admin/products` |
| **Auth** | ✅ Required (Admin only) |
| **Content-Type** | `multipart/form-data` |

**Request Body (form-data):**

| Field | Type | Rules |
|-------|------|-------|
| `brand` | string | required, max:255 |
| `model_name` | string | required, max:255 |
| `category` | string | required |
| `price` | numeric | required, min:0 |
| `stock` | integer | required, min:0 |
| `status` | string | required, `active` or `inactive` |
| `description` | string | required |
| `image` | file | required, jpeg/png/jpg/gif, max 2MB |

**Response `201 Created`:**

```json
{
  "id": 12,
  "brand": "Apple",
  "model_name": "MacBook Air M3",
  "category": "Laptops",
  "price": "1299.99",
  "stock": 20,
  "status": "active",
  "description": "Incredibly thin and light...",
  "adminID": 1,
  "images": [
    {
      "id": 25,
      "image_path": "https://res.cloudinary.com/.../macbook-air.jpg",
      "is_main": true
    }
  ]
}
```

---

### 8.3 Update Product

Update an existing product. Image is optional — only supply if you want to replace it.

| Detail | Value |
|--------|-------|
| **Method** | `PUT` |
| **URL** | `/api/admin/products/{id}` |
| **Auth** | ✅ Required (Admin only) |
| **Content-Type** | `multipart/form-data` |

> **Note:** When sending a `PUT` request with a file upload via form-data, some clients (e.g. Postman) may require you to use `POST` with a `_method=PUT` field.

**URL Parameters:**

| Parameter | Type | Description |
|-----------|------|-------------|
| `id` | integer | The product ID |

**Request Body:** Same fields as Create. `image` is optional.

**Response `200 OK`:**

```json
{
  "id": 12,
  "brand": "Apple",
  "model_name": "MacBook Air M3",
  "price": "1199.99",
  "stock": 15,
  "status": "active",
  "images": [
    {
      "id": 26,
      "image_path": "https://res.cloudinary.com/.../updated.jpg",
      "is_main": true
    }
  ]
}
```

**Response `404 Not Found`:**

```json
{
  "message": "Product not found"
}
```

---

### 8.4 Delete Product

Permanently delete a product by ID.

| Detail | Value |
|--------|-------|
| **Method** | `DELETE` |
| **URL** | `/api/admin/products/{id}` |
| **Auth** | ✅ Required (Admin only) |

**URL Parameters:**

| Parameter | Type | Description |
|-----------|------|-------------|
| `id` | integer | The product ID |

**Response `200 OK`:**

```json
{
  "message": "Product deleted successfully"
}
```

**Response `404 Not Found`:**

```json
{
  "message": "Product not found"
}
```

---

## Error Reference

| HTTP Code | Meaning |
|-----------|---------|
| `200` | OK — Request succeeded |
| `201` | Created — Resource created successfully |
| `400` | Bad Request — Invalid input (e.g., empty cart) |
| `401` | Unauthorized — Missing or invalid credentials |
| `403` | Forbidden — Authenticated but insufficient permissions |
| `404` | Not Found — Resource does not exist |
| `422` | Unprocessable Entity — Validation failed |
| `500` | Internal Server Error — Server-side error |

---

## Quick Reference

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| `POST` | `/api/register` | ❌ | Register new customer |
| `POST` | `/api/login` | ❌ | Login & get token |
| `POST` | `/api/logout` | ✅ | Revoke token |
| `GET` | `/api/products` | ❌ | List all products |
| `GET` | `/api/products/{id}` | ❌ | Get single product |
| `GET` | `/api/user` | ✅ | Get own profile |
| `PUT` | `/api/user` | ✅ | Update own profile |
| `GET` | `/api/user/billing` | ✅ | Get billing address |
| `PUT` | `/api/user/billing` | ✅ | Create/update billing |
| `GET` | `/api/user/orders` | ✅ | View my orders |
| `GET` | `/api/cart` | ✅ | View cart |
| `POST` | `/api/cart/add` | ✅ | Add item to cart |
| `DELETE` | `/api/cart/{id}` | ✅ | Remove cart item |
| `POST` | `/api/checkout` | ✅ | Place order (checkout) |
| `GET` | `/api/admin/stats` | ✅ Admin | System statistics |
| `POST` | `/api/admin/products` | ✅ Admin | Create new product |
| `PUT` | `/api/admin/products/{id}` | ✅ Admin | Update a product |
| `DELETE` | `/api/admin/products/{id}` | ✅ Admin | Delete a product |
