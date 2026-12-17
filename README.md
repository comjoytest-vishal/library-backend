backend code in core php
database - mysql from xampp
mvc arhitecture- entry point public/index.php


# DB coonection-
config/database.php

# BE architecture-
postman->routes->controllers->models->db

# books api-
http://localhost/library/backend/public/api/books
http://localhost/library/backend/public/api/books?search=math&class_id=2&page=2&limit=10
default page: 1, default limit: 10 
query parameters- page, limit, search, class_id

# students api-
http://localhost/library/backend/public/api/students
http://localhost/library/backend/public/api/students?search=math&class_id=2&page=2&limit=10
default page: 1, default limit: 10 
query parameters- page, limit, search, class_id

# Kit stock entry
Run `database/002_create_kit_stock.sql` in the database configured for this backend before using Kit Stock Entry.
The authenticated `GET /kits` endpoint returns current stock quantities. `POST /kits` adds received quantities to existing totals, and `PUT /kits` replaces totals to correct an entry.

