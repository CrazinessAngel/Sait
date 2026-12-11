<?php  

# Все опубликованные товары (для каталога)
function get_all_products($con){
   $sql  = "SELECT p.*, c.name AS category_name, cf.full_name AS confectioner_name
            FROM products p
            JOIN categories c   ON c.id  = p.category_id
            JOIN confectioners cf ON cf.id = p.confectioner_id
            WHERE p.is_published = 1
            ORDER BY p.id DESC";
   $stmt = $con->prepare($sql);
   $stmt->execute();

   return $stmt->rowCount() > 0 ? $stmt->fetchAll() : 0;
}

# Товар по ID
function get_product($con, $id){
   $sql  = "SELECT p.*, c.name AS category_name, cf.full_name AS confectioner_name
            FROM products p
            JOIN categories c   ON c.id  = p.category_id
            JOIN confectioners cf ON cf.id = p.confectioner_id
            WHERE p.id=?";
   $stmt = $con->prepare($sql);
   $stmt->execute([(int)$id]);

   return $stmt->rowCount() > 0 ? $stmt->fetch() : 0;
}

# Товары по категории
function get_products_by_category($con, $id){
   $sql  = "SELECT p.*, c.name AS category_name, cf.full_name AS confectioner_name
            FROM products p
            JOIN categories c   ON c.id  = p.category_id
            JOIN confectioners cf ON cf.id = p.confectioner_id
            WHERE p.category_id=? AND p.is_published=1
            ORDER BY p.id DESC";
   $stmt = $con->prepare($sql);
   $stmt->execute([(int)$id]);

   return $stmt->rowCount() > 0 ? $stmt->fetchAll() : 0;
}

# Товары конкретного кондитера
function get_products_by_confectioner($con, $id){
   $sql  = "SELECT p.*, c.name AS category_name, cf.full_name AS confectioner_name
            FROM products p
            JOIN categories c   ON c.id  = p.category_id
            JOIN confectioners cf ON cf.id = p.confectioner_id
            WHERE p.confectioner_id=? AND p.is_published=1
            ORDER BY p.id DESC";
   $stmt = $con->prepare($sql);
   $stmt->execute([(int)$id]);

   return $stmt->rowCount() > 0 ? $stmt->fetchAll() : 0;
}

# Поиск товаров по названию или описанию
function search_products($con, $key){
   $like = "%{$key}%";
   $sql  = "SELECT p.*, c.name AS category_name, cf.full_name AS confectioner_name
            FROM products p
            JOIN categories c    ON c.id  = p.category_id
            JOIN confectioners cf ON cf.id = p.confectioner_id
            WHERE p.is_published=1
              AND (p.name LIKE ? OR p.description LIKE ?)
            ORDER BY p.id DESC";
   $stmt = $con->prepare($sql);
   $stmt->execute([$like, $like]);

   return $stmt->rowCount() > 0 ? $stmt->fetchAll() : 0;
}

# Получить отзывы на конкретный товар
function get_product_reviews($con, $product_id){
   $sql  = "SELECT r.*, c.full_name AS client_name 
            FROM reviews r
            JOIN order_items oi ON oi.order_id = r.order_id
            JOIN clients c ON c.id = r.client_id
            WHERE oi.product_id = ?
            GROUP BY r.id
            ORDER BY r.id DESC";
   $stmt = $con->prepare($sql);
   $stmt->execute([(int)$product_id]);

   return $stmt->rowCount() > 0 ? $stmt->fetchAll() : 0;
}