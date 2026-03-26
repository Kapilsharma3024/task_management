downlaod project from Github
install php 8 or 8.*
laravel framework 10.*
run : php artisan migrate // for table creation


API end point

POST http://localhost:8000/api/register
POST http://localhost:8000/api/login

//logout required authorisation token
POST http://localhost:8000/api/logout

/tasks required authorisation token

GET http://localhost:8000/api/tasks
GET http://localhost:8000/api/tasks?status=pending&date=2026-03-30
POST http://localhost:8000/api/tasks
POST http://localhost:8000/api/tasks
GET http://localhost:8000/api/tasks/1
PUT http://localhost:8000/api/tasks/1
DELETE http://localhost:8000/api/tasks/1