Базовый запрос:

GET /api/products
Поиск по подстроке в названии:

GET /api/products?q=phone
Фильтр по цене:

GET /api/products?price_from=50&price_to=200
Фильтр по категории:

GET /api/products?category_id=3
Фильтр по наличию:

GET /api/products?in_stock=true
GET /api/products?in_stock=false
Фильтр по рейтингу:

GET /api/products?rating_from=4.5
Сортировка:

GET /api/products?sort=price_asc
GET /api/products?sort=price_desc
GET /api/products?sort=rating_desc
GET /api/products?sort=newest
Комбинированный пример:

GET /api/products?q=phone&price_from=100&price_to=500&in_stock=true&rating_from=3.5&sort=rating_desc&per_page=20
