<?php 

# Все кондитеры (ТОЛЬКО АКТИВНЫЕ, БЕЗ ВЫПУСКНИКОВ)
function get_all_confectioners($con){
   $sql  = "SELECT c.*, u.email, u.phone, u.avatar
            FROM confectioners c
            JOIN users u ON u.id = c.user_id
            WHERE c.graduate_status != 'graduated'
            ORDER BY c.rating DESC, c.full_name";
   $stmt = $con->prepare($sql);
   $stmt->execute();

   return $stmt->rowCount() > 0 ? $stmt->fetchAll() : 0;
}

# Кондитер по ID профиля
function get_confectioner($con, $id){
   $sql  = "SELECT c.*, u.email, u.phone, u.avatar
            FROM confectioners c
            JOIN users u ON u.id = c.user_id
            WHERE c.id=?";
   $stmt = $con->prepare($sql);
   $stmt->execute([(int)$id]);

   return $stmt->rowCount() > 0 ? $stmt->fetch() : 0;
}

# Кондитер по user_id (для личного кабинета)
function get_confectioner_by_user($con, $user_id){
   $sql  = "SELECT * FROM confectioners WHERE user_id=?";
   $stmt = $con->prepare($sql);
   $stmt->execute([(int)$user_id]);

   return $stmt->rowCount() > 0 ? $stmt->fetch() : 0;
}

# Топ кондитеров по рейтингу (для главной)
function get_top_confectioners($con, $limit = 6){
   $sql  = "SELECT c.*, u.email, u.phone, u.avatar
            FROM confectioners c
            JOIN users u ON u.id = c.user_id
            WHERE c.graduate_status != 'graduated'
            ORDER BY c.rating DESC, c.orders_count DESC
            LIMIT " . (int)$limit;
   $stmt = $con->prepare($sql);
   $stmt->execute();

   return $stmt->rowCount() > 0 ? $stmt->fetchAll() : 0;
}

# Получить все отзывы о кондитере
function get_confectioner_reviews($con, $confectioner_id){
   $sql  = "SELECT r.*, c.full_name AS client_name 
            FROM reviews r
            JOIN clients c ON c.id = r.client_id
            WHERE r.confectioner_id = ?
            ORDER BY r.id DESC";
   $stmt = $con->prepare($sql);
   $stmt->execute([(int)$confectioner_id]);

   return $stmt->rowCount() > 0 ? $stmt->fetchAll() : 0;
}