<?php  

# Все категории (сортировка по имени)
function get_all_categories($con){
   $sql  = "SELECT * FROM categories ORDER BY name";
   $stmt = $con->prepare($sql);
   $stmt->execute();

   return $stmt->rowCount() > 0 ? $stmt->fetchAll() : 0;
}


# Категория по ID
function get_category($con, $id){
   $sql  = "SELECT * FROM categories WHERE id=?";
   $stmt = $con->prepare($sql);
   $stmt->execute([(int)$id]);

   return $stmt->rowCount() > 0 ? $stmt->fetch() : 0;
}