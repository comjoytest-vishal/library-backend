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
Kit distribution uses `GET /kit-distributions?class_id={id}` and `POST /kit-distributions`. Saving issued items atomically updates the student's record and deducts or restores corresponding `kit_stock` quantities. The database must have both the `student_kits` and `kit_stock` tables.
Run `database/001_create_student_kits.sql` if `student_kits` does not exist, and `database/002_create_kit_stock.sql` if `kit_stock` does not exist.

