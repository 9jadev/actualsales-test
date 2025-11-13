# 🧪 Laravel Integration Test – Mini Ping

This repository contains a **minimal Laravel test project** for an **Integration Test (15–20 minutes)**.  
The goal is to implement a small feature using **only two files** — a route and an artisan command — that work together to send and handle fake partner API requests.

---

## 🎯 Goal

Implement a simple Laravel setup that:

1. Sends a **POST JSON request** to a local `/fake-partner` endpoint.  
2. Handles the JSON response (or `204 No Content`).  
3. Determines a final **STATE** based on the `result.status`.  
4. If accepted, copies `result.token` into `send.sessionId` in the payload.  
5. Prints the **STATE** and final payload as **pretty-printed JSON** to the console.  

> 💡 Keep it minimal — no models, migrations, or external dependencies.

---

## 🧩 Files to Implement

### 1. `routes/web.php`

Defines the route:

```php
POST /fake-partner?mode=ok|dup|empty
