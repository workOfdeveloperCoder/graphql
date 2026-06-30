# GraphQL API with Core PHP

A lightweight GraphQL server built with **Core PHP**, **MySQL**, and **webonyx/graphql-php**. This project demonstrates how to build a GraphQL API without using a framework while following a clean, modular architecture.

## 🚀 Features

* GraphQL Queries
* GraphQL Mutations
* Create and Retrieve Users
* Dynamic Query Arguments
* MySQL Integration
* Service & Repository Architecture
* Error Handling
* Interactive GraphQL Playground
* JSON API Responses
* Composer Autoloading

---

## 🛠 Tech Stack

* Core PHP 8+
* MySQL
* GraphQL
* webonyx/graphql-php
* Composer
* HTML
* JavaScript

---

## Project Structure

```text
graphql/
│
├── config/
│   └── DB.php
│
├── graphql/
│   ├── mutations/
│   │   └── UserMutation.php
│   │
│   ├── queries/
│   │   └── UserQuery.php
│   │
│   ├── types/
│   │   └── UserType.php
│   │
│   └── schema.php
│
├── services/
│   └── UserService.php
│
├── repositories/
│   └── UserRepository.php
│
├── public/
│   ├── index.php
│   └── playground.php
│
├── vendor/
├── composer.json
└── README.md
```

---

## Installation

### Clone the Repository

```bash
git clone https://github.com/workOfdeveloperCoder/graphql.git
```

### Install Dependencies

```bash
composer install
```

### Configure Database

Update your database credentials in:

```text
config/DB.php
```

### Create Database

Example table:

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100)
);
```

### Start Server

Using XAMPP:

```text
http://localhost/graphql/
```

---

## GraphQL Playground

Open:

```text
http://localhost/graphql/
```

The project includes a simple GraphQL Playground where you can execute queries and mutations directly from the browser.

---

## Example Queries

### Get All Users

```graphql
query {
  users {
    id
    name
    email
  }
}
```

---

### Get User by ID

```graphql
query {
  user(id: 1) {
    id
    name
    email
  }
}
```

---

### Get User by Email

```graphql
query {
  user(email: "yasir@mail.com") {
    id
    name
    email
  }
}
```

---

## Example Mutation

```graphql
mutation {
  createUser(
    name: "Yasir"
    email: "yasir@mail.com"
  ) {
    id
    name
    email
  }
}
```

---

## Sample Response

```json
{
  "data": {
    "user": {
      "id": "1",
      "name": "Yasir",
      "email": "yasir@mail.com"
    }
  }
}
```

---

## Error Handling

Example response when a record is not found:

```json
{
  "errors": [
    {
      "message": "User not found"
    }
  ],
  "data": {
    "user": null
  }
}
```

---

## Architecture

```text
Browser
   │
   ▼
GraphQL Playground
   │
   ▼
Schema
   │
   ├── Queries
   └── Mutations
          │
          ▼
     Service Layer
          │
          ▼
   Repository Layer
          │
          ▼
        MySQL
```

---

## Current Features

* GraphQL Schema
* Object Types
* Query Resolvers
* Mutation Resolvers
* Custom Arguments
* Dynamic User Search
* GraphQL Error Handling
* Browser Playground
* Modular Folder Structure
* Composer Autoloading

---

## Future Improvements

* Authentication (JWT)
* Authorization
* GraphQL Subscriptions
* Pagination
* Filtering
* Sorting
* File Uploads
* Docker Support
* Unit Testing
* Redis Caching
* DataLoader
* Rate Limiting

---

## Learning Outcomes

This project demonstrates:

* GraphQL fundamentals
* GraphQL schema design
* Query and Mutation implementation
* Resolver functions
* Core PHP backend architecture
* Service & Repository patterns
* MySQL integration
* Error handling
* Clean code organization

---

## License

This project is licensed under the MIT License.
